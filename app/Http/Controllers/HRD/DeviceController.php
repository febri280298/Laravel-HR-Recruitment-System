<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\WaSetting;
use App\Models\WaNotification;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::orderByRaw("FIELD(status, 'connected', 'connecting', 'disconnected', 'banned')")
            ->get();

        // Tambahkan statistik manual per device
        foreach ($devices as $device) {
            $device->sent_today   = WaNotification::where('device_id', $device->id)
                ->whereDate('created_at', today())
                ->where('status', 'sent')
                ->count();
            $device->failed_today = WaNotification::where('device_id', $device->id)
                ->whereDate('created_at', today())
                ->where('status', 'failed')
                ->count();
            $device->total_month  = WaNotification::where('device_id', $device->id)
                ->whereMonth('created_at', now()->month)
                ->count();
        }

        $activeDeviceId = WaSetting::get('wa_active_device_id');
        $waEnabled      = WaSetting::isEnabled();

        $recentLogs = WaNotification::with('application.user')
            ->whereDate('created_at', today())
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total_today'   => WaNotification::whereDate('created_at', today())->count(),
            'sent_today'    => WaNotification::whereDate('created_at', today())->where('status', 'sent')->count(),
            'failed_today'  => WaNotification::whereDate('created_at', today())->where('status', 'failed')->count(),
            'pending_today' => WaNotification::whereDate('created_at', today())->where('status', 'pending')->count(),
        ];

        return view('hrd.devices.index', compact(
            'devices',
            'activeDeviceId',
            'waEnabled',
            'recentLogs',
            'stats'
        ));
    }
}