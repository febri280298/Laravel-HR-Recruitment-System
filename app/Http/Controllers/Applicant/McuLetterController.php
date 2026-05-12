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
        // Pastikan hanya pelamar yang bersangkutan
        if ($mcu->application->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        // Hanya bisa download jika MCU sudah dijadwalkan
        if (!in_array($mcu->status, ['scheduled','in_progress','completed'])) {
            abort(404, 'Surat pengantar belum tersedia.');
        }

        $data = [
            'mcu'         => $mcu,
            'application' => $mcu->application->load('user.profile','job.department'),
            'user'        => $mcu->application->user,
            'profile'     => $mcu->application->user->profile,
            'job'         => $mcu->application->job,
            'company'     => [
                'name'    => \App\Models\SystemSetting::where('key','company_name')->value('value') ?? 'PT. RecruitSys Indonesia',
                'email'   => \App\Models\SystemSetting::where('key','company_email')->value('value') ?? 'hr@recruitsys.com',
                'address' => \App\Models\SystemSetting::where('key','company_address')->value('value') ?? 'Jakarta, Indonesia',
            ],
            'nomor_surat' => 'MCU/' . date('Y') . '/' . str_pad($mcu->id, 4, '0', STR_PAD_LEFT),
            'tanggal_surat' => now()->locale('id')->isoFormat('D MMMM Y'),
        ];

        $filename = 'Surat_Pengantar_MCU_' . str_replace(' ', '_', $mcu->application->user->name) . '.pdf';

        // Pakai template kustom dari admin jika tersedia, fallback ke blade lama.
        $renderer = app(ReportTemplateRenderer::class);
        $companyId = optional($mcu->application->job->company ?? null)->id;
        if ($tpl = $renderer->findActive('mcu_letter', $companyId)) {
            return $renderer->toPdf($tpl, $data)->download($filename);
        }

        $pdf = Pdf::loadView('pdf.surat-pengantar-mcu', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}
