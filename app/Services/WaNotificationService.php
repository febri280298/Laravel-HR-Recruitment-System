<?php
// ============================================================
// app/Models/WaSetting.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WaSetting extends Model
{
    protected $fillable = ['key', 'value', 'label', 'group', 'type'];

    /**
     * Ambil nilai setting berdasarkan key.
     * Di-cache 5 menit agar tidak query DB tiap pengiriman WA.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("wa_setting_{$key}", 300, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Simpan setting dan hapus cache terkait.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("wa_setting_{$key}");
    }

    /**
     * Cek apakah modul WA Blast aktif secara global.
     */
    public static function isEnabled(): bool
    {
        return static::get('wa_enabled', '0') === '1';
    }

    /**
     * Cek apakah satu event tertentu boleh kirim WA.
     * Contoh: WaSetting::eventEnabled('ns_doc_screening_passed')
     */
    public static function eventEnabled(string $event): bool
    {
        return static::get("event_{$event}", '1') === '1';
    }

    /**
     * Ambil semua setting dikelompokkan per group — untuk view panel admin.
     */
    public static function grouped(): array
    {
        return static::all()
            ->groupBy('group')
            ->toArray();
    }
}


// ============================================================
// app/Services/WaNotificationService.php  (versi lengkap)
// ============================================================
namespace App\Services;

use App\Models\Application;
use App\Models\WaSetting;
use App\Models\WaNotification;
use App\Models\WaNotificationTemplate;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

class WaNotificationService
{
    /**
     * Kirim notifikasi WA untuk satu event recruitment.
     *
     * Alur pengecekan sebelum kirim:
     *  1. Apakah modul WA Blast aktif secara global? (wa_enabled)
     *  2. Apakah event ini diizinkan kirim WA? (event_{event_key})
     *  3. Apakah pelamar punya nomor HP?
     *  4. Apakah ada device WA yang terhubung?
     *
     * Kalau salah satu gagal → log warning, return null, sistem tetap jalan.
     */
    public function send(
        Application $application,
        string $event,
        array $extraVars = [],
        ?int $triggeredBy = null
    ): ?WaNotification {

        // ── GATE 1: Master switch ──────────────────────────────────
        if (!WaSetting::isEnabled()) {
            Log::info("WA Blast nonaktif (master switch OFF). Event: {$event} tidak dikirim.");
            return null;
        }

        // ── GATE 2: Event switch ───────────────────────────────────
        if (!WaSetting::eventEnabled($event)) {
            Log::info("Event WA '{$event}' dinonaktifkan oleh Super Admin.");
            return null;
        }

        // ── GATE 3: Template ───────────────────────────────────────
        $template = WaNotificationTemplate::where('event', $event)
            ->where('is_active', true)
            ->first();

        if (!$template) {
            Log::warning("Template WA tidak ditemukan untuk event: {$event}");
            return null;
        }

        // ── GATE 4: Nomor HP pelamar ───────────────────────────────
        $phone = $application->user->profile?->phone ?? null;
        if (!$phone) {
            Log::warning("Pelamar #{$application->id} tidak punya nomor HP.");
            return null;
        }

        // ── GATE 5: Device aktif ───────────────────────────────────
        // Prioritas: device yang dipilih Super Admin di settings
        $preferredDeviceId = WaSetting::get('wa_active_device_id');
        $device = $preferredDeviceId
            ? Device::where('id', $preferredDeviceId)->where('status', 'connected')->first()
            : Device::where('status', 'connected')->inRandomOrder()->first();

        // ── Resolve template & simpan notifikasi ──────────────────
        $message = $this->resolveTemplate($template->body, $application, $extraVars);

        $notification = WaNotification::create([
            'application_id' => $application->id,
            'event'          => $event,
            'recipient_phone'=> $this->formatPhone($phone),
            'message_body'   => $message,
            'device_id'      => $device?->id,
            'status'         => $device ? 'pending' : 'failed',
            'error_message'  => $device ? null : 'Tidak ada device WA yang terhubung.',
            'triggered_by'   => $triggeredBy,
        ]);

        // ── Dispatch ke queue (non-blocking) ──────────────────────
        if ($device) {
            dispatch(new \App\Jobs\SendWaNotificationJob($notification));
        }

        return $notification;
    }

    // ── Reminder otomatis (dipanggil Scheduler jam 08.00) ────────
    public function sendReminders(): void
    {
        if (!WaSetting::isEnabled()) return;

        if (WaSetting::eventEnabled('reminder_interview')) {
            \App\Models\Interview::with('application.user.profile')
                ->whereDate('scheduled_at', now()->addDay())
                ->where('status', 'scheduled')
                ->get()
                ->each(fn($i) => $this->send($i->application, 'reminder_interview', [
                    'tanggal' => $i->scheduled_at->translatedFormat('l, d F Y'),
                    'waktu'   => $i->scheduled_at->format('H:i'),
                    'lokasi'  => $i->location ?? 'Kantor HRD',
                ]));
        }

        if (WaSetting::eventEnabled('reminder_medical')) {
            \App\Models\MedicalCheckup::with('application.user.profile')
                ->whereDate('scheduled_date', now()->addDay())
                ->where('status', 'scheduled')
                ->get()
                ->each(fn($m) => $this->send($m->application, 'reminder_medical', [
                    'tanggal' => \Carbon\Carbon::parse($m->scheduled_date)->translatedFormat('l, d F Y'),
                    'lokasi'  => $m->clinic_name . ', ' . $m->clinic_address,
                ]));
        }

        if (WaSetting::eventEnabled('reminder_contract_sign')) {
            \App\Models\Hiring::with('application.user.profile')
                ->whereNull('signed_at')
                ->whereNotNull('sign_token')
                ->where('created_at', '<=', now()->subDays(2))
                ->get()
                ->each(fn($h) => $this->send($h->application, 'reminder_contract_sign', [
                    'link' => route('contract.sign', $h) . '?token=' . $h->sign_token,
                ]));
        }
    }

    // ── Private helpers ───────────────────────────────────────────
    private function resolveTemplate(string $body, Application $application, array $extra): string
    {
        $vars = array_merge([
            'nama'       => $application->user->name,
            'posisi'     => $application->job?->title ?? '-',
            'perusahaan' => $application->job?->company?->name
                            ?? \App\Models\SystemSetting::get('company_name', 'Perusahaan'),
        ], $extra);

        foreach ($vars as $key => $value) {
            $body = str_replace("{{$key}}", $value, $body);
        }
        return $body;
    }

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) $phone = '62' . substr($phone, 1);
        if (!str_starts_with($phone, '62')) $phone = '62' . $phone;
        return $phone;
    }
}