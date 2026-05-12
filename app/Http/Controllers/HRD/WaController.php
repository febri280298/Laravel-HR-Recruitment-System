<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Device;
use App\Models\WaNotification;
use App\Models\WaNotificationTemplate;
use App\Models\WaSetting;
use Illuminate\Http\Request;

class WaController extends Controller
{
    // ============================================================
    // DASHBOARD WA — statistik + status device + pelamar belum dapat WA
    // ============================================================
    public function index()
    {
        $waEnabled      = WaSetting::isEnabled();
        $activeDeviceId = WaSetting::get('wa_active_device_id');

        $devices = Device::orderByRaw("FIELD(status,'connected','connecting','disconnected','banned')")->get();

        $stats = [
            'sent_today'    => WaNotification::whereDate('created_at', today())->where('status', 'sent')->count(),
            'failed_today'  => WaNotification::whereDate('created_at', today())->where('status', 'failed')->count(),
            'pending_today' => WaNotification::whereDate('created_at', today())->where('status', 'pending')->count(),
            'total_today'   => WaNotification::whereDate('created_at', today())->count(),
            'total_month'   => WaNotification::whereMonth('created_at', now()->month)->count(),
        ];

        // Pelamar aktif yang belum pernah dapat notifikasi WA sama sekali
        $belumDapat = Application::with(['user.profile', 'job'])
            ->whereIn('status', [
                'applied', 'doc_screening', 'doc_screening_passed',
                'pre_interview_passed', 'interview_user_passed',
                'psikotest_passed', 'interview_passed', 'medical_passed',
                'screening_passed', 'interview_hr_passed', 'assessment_passed',
                'staff_medical_passed',
            ])
            ->whereDoesntHave('waNotifications')
            ->latest()
            ->limit(10)
            ->get();

        // Log terbaru 10 notifikasi
        $recentLogs = WaNotification::with(['application.user', 'application.job'])
            ->latest()
            ->limit(10)
            ->get();

        return view('hrd.wa.index', compact(
            'waEnabled', 'activeDeviceId', 'devices',
            'stats', 'belumDapat', 'recentLogs'
        ));
    }

