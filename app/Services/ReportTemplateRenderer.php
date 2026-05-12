<?php

namespace App\Services;

use App\Models\ReportTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;

/**
 * Render template HTML drag-and-drop menjadi HTML jadi (token replaced)
 * dan opsional menjadi PDF lewat DomPDF.
 *
 * Token format: {{group.field}}
 * - Mendukung dot notation (Laravel data_get): {{user.profile.birth_place}}
 * - Mendukung filter: {{hiring.offered_salary|money}}, {{profile.birth_date|date}}
 *   Filter yang tersedia: money, date, datetime, upper, lower, ucwords
 * - Loop: {{#each rows}}...{{this.col}}...{{/each}}  (untuk laporan tabel)
 */
class ReportTemplateRenderer
{
    /**
     * Render template ke HTML lengkap (siap di-feed ke DomPDF / preview iframe).
     */
    public function render(ReportTemplate $template, array $data = []): string
    {
        $html = (string) $template->html;
        $css  = (string) $template->css;

        $html = $this->renderEachBlocks($html, $data);
        $html = $this->replaceTokens($html, $data);

        return View::make('pdf.template-render', [
            'css'         => $css,
            'html'        => $html,
            'paper'       => $template->paper_size,
            'orientation' => $template->orientation,
            'title'       => $template->name,
        ])->render();
    }

    /**
     * Render template lalu kembalikan instance DomPDF.
     */
    public function toPdf(ReportTemplate $template, array $data = [])
    {
        $html = $this->render($template, $data);

        return Pdf::loadHTML($html)
            ->setPaper(strtolower($template->paper_size ?: 'a4'), $template->orientation ?: 'portrait');
    }

    /**
     * Cari template aktif berdasarkan tipe (opsional company).
     * Return null jika tidak ada — caller harus fallback ke blade lama.
     */
    public function findActive(string $type, ?int $companyId = null): ?ReportTemplate
    {
        $q = ReportTemplate::where('type', $type)->where('is_active', true);

        if ($companyId) {
            $byCompany = (clone $q)->where('company_id', $companyId)->orderByDesc('is_default')->orderByDesc('updated_at')->first();
            if ($byCompany) return $byCompany;
        }

        return $q->whereNull('company_id')
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->first();
    }

    /**
     * Sample data per-tipe untuk preview di editor.
     */
    public function sampleData(string $type): array
    {
        $common = [
            'now' => [
                'date'      => Carbon::now()->locale('id')->isoFormat('D MMMM Y'),
                'date_full' => Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y'),
                'time'      => Carbon::now()->format('H:i'),
                'year'      => Carbon::now()->year,
            ],
            'app' => [
                'name' => config('app.name', 'RecruitSys'),
            ],
            'company' => [
                'name'    => 'PT BONECOM TRICOM',
                'code'    => 'BTC',
                'address' => 'Jl. Contoh No. 123, Jakarta Selatan',
                'city'    => 'Jakarta',
                'phone'   => '021-12345678',
                'email'   => 'hrd@bonecom.co.id',
                'logo_url'=> '',
                'hrd_name'  => 'Intan Permata',
                'hrd_title' => 'HR Manager',
                'hrd_signature_url' => '',
            ],
        ];

        $extra = match ($type) {
            'offering_letter', 'rejection_letter', 'contract_letter', 'invitation_letter' => [
                'user'    => ['name'=>'Budi Santoso','email'=>'budi@example.com','phone'=>'08123456789'],
                'profile' => ['birth_place'=>'Bandung','birth_date'=>'15 Januari 1995','address'=>'Jl. Mawar No. 5','gender'=>'Laki-laki'],
                'job'     => ['title'=>'Software Engineer','position_type'=>'Staff','department'=>['name'=>'IT Development']],
                'hiring'  => ['position'=>'Software Engineer','offered_salary'=>'Rp 8.500.000','start_date'=>'01 Juni 2026','offering_expires'=>'15 Mei 2026','offering_notes'=>'Tunjangan transport, makan siang, BPJS'],
                'nomor_surat'   => '001/HRD/V/2026',
                'tanggal_surat' => Carbon::now()->locale('id')->isoFormat('D MMMM Y'),
            ],
            'mcu_letter' => [
                'user'    => ['name'=>'Budi Santoso'],
                'profile' => ['birth_place'=>'Bandung','birth_date'=>'15 Januari 1995','gender'=>'Laki-laki','address'=>'Jl. Mawar No. 5'],
                'mcu'     => ['scheduled_date'=>'10 Mei 2026','clinic_name'=>'Klinik Sehat Sentosa','clinic_address'=>'Jl. Sehat No.10','notes'=>'Bawa identitas asli'],
                'job'     => ['title'=>'Software Engineer','department'=>['name'=>'IT Development']],
                'nomor_surat'   => '002/HRD-MCU/V/2026',
                'tanggal_surat' => Carbon::now()->locale('id')->isoFormat('D MMMM Y'),
            ],
            'report_applicant', 'report_hired', 'report_general' => [
                'title'   => 'Laporan Pelamar',
                'filters' => ['date_from'=>'01 April 2026','date_to'=>'30 April 2026','status'=>'Semua'],
                'total'   => 3,
                'rows'    => [
                    ['no'=>1,'name'=>'Budi Santoso','position'=>'Software Engineer','status'=>'Hired'],
                    ['no'=>2,'name'=>'Siti Aminah','position'=>'UI/UX Designer','status'=>'Interview'],
                    ['no'=>3,'name'=>'Joko Prabowo','position'=>'QA Tester','status'=>'Applied'],
                ],
            ],
            'report_candidate_progress' => [
                'period'        => 'JANUARI 2025',
                'position'      => 'Quality Assurance',
                'qualification' => "1. Tidak berkacamata\n2. Dapat bekerja dalam team maupun individu\n3. Nilai MTK min 7.0",
                'user_pic'      => 'Mr. Yayan Nuryana',
                'city'          => 'Bekasi',
                'report_date'   => Carbon::now()->locale('id')->isoFormat('D MMMM Y'),
                'signers'       => ['approved'=>'M. INDRA S','checked'=>'Intan Puspita Sari','prepared'=>'Maharani Mutiara'],
                'total'         => 1,
                'rows' => [[
                    'no' => 1,
                    'name' => 'Amirul Hartanto',
                    'birth_place' => 'Tegal',
                    'born_date' => 'Monday, 10 February 2003',
                    'age' => 27,
                    'gender' => 'L',
                    'address' => 'Pemalang, Jawa Tengah',
                    'school' => 'Universitas Panca Sakti Tegal',
                    'major' => 'S1 Teknik Informatika',
                    'phone' => '-',
                    'last_experience' => 'PT Roda Perkasa',
                    'last_position' => 'IT Support',
                    'skills' => 'IT Support',
                    'reference' => 'Jobstreet',
                    'pre_screening' => 'OK',
                    'interview_hrd' => 'OK',
                    'interview_user' => 'OK',
                    'interview_mgmt' => '-',
                    'psikotes' => 'X',
                    'mcu' => '-',
                    'judgement' => 'GAGAL',
                    'remarks' => 'Hasil Assesment tidak memumpuni',
                ]],
            ],
            default => [],
        };

        return array_merge($common, $extra);
    }

