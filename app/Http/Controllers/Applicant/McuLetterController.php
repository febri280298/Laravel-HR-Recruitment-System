<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\MedicalCheckup;
use App\Services\ReportTemplateRenderer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class McuLetterController extends Controller
{
    public function download(MedicalCheckup $mcu)
    {
        // License checkpoint — block download PDF kalau trial habis.
        \App\Support\LicenseGuard::enforce('Download Surat MCU');
        try {
            // Eager-load semua relasi yang dipakai template — hindari N+1 + null deref
            $mcu->load(['application.user.profile', 'application.job.company', 'application.job.department']);

            $application = $mcu->application;
            if (!$application) {
                abort(404, 'Data lamaran tidak ditemukan untuk MCU ini.');
            }

            // Pastikan hanya pelamar yang bersangkutan
            if ((int) $application->user_id !== (int) auth()->id()) {
                abort(403, 'Akses ditolak.');
            }

            // Hanya bisa download jika MCU sudah dijadwalkan
            if (!in_array($mcu->status, ['scheduled','in_progress','completed'])) {
                abort(404, 'Surat pengantar belum tersedia.');
            }

            $user    = $application->user;
            $profile = $user?->profile;
            $job     = $application->job;
            $company = $job?->company;

            if (!$user) {
                abort(404, 'Data user tidak ditemukan.');
            }

            // Ambil data company lewat helper forLetter() supaya lengkap (code, city, hrd_*, mcu_clinic_*, dst).
            // Fallback ke SystemSetting / brand global kalau company di Job belum di-set.
            if ($company) {
                $companyData = $company->forLetter();
            } else {
                $brandName = \App\Models\SystemSetting::where('key','company_name')->value('value')
                          ?? config('app.name', 'Bonecom Career');
                $companyData = [
                    'name'    => $brandName,
                    'short_name' => $brandName,
                    'address' => \App\Models\SystemSetting::where('key','company_address')->value('value') ?? '-',
                    'city'    => '',
                    'phone'   => \App\Models\SystemSetting::where('key','company_phone')->value('value') ?? '-',
                    'email'   => \App\Models\SystemSetting::where('key','company_email')->value('value') ?? '-',
                    'website' => '',
                    'logo'    => null,
                    'code'    => 'BC',
                    'hrd_name' => 'HRD',
                    'hrd_title' => 'Human Resources Development',
                    'hrd_signature' => null,
                    'surat_prefix' => 'BC',
                    'mcu_clinic_name' => null,
                    'mcu_clinic_address' => null,
                    'mcu_clinic_phone' => null,
                ];
            }

            $suratPrefix = $companyData['surat_prefix'] ?: ($companyData['code'] ?: 'MCU');

            $data = [
                'mcu'         => $mcu,
                'application' => $application,
                'user'        => $user,
                'profile'     => $profile,
                'job'         => $job,
                'company'     => $companyData,
                'nomor_surat' => $suratPrefix . '/MCU/' . date('Y') . '/' . str_pad($mcu->id, 4, '0', STR_PAD_LEFT),
                'tanggal_surat' => now()->locale('id')->isoFormat('D MMMM Y'),
            ];

            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $user->name ?? 'kandidat');
            $filename = 'Surat_Pengantar_MCU_' . $safeName . '.pdf';

            // Pakai template kustom dari admin jika tersedia, fallback ke blade lama.
            $renderer = app(ReportTemplateRenderer::class);
            $companyId = $company?->id;
            if ($tpl = $renderer->findActive('mcu_letter', $companyId)) {
                return $renderer->toPdf($tpl, $data)->download($filename);
            }

            $pdf = Pdf::loadView('pdf.surat-pengantar-mcu', $data)
                ->setPaper('a4', 'portrait');

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            \Log::error('MCU letter download failed', [
                'mcu_id' => $mcu->id ?? null,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            abort(500, 'Gagal membuat surat pengantar MCU. Tim kami sudah dinotifikasi. Silakan hubungi HRD.');
        }
    }
}
