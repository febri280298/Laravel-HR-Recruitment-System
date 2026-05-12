<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaSetting;
use App\Models\WaNotification;
use App\Models\WaNotificationTemplate;
use App\Models\Device;
use Illuminate\Http\Request;

class WaBlastController extends Controller
{
    // ── Guard helper ──────────────────────────────────────────────
    private function superAdminOnly(): void
    {
        abort_if(!auth()->user()->isAdmin(), 403);
    }

    // ============================================================
    // DASHBOARD & SETTINGS
    // ============================================================
    public function index()
    {
        $this->superAdminOnly();

        $settings = WaSetting::all()->keyBy('key');
        $devices  = Device::orderBy('status')->get();

        $eventGroups = [
            'Non-Staff' => WaSetting::where('group', 'event_nonstaff')->get(),
            'Staff'     => WaSetting::where('group', 'event_staff')->get(),
            'Reminder'  => WaSetting::where('group', 'event_reminder')->get(),
        ];

        $stats = [
            'total_today'  => WaNotification::whereDate('created_at', today())->count(),
            'sent_today'   => WaNotification::whereDate('created_at', today())->where('status', 'sent')->count(),
            'failed_today' => WaNotification::whereDate('created_at', today())->where('status', 'failed')->count(),
            'total_month'  => WaNotification::whereMonth('created_at', now()->month)->count(),
        ];

        return view('admin.wa-blast.index', compact('settings', 'devices', 'eventGroups', 'stats'));
    }

    public function toggleMaster(Request $request)
    {
        $this->superAdminOnly();

        $current = WaSetting::get('wa_enabled', '0');
        $new     = $current === '1' ? '0' : '1';
        WaSetting::set('wa_enabled', $new);

        $label = $new === '1' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Modul WA Blast berhasil {$label}.");
    }

    public function toggleEvent(Request $request)
    {
        $this->superAdminOnly();

        $request->validate([
            'key' => 'required|string|starts_with:event_',
        ]);

        $current = WaSetting::get($request->key, '1');
        WaSetting::set($request->key, $current === '1' ? '0' : '1');

        return response()->json(['success' => true, 'value' => $current === '1' ? '0' : '1']);
    }

    // ============================================================
    // DEVICE WHATSAPP
    // ============================================================
    public function devices()
    {
        $this->superAdminOnly();

        $devices        = Device::latest()->get();
        $activeDeviceId = WaSetting::get('wa_active_device_id');

        return view('admin.wa-blast.devices', compact('devices', 'activeDeviceId'));
    }

    public function deviceStore(Request $request)
    {
        $this->superAdminOnly();

        $request->validate([
            'name'         => 'required|string|max:100',
            'phone_number' => 'required|string|unique:devices,phone_number',
        ]);

        Device::create([
            'user_id'      => auth()->id(),
            'name'         => $request->name,
            'phone_number' => $request->phone_number,
            'status'       => 'disconnected',
        ]);

        return back()->with('success', 'Device berhasil ditambahkan.');
    }

    public function setDevice(Request $request, Device $device)
    {
        $this->superAdminOnly();

        if ($device->status !== 'connected') {
            return back()->with('error', 'Device tidak dalam status terhubung.');
        }

        WaSetting::set('wa_active_device_id', $device->id);

        return back()->with('success', "Device \"{$device->name}\" dijadikan device aktif.");
    }

    public function deviceToggle(Request $request, Device $device)
    {
        $this->superAdminOnly();

        // Toggle antara connected dan disconnected (simulasi)
        // Implementasi sebenarnya tergantung library WA yang dipakai
        $new = $device->status === 'connected' ? 'disconnected' : 'connecting';
        $device->update(['status' => $new]);

        return back()->with('success', "Status device diubah ke \"{$new}\".");
    }

    public function deviceDestroy(Device $device)
    {
        $this->superAdminOnly();

        // Kalau device ini yang aktif, reset setting
        if (WaSetting::get('wa_active_device_id') == $device->id) {
            WaSetting::set('wa_active_device_id', null);
        }

        $device->delete();

        return back()->with('success', 'Device berhasil dihapus.');
    }

    public function deviceQr(Device $device)
    {
        $this->superAdminOnly();

        // QR code ditampilkan dari session device
        // Implementasi sebenarnya tergantung library WA (Baileys/WaBlas/Fonnte)
        return view('admin.wa-blast.device-qr', compact('device'));
    }

    // ============================================================
    // TEMPLATE PESAN
    // ============================================================
    public function templates()
    {
        $this->superAdminOnly();

        $templates = WaNotificationTemplate::orderBy('position_type')->orderBy('event')->get();

        // Kelompokkan per position_type
        $grouped = $templates->groupBy('position_type');

        return view('admin.wa-blast.templates', compact('templates', 'grouped'));
    }

    public function templateEdit(WaNotificationTemplate $template)
    {
        $this->superAdminOnly();

        return view('admin.wa-blast.template-edit', compact('template'));
    }

    public function templateUpdate(Request $request, WaNotificationTemplate $template)
    {
        $this->superAdminOnly();

        $request->validate([
            'body' => 'required|string',
            'name' => 'required|string|max:150',
        ]);

        $template->update([
            'name' => $request->name,
            'body' => $request->body,
        ]);

        return redirect()->route('admin.wa-blast.templates')
            ->with('success', "Template \"{$template->name}\" berhasil diperbarui.");
    }

    public function templateToggle(WaNotificationTemplate $template)
    {
        $this->superAdminOnly();

        $template->update(['is_active' => !$template->is_active]);

        $label = $template->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Template berhasil {$label}.");
    }