    /**
     * Replace {{token}} dengan dot notation + filter pipe.
     */
    protected function replaceTokens(string $html, array $data): string
    {
        return preg_replace_callback(
            '/\{\{\s*([a-zA-Z0-9_.\-]+)(?:\s*\|\s*([a-zA-Z]+))?\s*\}\}/',
            function ($m) use ($data) {
                $key    = $m[1];
                $filter = $m[2] ?? null;
                $value  = data_get($data, $key, '');
                return $this->applyFilter($value, $filter);
            },
            $html
        );
    }

    /**
     * Render block {{#each items}} ... {{/each}}.
     * Di dalam blok, gunakan {{this.field}} untuk akses item saat ini.
     */
    protected function renderEachBlocks(string $html, array $data): string
    {
        return preg_replace_callback(
            '/\{\{\s*#each\s+([a-zA-Z0-9_.\-]+)\s*\}\}([\s\S]*?)\{\{\s*\/each\s*\}\}/',
            function ($m) use ($data) {
                $items = data_get($data, $m[1], []);
                if (!is_iterable($items)) return '';
                $tpl = $m[2];
                $out = '';
                foreach ($items as $idx => $item) {
                    $row = is_array($item) ? $item : (array) $item;
                    $row['_index'] = $idx + 1;
                    $row['this']   = $row;
                    $out .= $this->replaceTokens($tpl, $row);
                }
                return $out;
            },
            $html
        );
    }

    protected function applyFilter($value, ?string $filter): string
    {
        if ($filter === null) return (string) ($value ?? '');

        return match (strtolower($filter)) {
            'money'    => is_numeric($value) ? 'Rp ' . number_format((float)$value, 0, ',', '.') : (string)$value,
            'date'     => $this->safeDate($value, 'D MMMM Y'),
            'datetime' => $this->safeDate($value, 'D MMMM Y, HH:mm'),
            'upper'    => mb_strtoupper((string)$value),
            'lower'    => mb_strtolower((string)$value),
            'ucwords'  => ucwords(mb_strtolower((string)$value)),
            default    => (string)($value ?? ''),
        };
    }

    protected function safeDate($value, string $format): string
    {
        if (empty($value)) return '';
        try {
            return Carbon::parse($value)->locale('id')->isoFormat($format);
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }
}
