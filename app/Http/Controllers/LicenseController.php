<?php

namespace App\Http\Controllers;

use App\Services\LicenseService;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function __construct(private LicenseService $license) {}

    /** Halaman trial expired / aktivasi license. */
    public function expired()
    {
        $data = [
            'days_remaining'  => $this->license->daysRemaining(),
            'is_expired'      => $this->license->isExpired(),
            'is_activated'    => $this->license->isActivated(),
            'fingerprint'     => $this->license->fingerprint(),
            'install_date'    => $this->license->getInstallDate(),
            'whatsapp_url'    => $this->license->whatsappContactUrl(),
            'contact_display' => LicenseService::CONTACT_DISPLAY,
            'trial_days'      => LicenseService::TRIAL_DAYS,
        ];
        return view('license.expired', $data);
    }

    /** Submit activation key. */
    public function activate(Request $request)
    {
        $request->validate([
            'activation_key' => ['required', 'string', 'min:8', 'max:64'],
        ], [
            'activation_key.required' => 'Masukkan activation key dulu.',
        ]);

        $ok = $this->license->activate($request->input('activation_key'));
        if (!$ok) {
            return back()->withInput()->with('error', 'Activation key tidak valid. Pastikan key sama persis dengan yang dikirim developer (perhatikan tanda strip).');
        }

        return redirect('/')->with('success', 'License berhasil diaktivasi. Terima kasih sudah pakai RecruitSys.');
    }
}
