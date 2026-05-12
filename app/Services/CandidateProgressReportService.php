<?php

namespace App\Services;

use App\Models\Application;
use App\Models\JobPosition;
use Carbon\Carbon;

/**
 * Bangun data array untuk laporan "Candidates List Progress Report" dari DB.
 *
 * Mapping status setiap stage ke karakter:
 *   passed/pass/fit/fit_with_notes  → "OK"
 *   failed/fail/unfit                → "X"
 *   on_hold/hold/pending             → "-"
 *   tidak ada record                 → "-"
 */
class CandidateProgressReportService
{
    /**
     * @param  string $period      Format YYYY-MM (mis. "2025-01")
     * @param  int|null $positionId Job position id (null = semua)
     * @param  array $signers      ['approved'=>..., 'checked'=>..., 'prepared'=>...]
     * @param  string|null $userPic
     * @param  string|null $qualification
     * @return array data siap dirender
     */
    public function build(string $period, ?int $positionId, array $signers = [], ?string $userPic = null, ?string $qualification = null): array
    {
        [$year, $month] = array_pad(explode('-', $period), 2, null);
        $year  = (int) $year;
        $month = (int) $month;

        $start = Carbon::create($year, $month ?: 1, 1)->startOfMonth();
        $end   = $month
            ? $start->copy()->endOfMonth()
            : $start->copy()->endOfYear();

        $position = $positionId ? JobPosition::with('company','department')->find($positionId) : null;

        $applications = Application::with([
                'user.profile',
                'user.education',
                'user.experiences',
                'user.skills',
                'user.addresses',
                'job.company',
                'screenings',
                'interviews.results',
                'psikotestSessions',
                'medicalCheckup',
            ])
            ->whereBetween('created_at', [$start, $end])
            ->when($positionId, fn($q) => $q->where('job_position_id', $positionId))
            ->orderBy('id')
            ->get();

        $rows = $applications->values()->map(function (Application $app, int $i) {
            return $this->buildRow($app, $i + 1);
        })->all();

        $monthName = $month
            ? mb_strtoupper(Carbon::create($year, $month, 1)->locale('id')->isoFormat('MMMM').' '.$year)
            : (string) $year;

        $companyData = $position && $position->company
            ? $this->companyFromModel($position->company)
            : $this->companyDefault();

        return [
            'period'        => $monthName,
            'position'      => $position?->title ?? 'Semua Posisi',
            'qualification' => $qualification ?? $this->extractQualification($position),
            'user_pic'      => $userPic ?? '-',
            'city'          => $companyData['city'] ?? 'Bekasi',
            'report_date'   => Carbon::now()->locale('id')->isoFormat('D MMMM Y'),
            'signers'       => array_merge(['approved'=>'','checked'=>'','prepared'=>''], $signers),
            'company'       => $companyData,
            'total'         => count($rows),
            'rows'          => $rows,
        ];
    }