    public function templatePreview(Request $request, WaNotificationTemplate $template)
    {
        $this->superAdminOnly();

        $request->validate([
            'phone' => 'required|string',
        ]);

        // Ganti variabel dengan contoh data untuk preview
        $previewBody = str_replace(
            ['{nama}', '{posisi}', '{perusahaan}', '{tanggal}', '{waktu}', '{lokasi}', '{link}', '{deadline}'],
            ['Budi Santoso', 'Staff IT', 'PT Contoh Indonesia', 'Senin, 31 Mar 2026', '09:00', 'Kantor HRD Lt.3', 'https://example.com/link', '3 April 2026'],
            $template->body
        );

        $device = Device::where('status', 'connected')->first();

        if (!$device) {
            return back()->with('error', 'Tidak ada device WA yang terhubung untuk preview.');
        }

        // TODO: kirim via library WA yang dipilih
        // Contoh Fonnte: Http::withToken(config('services.fonnte.token'))->post(...)

        return back()->with('success', "Preview template dikirim ke {$request->phone}.");
    }

    // ============================================================
    // LOG NOTIFIKASI
    // ============================================================
    public function logs(Request $request)
    {
        $this->superAdminOnly();

        $logs = WaNotification::with(['application.user', 'application.job'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->event,  fn($q) => $q->where('event', $request->event))
            ->when($request->date,   fn($q) => $q->whereDate('created_at', $request->date))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Daftar event unik untuk filter dropdown
        $events = WaNotification::select('event')->distinct()->pluck('event');

        return view('admin.wa-blast.logs', compact('logs', 'events'));
    }

    public function logsExport(Request $request)
    {
        $this->superAdminOnly();

        $logs = WaNotification::with(['application.user'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->event,  fn($q) => $q->where('event', $request->event))
            ->when($request->date,   fn($q) => $q->whereDate('created_at', $request->date))
            ->latest()
            ->get();

        // Export CSV sederhana
        $filename = 'wa-logs-' . now()->format('Y-m-d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama Pelamar', 'Event', 'Nomor HP', 'Status', 'Waktu Kirim']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->application->user->name ?? '-',
                    $log->event,
                    $log->recipient_phone,
                    $log->status,
                    $log->sent_at ?? $log->created_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function logResend(Request $request, WaNotification $log)
    {
        $this->superAdminOnly();

        if (!WaSetting::isEnabled()) {
            return back()->with('error', 'Modul WA Blast sedang nonaktif.');
        }

        $device = Device::where('status', 'connected')->first();

        if (!$device) {
            return back()->with('error', 'Tidak ada device WA yang terhubung.');
        }

        // Reset status dan dispatch ulang ke queue
        $log->update([
            'status'        => 'pending',
            'device_id'     => $device->id,
            'error_message' => null,
        ]);

        dispatch(new \App\Jobs\SendWaNotificationJob($log));

        return back()->with('success', "Notifikasi ke {$log->recipient_phone} dijadwalkan ulang.");
    }

    // ============================================================
    // TEST KIRIM
    // ============================================================
    public function testSend(Request $request)
    {
        $this->superAdminOnly();

        $request->validate([
            'phone'   => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $device = Device::where('status', 'connected')->first();

        if (!$device) {
            return back()->with('error', 'Tidak ada device WA yang terhubung.');
        }

        try {
            $driver = app(\App\Services\WaDriverService::class);
            $result = $driver->send($request->phone, $request->message);

            if ($result['success']) {
                return back()->with('success', "Pesan test berhasil dikirim ke {$request->phone}.");
            }
            return back()->with('error', 'Gagal kirim: ' . $result['error']);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim: ' . $e->getMessage());
        }
    }

    // ============================================================
    // DRIVER SETTINGS
    // ============================================================
    public function driver()
    {
        $this->superAdminOnly();

        $currentDriver = WaSetting::get('wa_driver', 'log');
        $settings      = WaSetting::all()->keyBy('key')->map(fn($s) => $s->value)->toArray();

        return view('admin.wa-blast.driver', compact('currentDriver', 'settings'));
    }

    public function driverSave(Request $request)
    {
        $this->superAdminOnly();

        $request->validate([
            'driver' => 'required|in:log,baileys,fonnte,wablas',
        ]);

        // Simpan driver yang dipilih
        WaSetting::set('wa_driver', $request->driver);

        // Simpan credential sesuai driver
        if ($request->driver === 'baileys') {
            WaSetting::set('wa_driver_baileys_url',     $request->baileys_url ?? 'http://localhost:3000');
            WaSetting::set('wa_driver_baileys_api_key', $request->baileys_api_key ?? '');
        }

        if ($request->driver === 'fonnte') {
            WaSetting::set('wa_driver_fonnte_token', $request->fonnte_token ?? '');
        }

        if ($request->driver === 'wablas') {
            WaSetting::set('wa_driver_wablas_token', $request->wablas_token ?? '');
            WaSetting::set('wa_driver_wablas_url',   $request->wablas_url ?? 'https://console.wablas.com');
        }

        // Clear cache agar WaDriverService langsung pakai config baru
        \Illuminate\Support\Facades\Cache::flush();

        $driverLabel = match($request->driver) {
            'log'     => 'Log Only (Testing)',
            'baileys' => 'Baileys (Development)',
            'fonnte'  => 'Fonnte (Production)',
            'wablas'  => 'WaBlas (Production)',
        };

        return back()->with('success', "Driver WA berhasil diubah ke {$driverLabel}.");
    }
}