    // ============================================================
    // LOG & RIWAYAT — semua notifikasi dengan filter
    // ============================================================
    public function logs(Request $request)
    {
        $logs = WaNotification::with(['application.user', 'application.job'])
            ->when($request->status,       fn($q) => $q->where('status', $request->status))
            ->when($request->event,        fn($q) => $q->where('event', $request->event))
            ->when($request->date_from,    fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,      fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->when($request->search,       fn($q) => $q->whereHas('application.user',
                fn($u) => $u->where('name', 'like', "%{$request->search}%")
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $events = WaNotification::select('event')->distinct()->pluck('event');

        return view('hrd.wa.logs', compact('logs', 'events'));
    }

    // ============================================================
    // RIWAYAT WA PER PELAMAR — timeline notifikasi satu kandidat
    // ============================================================
    public function applicantTimeline(Application $application)
    {
        $application->load(['user.profile', 'job.company']);

        $timeline = WaNotification::where('application_id', $application->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('hrd.wa.applicant-timeline', compact('application', 'timeline'));
    }

    // ============================================================
    // KIRIM WA MANUAL — form pilih pelamar + template/edit pesan
    // ============================================================
    public function sendForm(Request $request)
    {
        // Daftar pelamar aktif untuk dipilih
        $applications = Application::with(['user.profile', 'job'])
            ->whereNotIn('status', ['rejected', 'withdrawn', 'hired'])
            ->when($request->search, fn($q) => $q->whereHas('user',
                fn($u) => $u->where('name', 'like', "%{$request->search}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $templates = WaNotificationTemplate::where('is_active', true)
            ->orderBy('position_type')
            ->orderBy('name')
            ->get();

        $companyName = \App\Models\SystemSetting::get('company_name', config('app.name', 'Perusahaan'));

        // JSON disiapkan di controller agar tidak error arrow function di Blade
        $applicantJson = json_encode(
            $applications->keyBy('id')->map(function ($a) use ($companyName) {
                return [
                    'id'         => $a->id,
                    'nama'       => $a->user->name,
                    'phone'      => $a->user->profile?->phone ?? '-',
                    'posisi'     => $a->job?->title ?? '-',
                    'perusahaan' => $a->job?->company?->name ?? $companyName,
                    'status'     => $a->status,
                ];
            })->toArray()
        );

        $templateJson = json_encode(
            $templates->keyBy('event')->map(function ($t) {
                return [
                    'id'   => $t->id,
                    'name' => $t->name,
                    'body' => $t->body,
                ];
            })->toArray()
        );

        return view('hrd.wa.send', compact('applications', 'templates', 'applicantJson', 'templateJson'));
    }

    // ============================================================
    // KIRIM WA MANUAL — proses pengiriman
    // ============================================================
    public function sendSubmit(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'message'        => 'required|string|max:4096',
        ]);

        if (!WaSetting::isEnabled()) {
            return back()->with('error', 'Modul WA Blast sedang dinonaktifkan oleh Super Admin.');
        }

        $device = Device::where('status', 'connected')->first();
        if (!$device) {
            return back()->with('error', 'Tidak ada device WhatsApp yang terhubung saat ini.');
        }

        $application = Application::with('user.profile')->findOrFail($request->application_id);
        $phone       = $application->user->profile?->phone;

        if (!$phone) {
            return back()->with('error', 'Pelamar ini tidak memiliki nomor HP yang terdaftar.');
        }

        // Format nomor HP
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) $phone = '62' . substr($phone, 1);
        if (!str_starts_with($phone, '62')) $phone = '62' . $phone;

        // Simpan ke wa_notifications
        $notification = WaNotification::create([
            'application_id' => $application->id,
            'event'          => 'manual_hrd',
            'recipient_phone'=> $phone,
            'message_body'   => $request->message,
            'device_id'      => $device->id,
            'status'         => 'pending',
            'triggered_by'   => auth()->id(),
        ]);

        // Dispatch ke queue
        dispatch(new \App\Jobs\SendWaNotificationJob($notification));

        return redirect()->route('hrd.wa.logs')
            ->with('success', "WA manual berhasil dijadwalkan ke {$application->user->name} ({$phone}).");
    }

    // ============================================================
    // RESEND — kirim ulang notifikasi yang gagal
    // ============================================================
    public function resend(WaNotification $notification)
    {
        if (!WaSetting::isEnabled()) {
            return back()->with('error', 'Modul WA Blast sedang dinonaktifkan oleh Super Admin.');
        }

        $device = Device::where('status', 'connected')->first();
        if (!$device) {
            return back()->with('error', 'Tidak ada device WhatsApp yang terhubung.');
        }

        $notification->update([
            'status'        => 'pending',
            'device_id'     => $device->id,
            'error_message' => null,
        ]);

        dispatch(new \App\Jobs\SendWaNotificationJob($notification));

        return back()->with('success', "Notifikasi ke {$notification->recipient_phone} dijadwalkan ulang.");
    }

    // ============================================================
    // PREVIEW TEMPLATE — resolve variabel untuk preview sebelum kirim
    // ============================================================
    public function previewTemplate(Request $request)
    {
        $request->validate([
            'template_id'    => 'required|exists:wa_notification_templates,id',
            'application_id' => 'required|exists:applications,id',
        ]);

        $template    = WaNotificationTemplate::findOrFail($request->template_id);
        $application = Application::with(['user.profile', 'job.company'])->findOrFail($request->application_id);

        // Resolve variabel dasar
        $body = str_replace(
            ['{nama}', '{posisi}', '{perusahaan}'],
            [
                $application->user->name,
                $application->job?->title ?? '-',
                $application->job?->company?->name ?? \App\Models\SystemSetting::get('company_name', 'Perusahaan'),
            ],
            $template->body
        );

        return response()->json(['preview' => $body]);
    }
}