    /** Build satu baris kandidat dari Application. */
    protected function buildRow(Application $app, int $no): array
    {
        $u  = $app->user;
        $p  = $u?->profile;
        $ed = $u?->education?->sortByDesc('graduation_year')->first();
        $ex = $u?->experiences?->sortByDesc(fn($e) => $e->is_current ? '9999-99-99' : ($e->end_date ?? $e->start_date))->first();
        $addr = $u?->addresses?->where('is_primary', true)->first() ?? $u?->addresses?->first();

        // Skills → string gabungan
        $skills = $u?->skills?->pluck('skill_name')->filter()->implode(', ') ?: '-';

        // Stages
        $screening = $app->screenings?->sortByDesc('id')->first();
        $preScreening = $this->mapResult($screening?->result, ['passed'=>'OK','failed'=>'X','on_hold'=>'-']);

        $interviewHrd  = $this->latestInterviewMark($app, ['hr','pre_screening']);
        $interviewUser = $this->latestInterviewMark($app, ['user']);
        $interviewMgmt = $this->latestInterviewMark($app, ['technical','final','panel']);

        $psikotest = $app->psikotestSessions?->sortByDesc('id')->first();
        $psikotesMark = $this->mapResult($psikotest?->result, ['pass'=>'OK','fail'=>'X','pending'=>'-']);

        $mcu = $app->medicalCheckup;
        $mcuMark = $this->mapResult($mcu?->result, ['fit'=>'OK','fit_with_notes'=>'OK','unfit'=>'X','pending'=>'-']);

        $marks = [$preScreening,$interviewHrd,$interviewUser,$interviewMgmt,$psikotesMark,$mcuMark];
        $judgement = match (true) {
            in_array('X', $marks, true)                  => 'GAGAL',
            in_array($app->status, ['hired','offering_accepted','offered','offering'], true) => 'OK',
            count(array_filter($marks, fn($m)=>$m==='OK')) >= 4 => 'OK',
            default                                      => 'PROSES',
        };

        // Remarks: ambil dari notes terakhir (interview/screening) yang ada
        $remarks = $screening?->notes
            ?? $app->interviews?->flatMap->results?->sortByDesc('id')->first()?->notes
            ?? $mcu?->result_notes
            ?? '-';

        $name = $u?->name ?? '-';
        $birthPlace = $p?->birth_place ?? '-';
        $bornDate = $p?->birth_date
            ? Carbon::parse($p->birth_date)->locale('en')->isoFormat('dddd, D MMMM Y')
            : '-';
        $age = $p?->birth_date ? Carbon::parse($p->birth_date)->age : '-';
        $gender = match ($p?->gender) {
            'male'   => 'L',
            'female' => 'P',
            default  => '-',
        };
        $address = $addr ? trim(($addr->address ? $addr->address.', ' : '').($addr->city ?? '').($addr->province ? ', '.$addr->province : ''), ', ') : '-';

        return [
            'no'              => $no,
            'name'            => $name,
            'birth_place'     => $birthPlace,
            'born_date'       => $bornDate,
            'age'             => $age,
            'gender'          => $gender,
            'address'         => $address ?: '-',
            'school'          => $ed?->institution_name ?? '-',
            'major'           => $ed ? mb_strtoupper($ed->education_level).' '.($ed->field_of_study ?? '') : '-',
            'phone'           => $p?->phone ?? '-',
            'last_experience' => $ex?->company_name ?? '-',
            'last_position'   => $ex?->position_title ?? '-',
            'skills'          => $skills,
            'reference'       => '-', // belum ada kolom dedicated; bisa dari cover_letter di app
            'pre_screening'   => $preScreening,
            'interview_hrd'   => $interviewHrd,
            'interview_user'  => $interviewUser,
            'interview_mgmt'  => $interviewMgmt,
            'psikotes'        => $psikotesMark,
            'mcu'             => $mcuMark,
            'judgement'       => $judgement,
            'remarks'         => $remarks ? mb_substr($remarks, 0, 80) : '-',
        ];
    }

    /** Ambil result interview terbaru pada tipe-tipe tertentu, lalu map ke OK/X/-. */
    protected function latestInterviewMark(Application $app, array $types): string
    {
        $interview = $app->interviews?->whereIn('interview_type', $types)->sortByDesc('id')->first();
        if (!$interview) return '-';
        $result = $interview->results?->sortByDesc('id')->first();
        return $this->mapResult($result?->recommendation, ['pass'=>'OK','fail'=>'X','hold'=>'-']);
    }

    protected function mapResult($value, array $map): string
    {
        if ($value === null) return '-';
        return $map[$value] ?? '-';
    }

    protected function extractQualification(?JobPosition $pos): string
    {
        if (!$pos) return '-';
        $req = $pos->description ? strip_tags($pos->description) : '';
        // ambil 5 baris pertama
        $lines = preg_split('/\r?\n/', $req);
        $lines = array_slice(array_filter(array_map('trim', $lines)), 0, 5);
        if (empty($lines)) return '-';
        $out = '';
        foreach ($lines as $i => $l) $out .= ($i+1).'. '.$l."\n";
        return rtrim($out);
    }

    protected function companyFromModel($company): array
    {
        if (method_exists($company, 'forLetter')) {
            return $company->forLetter();
        }
        return [
            'name'    => $company->name ?? '',
            'code'    => $company->code ?? '',
            'address' => $company->address ?? '',
            'city'    => $company->city ?? 'Bekasi',
            'phone'   => $company->phone ?? '',
            'email'   => $company->email ?? '',
            'logo_url'=> $company->logo ? asset('storage/'.$company->logo) : '',
        ];
    }

    protected function companyDefault(): array
    {
        return [
            'name'    => \App\Models\SystemSetting::get('company_name', 'PT BONECOM TRICOM'),
            'code'    => 'BTC',
            'address' => \App\Models\SystemSetting::get('company_address', '-'),
            'city'    => 'Bekasi',
            'phone'   => \App\Models\SystemSetting::get('company_phone', '-'),
            'email'   => \App\Models\SystemSetting::get('company_email', '-'),
            'logo_url'=> '',
        ];
    }
}
