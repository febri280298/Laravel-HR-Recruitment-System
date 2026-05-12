<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\MedicalCheckup;
use App\Models\PsikotestSession;
use App\Models\Hiring;
use App\Models\JobPosition;
use App\Models\Department;
use App\Models\Company;
use App\Exports\ReportExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Halaman utama laporan HRD.
     * Menampilkan ringkasan + filter (tanggal, posisi, departemen, status, tipe posisi).
     */
    public function index(Request $request)
    {
        [$from, $to] = $this->parseDateRange($request);

        $filters = [
            'date_from'     => $from->toDateString(),
            'date_to'       => $to->toDateString(),
            'department_id' => $request->department_id,
            'job_id'        => $request->job_id,
            'company_id'    => $request->company_id,
            'status'        => $request->status,
            'position_type' => $request->position_type, // staff / non_staff
        ];

        $appQuery = $this->applicationQuery($filters);

        // ── Core KPIs ──
        $baseCount = (clone $appQuery)->count();
        $stats = [
            'total_applications' => $baseCount,
            'new_applicants'     => (clone $appQuery)->distinct('user_id')->count('user_id'),
            'in_process'         => (clone $appQuery)->whereNotIn('status', ['hired','rejected','withdrawn'])->count(),
            'total_hired'        => (clone $appQuery)->where('status','hired')->count(),
            'total_rejected'     => (clone $appQuery)->where('status','rejected')->count(),
            'total_withdrawn'    => (clone $appQuery)->where('status','withdrawn')->count(),
            'conversion_rate'    => $baseCount > 0
                ? round(((clone $appQuery)->where('status','hired')->count() / $baseCount) * 100, 1)
                : 0,
        ];

        // ── Funnel rekrutmen ──
        $funnel = $this->buildFunnel($filters);

        // ── Breakdown per status ──
        $byStatus = (clone $appQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total','status');

        // ── Breakdown per departemen ──
        $byDepartment = (clone $appQuery)
            ->join('job_positions', 'applications.job_position_id', '=', 'job_positions.id')
            ->leftJoin('departments', 'job_positions.department_id', '=', 'departments.id')
            ->selectRaw('COALESCE(departments.name, "Lainnya") as dept, COUNT(*) as total')
            ->groupBy('dept')
            ->orderByDesc('total')
            ->pluck('total','dept');

        // ── Breakdown per posisi / lowongan ──
        $byJob = (clone $appQuery)
            ->join('job_positions', 'applications.job_position_id', '=', 'job_positions.id')
            ->selectRaw('job_positions.title as title, job_positions.position_type as ptype, COUNT(*) as total,
                         SUM(CASE WHEN applications.status = "hired" THEN 1 ELSE 0 END) as hired_count')
            ->groupBy('job_positions.id','title','ptype')
            ->orderByDesc('total')
            ->limit(15)
            ->get();

        // ── Trend bulanan (12 bulan terakhir) ──
        $monthlyTrend = $this->buildMonthlyTrend($filters);

        // ── Interview summary ──
        $interviewStats = $this->buildInterviewStats($filters);

        // ── MCU summary ──
        $mcuStats = $this->buildMcuStats($filters);

        // ── Psikotest summary ──
        $psikoStats = $this->buildPsikoStats($filters);

        // ── Hiring summary ──
        $hiringStats = $this->buildHiringStats($filters);

        // ── Data untuk filter dropdown ──
        $departments = Department::where('status','active')->orderBy('name')->get();
        $jobs        = JobPosition::orderBy('title')->get(['id','title','position_type','department_id']);
        $companies   = Company::where('is_active', true)->orderBy('name')->get(['id','name']);

        return view('hrd.reports.index', compact(
            'stats','funnel','byStatus','byDepartment','byJob',
            'monthlyTrend','interviewStats','mcuStats','psikoStats','hiringStats',
            'departments','jobs','companies','filters'
        ));
    }

    /**
     * Generate "Candidates List Progress Report" — ringkasan progress kandidat
     * per posisi & periode dalam format Excel / PDF / HTML.
     * Pre-fill period & posisi dari filter halaman laporan utama.
     */
    public function candidateProgress(
        Request $request,
        \App\Services\CandidateProgressReportService $service,
        \App\Services\ReportTemplateRenderer $renderer
    ) {
        $data = $request->validate([
            'period'        => ['required','regex:/^\d{4}-\d{2}$/'],
            'position_id'   => ['nullable','integer','exists:job_positions,id'],
            'user_pic'      => ['nullable','string','max:200'],
            'qualification' => ['nullable','string','max:2000'],
            'approved'      => ['nullable','string','max:200'],
            'checked'       => ['nullable','string','max:200'],
            'prepared'      => ['nullable','string','max:200'],
            'mode'          => ['nullable','in:pdf,html,excel'],
        ]);

        $payload = $service->build(
            $data['period'],
            $data['position_id'] ?? null,
            ['approved'=>$data['approved']??'', 'checked'=>$data['checked']??'', 'prepared'=>$data['prepared']??''],
            $data['user_pic'] ?? null,
            $data['qualification'] ?? null,
        );

        $mode     = $data['mode'] ?? 'pdf';
        $filename = 'candidate-progress-'.$data['period'];

        if ($mode === 'excel') {
            return Excel::download(new \App\Exports\CandidateProgressExport($payload), $filename.'.xlsx');
        }

        // Pakai template kustom kalau ada, fallback blade default.
        $tpl = $renderer->findActive('report_candidate_progress');
        if ($tpl) {
            if ($mode === 'html') {
                return response($renderer->render($tpl, $payload))->header('Content-Type','text/html');
            }
            return $renderer->toPdf($tpl, $payload)
                ->setPaper('a4','landscape')
                ->stream($filename.'.pdf');
        }

        if ($mode === 'html') {
            return view('pdf.candidate-progress', $payload);
        }
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.candidate-progress', $payload)
            ->setPaper('a4','landscape')
            ->stream($filename.'.pdf');
    }

    /**
     * Export laporan dalam format CSV (ringan, tanpa dependensi tambahan).
     * Format Excel/PDF diarahkan ke CSV juga sebagai fallback yang kompatibel.
     */
    public function export(Request $request)
    {
        $type   = $request->type   ?? 'applications';
        $format = $request->format ?? 'csv';

        [$from, $to] = $this->parseDateRange($request);
        $filters = [
            'date_from'     => $from->toDateString(),
            'date_to'       => $to->toDateString(),
            'department_id' => $request->department_id,
            'job_id'        => $request->job_id,
            'company_id'    => $request->company_id,
            'status'        => $request->status,
            'position_type' => $request->position_type,
        ];

        [$headers, $rows, $filename] = match ($type) {
            'applications' => $this->exportApplications($filters),
            'applicants'   => $this->exportApplicants($filters),
            'interviews'   => $this->exportInterviews($filters),
            'mcu'          => $this->exportMcu($filters),
            'psikotest'    => $this->exportPsikotest($filters),
            'hired'        => $this->exportHired($filters),
            'by_department'=> $this->exportByDepartment($filters),
            'by_job'       => $this->exportByJob($filters),
            'funnel'       => $this->exportFunnel($filters),
            default        => $this->exportApplications($filters),
        };

        $filename .= '_' . now()->format('Ymd_His');
        $title    = ucwords(str_replace('_',' ', $type));

        // ── PDF via dompdf ──
        if ($format === 'pdf' && class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            // Pakai template kustom admin jika ada (untuk tipe report_general).
            $renderer = app(\App\Services\ReportTemplateRenderer::class);
            if ($tpl = $renderer->findActive('report_general')) {
                $rowsArr = collect($rows)->map(function ($r, $i) use ($headers) {
                    if (is_array($r) && array_is_list($r)) {
                        $row = ['no' => $i + 1];
                        foreach ($r as $k => $v) {
                            $row[\Illuminate\Support\Str::slug($headers[$k] ?? "col_$k", '_')] = $v;
                        }
                        return $row;
                    }
                    return $r + ['no' => $i + 1];
                })->all();

                $pdf = $renderer->toPdf($tpl, [
                    'title'   => $title,
                    'headers' => $headers,
                    'rows'    => $rowsArr,
                    'filters' => $filters,
                    'total'   => count($rows),
                ]);
                return $pdf->download($filename.'.pdf');
            }

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('hrd.reports.pdf', [
                'title'   => $title,
                'headers' => $headers,
                'rows'    => $rows,
                'filters' => $filters,
            ])->setPaper('a4','landscape');
            return $pdf->download($filename.'.pdf');
        }

        // ── Excel (.xlsx) via maatwebsite/excel — kolom terpisah rapi ──
        if ($format === 'excel') {
            return Excel::download(
                new ReportExport($headers, $rows, $title),
                $filename.'.xlsx',
                \Maatwebsite\Excel\Excel::XLSX
            );
        }

        // ── CSV (delimiter = semicolon agar Excel locale ID/EU langsung split kolom) ──
        return $this->streamCsv($filename.'.csv', $headers, $rows);
    }

    // ═══════════════════════════════════════════════════════════════
    //  QUERY BUILDERS
    // ═══════════════════════════════════════════════════════════════

    private function applicationQuery(array $f)
    {
        $q = Application::query()->from('applications');

        if (!empty($f['date_from'])) {
            $q->whereDate('applications.created_at', '>=', $f['date_from']);
        }
        if (!empty($f['date_to'])) {
            $q->whereDate('applications.created_at', '<=', $f['date_to']);
        }
        if (!empty($f['status'])) {
            $q->where('applications.status', $f['status']);
        }
        if (!empty($f['job_id'])) {
            $q->where('applications.job_position_id', $f['job_id']);
        }
        if (!empty($f['department_id']) || !empty($f['company_id']) || !empty($f['position_type'])) {
            $q->whereIn('applications.job_position_id', function ($sub) use ($f) {
                $sub->select('id')->from('job_positions');
                if (!empty($f['department_id'])) $sub->where('department_id', $f['department_id']);
                if (!empty($f['company_id']))    $sub->where('company_id',    $f['company_id']);
                if (!empty($f['position_type'])) $sub->where('position_type', $f['position_type']);
            });
        }

        return $q;
    }

    private function parseDateRange(Request $request): array
    {
        $to   = $request->filled('date_to')   ? Carbon::parse($request->date_to)->endOfDay()     : Carbon::now()->endOfDay();
        $from = $request->filled('date_from') ? Carbon::parse($request->date_from)->startOfDay() : $to->copy()->subDays(30)->startOfDay();
        return [$from, $to];
    }

    private function buildFunnel(array $f): array
    {
        $base = $this->applicationQuery($f);

        $screeningStatuses = ['screening','interview','assessment','offered','offering','offering_accepted',
                              'staff_medical','staff_contract','hired'];
        $interviewStatuses = ['interview','assessment','offered','offering','offering_accepted',
                              'staff_medical','staff_contract','hired'];
        $assessmentStatuses= ['assessment','offered','offering','offering_accepted',
                              'staff_medical','staff_contract','hired'];
        $mcuStatuses       = ['staff_medical','staff_contract','offering','offering_accepted','hired'];
        $offerStatuses     = ['offered','offering','offering_accepted','staff_contract','hired'];

        return [
            'applied'    => (clone $base)->count(),
            'screening'  => (clone $base)->whereIn('status', $screeningStatuses)->count(),
            'interview'  => (clone $base)->whereIn('status', $interviewStatuses)->count(),
            'assessment' => (clone $base)->whereIn('status', $assessmentStatuses)->count(),
            'mcu'        => (clone $base)->whereIn('status', $mcuStatuses)->count(),
            'offered'    => (clone $base)->whereIn('status', $offerStatuses)->count(),
            'hired'      => (clone $base)->where('status','hired')->count(),
            'rejected'   => (clone $base)->where('status','rejected')->count(),
        ];
    }

    private function buildMonthlyTrend(array $f): array
    {
        $to   = Carbon::parse($f['date_to']);
        $from = $to->copy()->subMonths(11)->startOfMonth();
        $out = [];
        for ($m = $from->copy(); $m->lte($to); $m->addMonth()) {
            $start = $m->copy()->startOfMonth();
            $end   = $m->copy()->endOfMonth();
            $mf = $f;
            $mf['date_from'] = $start->toDateString();
            $mf['date_to']   = $end->toDateString();
            $q = $this->applicationQuery($mf);
            $out[] = [
                'label'   => $m->format('M Y'),
                'applied' => (clone $q)->count(),
                'hired'   => (clone $q)->where('status','hired')->count(),
                'rejected'=> (clone $q)->where('status','rejected')->count(),
            ];
        }
        return $out;
    }

    private function buildInterviewStats(array $f): array
    {
        $q = Interview::query()
            ->join('applications','interviews.application_id','=','applications.id')
            ->whereBetween('interviews.scheduled_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59']);

        if (!empty($f['job_id']))        $q->where('applications.job_position_id', $f['job_id']);
        if (!empty($f['department_id']) || !empty($f['company_id']) || !empty($f['position_type'])) {
            $q->whereIn('applications.job_position_id', function($sub) use ($f) {
                $sub->select('id')->from('job_positions');
                if (!empty($f['department_id'])) $sub->where('department_id',$f['department_id']);
                if (!empty($f['company_id']))    $sub->where('company_id',$f['company_id']);
                if (!empty($f['position_type'])) $sub->where('position_type',$f['position_type']);
            });
        }

        return [
            'total'     => (clone $q)->count(),
            'scheduled' => (clone $q)->where('interviews.status','scheduled')->count(),
            'completed' => (clone $q)->where('interviews.status','completed')->count(),
            'cancelled' => (clone $q)->where('interviews.status','cancelled')->count(),
            'by_type'   => (clone $q)->selectRaw('interviews.interview_type as t, COUNT(*) as c')
                                    ->groupBy('t')->pluck('c','t'),
        ];
    }

    private function buildMcuStats(array $f): array
    {
        $q = MedicalCheckup::query()
            ->join('applications','medical_checkups.application_id','=','applications.id')
            ->whereBetween('medical_checkups.created_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59']);

        if (!empty($f['job_id'])) $q->where('applications.job_position_id', $f['job_id']);

        return [
            'total'     => (clone $q)->count(),
            'scheduled' => (clone $q)->where('medical_checkups.status','scheduled')->count(),
            'completed' => (clone $q)->where('medical_checkups.status','completed')->count(),
            'fit'       => (clone $q)->where('medical_checkups.result','fit')->count(),
            'fit_notes' => (clone $q)->where('medical_checkups.result','fit_with_notes')->count(),
            'unfit'     => (clone $q)->where('medical_checkups.result','unfit')->count(),
        ];
    }

    private function buildPsikoStats(array $f): array
    {
        $q = PsikotestSession::query()
            ->join('applications','psikotest_sessions.application_id','=','applications.id')
            ->whereBetween('psikotest_sessions.created_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59']);

        if (!empty($f['job_id'])) $q->where('applications.job_position_id', $f['job_id']);

        $total     = (clone $q)->count();
        $completed = (clone $q)->where('psikotest_sessions.status','completed')->count();
        $avgScore  = (clone $q)->where('psikotest_sessions.status','completed')
                                ->avg('psikotest_sessions.score');

        return [
            'total'       => $total,
            'pending'     => (clone $q)->where('psikotest_sessions.status','pending')->count(),
            'in_progress' => (clone $q)->where('psikotest_sessions.status','in_progress')->count(),
            'completed'   => $completed,
            'expired'     => (clone $q)->where('psikotest_sessions.status','expired')->count(),
            'avg_score'   => $avgScore ? round($avgScore, 1) : 0,
            'violations'  => (clone $q)->sum('psikotest_sessions.violation_count'),
        ];
    }

    private function buildHiringStats(array $f): array
    {
        $q = Hiring::query()
            ->join('applications','hiring.application_id','=','applications.id')
            ->whereBetween('hiring.created_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59']);

        if (!empty($f['job_id'])) $q->where('applications.job_position_id', $f['job_id']);

        return [
            'total'            => (clone $q)->count(),
            'offering'         => (clone $q)->where('hiring.status','offering')->count(),
            'offering_accepted'=> (clone $q)->where('hiring.status','offering_accepted')->count(),
            'offering_rejected'=> (clone $q)->where('hiring.status','offering_rejected')->count(),
            'contract'         => (clone $q)->where('hiring.status','contract')->count(),
            'signed'           => (clone $q)->whereNotNull('hiring.signed_at')->count(),
            'avg_salary'       => (clone $q)->where('hiring.status','offering_accepted')
                                            ->avg('hiring.offered_salary') ?? 0,
        ];
    }

    // ═══════════════════════════════════════════════════════════════
    //  EXPORT BUILDERS
    // ═══════════════════════════════════════════════════════════════

    private function exportApplications(array $f): array
    {
        $rows = $this->applicationQuery($f)
            ->with(['user.profile','job.department','job.company'])
            ->orderBy('applications.created_at','desc')
            ->get()
            ->map(fn($a) => [
                $a->id,
                optional($a->created_at)->format('Y-m-d H:i'),
                $a->user->name ?? '-',
                $a->user->email ?? '-',
                $a->user->nik ?? '-',
                optional($a->user->profile)->phone ?? '-',
                $a->job->title ?? '-',
                $a->job->position_type ?? '-',
                $a->job->department->name ?? '-',
                $a->job->company->name ?? '-',
                $a->status,
                $a->ranking_score ?? '-',
                $a->ranking_position ?? '-',
            ])->toArray();

        $headers = ['ID','Tanggal Lamar','Nama','Email','NIK','Telepon',
                    'Posisi','Tipe Posisi','Departemen','Perusahaan',
                    'Status','Skor Ranking','Peringkat'];
        return [$headers, $rows, 'laporan_lamaran'];
    }

    private function exportApplicants(array $f): array
    {
        $rows = $this->applicationQuery($f)
            ->with(['user.profile','user.education','user.experiences'])
            ->get()
            ->groupBy('user_id')
            ->map(function ($group) {
                $a = $group->first();
                $u = $a->user;
                return [
                    $u->id,
                    $u->name,
                    $u->email,
                    $u->nik ?? '-',
                    optional($u->profile)->phone ?? '-',
                    optional($u->profile)->gender ?? '-',
                    optional($u->profile)->birth_date?->format('Y-m-d') ?? '-',
                    $u->education->count(),
                    $u->experiences->count(),
                    $group->count(),
                    $u->created_at->format('Y-m-d'),
                ];
            })->values()->toArray();

        $headers = ['User ID','Nama','Email','NIK','Telepon','Gender','Tgl Lahir',
                    'Jumlah Pendidikan','Jumlah Pengalaman','Jumlah Lamaran','Terdaftar'];
        return [$headers, $rows, 'laporan_pelamar'];
    }

    private function exportInterviews(array $f): array
    {
        $q = Interview::with(['application.user','application.job.department','panels.user','results'])
            ->join('applications','interviews.application_id','=','applications.id')
            ->whereBetween('interviews.scheduled_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59'])
            ->select('interviews.*');

        if (!empty($f['job_id'])) $q->where('applications.job_position_id',$f['job_id']);

        $rows = $q->orderByDesc('interviews.scheduled_at')->get()->map(fn($i) => [
            $i->id,
            $i->scheduled_at?->format('Y-m-d H:i'),
            $i->interview_type,
            $i->status,
            $i->application->user->name ?? '-',
            $i->application->job->title ?? '-',
            $i->application->job->department->name ?? '-',
            $i->location ?? '-',
            $i->panels->pluck('user.name')->implode(', '),
            $i->results->avg('score') ? round($i->results->avg('score'),1) : '-',
        ])->toArray();

        $headers = ['ID','Jadwal','Tipe','Status','Kandidat','Posisi','Departemen',
                    'Lokasi','Panel/Interviewer','Skor Rata-rata'];
        return [$headers, $rows, 'laporan_interview'];
    }

    private function exportMcu(array $f): array
    {
        $q = MedicalCheckup::with(['application.user','application.job'])
            ->join('applications','medical_checkups.application_id','=','applications.id')
            ->whereBetween('medical_checkups.created_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59'])
            ->select('medical_checkups.*');

        if (!empty($f['job_id'])) $q->where('applications.job_position_id',$f['job_id']);

        $rows = $q->orderByDesc('medical_checkups.created_at')->get()->map(fn($m) => [
            $m->id,
            $m->scheduled_date?->format('Y-m-d'),
            $m->clinic_name ?? '-',
            $m->status,
            $m->result ?? '-',
            $m->application->user->name ?? '-',
            $m->application->job->title ?? '-',
            $m->email_sent ? 'Ya' : 'Tidak',
            $m->result_notes ?? '-',
        ])->toArray();

        $headers = ['ID','Tgl MCU','Klinik','Status','Hasil','Kandidat','Posisi','Email Terkirim','Catatan'];
        return [$headers, $rows, 'laporan_mcu'];
    }

    private function exportPsikotest(array $f): array
    {
        $q = PsikotestSession::with(['application.user','application.job','package'])
            ->join('applications','psikotest_sessions.application_id','=','applications.id')
            ->whereBetween('psikotest_sessions.created_at', [$f['date_from'].' 00:00:00', $f['date_to'].' 23:59:59'])
            ->select('psikotest_sessions.*');

        if (!empty($f['job_id'])) $q->where('applications.job_position_id',$f['job_id']);

        $rows = $q->orderByDesc('psikotest_sessions.created_at')->get()->map(fn($s) => [
            $s->id,
            $s->application->user->name ?? '-',
            $s->application->job->title ?? '-',
            $s->package->name ?? '-',
            $s->status,
            $s->score ?? '-',
            $s->total_correct.'/'.$s->total_questions,
            $s->result ?? '-',
            $s->violation_count ?? 0,
            $s->started_at?->format('Y-m-d H:i'),
            $s->completed_at?->format('Y-m-d H:i'),
        ])->toArray();

        $headers = ['ID','Kandidat','Posisi','Paket','Status','Skor','Benar/Total',
                    'Hasil','Pelanggaran','Mulai','Selesai'];
        return [$headers, $rows, 'laporan_psikotest'];
    }

    private function exportHired(array $f): array
    {
        $f['status'] = 'hired';
        $rows = $this->applicationQuery($f)
            ->with([
                'user.profile','user.addresses','user.education','user.experiences','user.skills','user.documents',
                'job.department','job.company','hiring','statusLogs',
                'screenings','interviews.results','medicalCheckup','psikotestSessions.package',
            ])
            ->orderByDesc('applications.updated_at')
            ->get()
            ->map(function ($a) {
                $u   = $a->user;
                $p   = $u?->profile;
                $job = $a->job;
                $h   = $a->hiring;

                // Pendidikan tertinggi
                $eduList = $u?->education ?? collect();
                $eduRank = ['s3'=>11,'s2'=>10,'s1'=>9,'d4'=>8,'d3'=>7,'d2'=>6,'d1'=>5,'sma'=>4,'smk'=>4,'smp'=>3,'sd'=>2];
                $topEdu = $eduList->sortByDesc(fn($e) => ($eduRank[strtolower($e->education_level ?? '')] ?? 0) * 10000 + ($e->graduation_year ?? 0))->first();

                // Pengalaman total bulan
                $totalMonths = 0;
                foreach (($u?->experiences ?? []) as $e) {
                    if ($e->start_date) {
                        $start = \Carbon\Carbon::parse($e->start_date);
                        $end   = $e->end_date ? \Carbon\Carbon::parse($e->end_date) : ($e->is_current ? now() : $start);
                        $totalMonths += max(0, $start->diffInMonths($end));
                    }
                }
                $totalYears = round($totalMonths / 12, 1);

                // Alamat domisili
                $addr = $u?->addresses?->where('address_type','domicile')->first()
                     ?? $u?->addresses?->first();

                // Dokumen
                $docs = $u?->documents?->groupBy('document_type');
                $hasCV     = ($docs['cv']     ?? collect())->count() > 0 ? 'Ada' : 'Tidak';
                $hasKTP    = ($docs['ktp']    ?? collect())->count() > 0 ? 'Ada' : 'Tidak';
                $hasIjazah = ($docs['ijazah'] ?? collect())->count() > 0 ? 'Ada' : 'Tidak';

                // Skill list
                $skills = $u?->skills?->pluck('skill_name')->implode(', ') ?: '-';

                // Hasil tahapan
                $screening = $a->screenings->first();
                $iv1       = $a->interviews->where('interview_type','pre_screening')->first();
                $iv2       = $a->interviews->where('interview_type','user')->first();
                $iv3       = $a->interviews->where('interview_type','hr')->first();
                $psiko     = $a->psikotestSessions->first();
                $mcu       = $a->medicalCheckup;

                $ivResultLabel = function($iv) {
                    if (!$iv) return '-';
                    $r = $iv->results->first();
                    if (!$r) return $iv->status === 'completed' ? 'Selesai (no result)' : ucfirst($iv->status);
                    return ($r->recommendation === 'pass' ? '✓ Lulus' : '✗ Gagal') . ($r->total_score ? ' ('.$r->total_score.')' : '');
                };

                // Tanggal hired (dari statusLog terakhir ke hired)
                $hiredAt = $a->statusLogs->where('to_status','hired')->sortByDesc('created_at')->first()?->created_at;
                $offerAcceptedAt = $a->statusLogs->where('to_status','offering_accepted')->sortByDesc('created_at')->first()?->created_at;

                return [
                    // ── IDENTITAS PRIBADI ──
                    $a->id,
                    $u->name ?? '-',
                    $u->nik ?? '-',
                    $u->email ?? '-',
                    $p?->phone ?? '-',
                    ucfirst($p?->gender ?? '-'),
                    $p?->birth_place ?? '-',
                    $p?->birth_date?->format('d M Y') ?? '-',
                    $p?->birth_date ? \Carbon\Carbon::parse($p->birth_date)->age . ' th' : '-',

                    // ── DOMISILI ──
                    $addr?->address ?? '-',
                    $addr?->city ?? '-',
                    $addr?->province ?? '-',

                    // ── PENDIDIKAN ──
                    strtoupper($topEdu?->education_level ?? '-'),
                    $topEdu?->institution_name ?? '-',
                    $topEdu?->field_of_study ?? '-',
                    $topEdu?->graduation_year ?? '-',
                    $topEdu?->gpa ?? '-',

                    // ── PENGALAMAN & SKILL ──
                    $u?->experiences?->count() ?? 0,
                    $totalYears . ' th',
                    $u?->skills?->count() ?? 0,
                    $skills,

                    // ── DOKUMEN ──
                    $hasCV, $hasKTP, $hasIjazah,

                    // ── POSISI & PERUSAHAAN ──
                    $job?->title ?? '-',
                    $job?->code ?? '-',
                    $job?->department?->name ?? '-',
                    $job?->company?->name ?? '-',
                    $job?->location ?? '-',
                    $job?->employment_type ?? '-',
                    $job?->work_type ?? '-',
                    $job?->salary_min ? 'Rp '.number_format($job->salary_min,0,',','.') : '-',
                    $job?->salary_max ? 'Rp '.number_format($job->salary_max,0,',','.') : '-',

                    // ── HASIL TAHAPAN ──
                    $screening ? ($screening->result === 'passed' ? '✓ Lulus' : '✗ Gagal') . ($screening->score ? ' ('.$screening->score.')' : '') : '-',
                    $ivResultLabel($iv1),
                    $ivResultLabel($iv2),
                    $psiko ? ($psiko->result === 'pass' ? '✓ Lulus' : ($psiko->result === 'fail' ? '✗ Gagal' : 'Skip')) . ($psiko->score ? ' ('.$psiko->score.')' : '') : 'Skip',
                    $ivResultLabel($iv3),
                    $mcu ? ($mcu->result === 'fit' ? '✓ Fit' : ($mcu->result === 'fit_with_notes' ? '⚠ Fit+Catatan' : ($mcu->result === 'unfit' ? '✗ Unfit' : 'Pending'))) : '-',
                    $mcu?->clinic_name ?? '-',
                    $mcu?->scheduled_date?->format('d M Y') ?? '-',

                    // ── HIRING / KONTRAK ──
                    $h?->position ?? '-',
                    $h?->offered_salary ? 'Rp '.number_format($h->offered_salary,0,',','.') : '-',
                    $h?->salary ? 'Rp '.number_format($h->salary,0,',','.') : '-',
                    $h?->offering_date?->format('d M Y') ?? '-',
                    $h?->offering_expires?->format('d M Y') ?? '-',
                    $offerAcceptedAt?->format('d M Y H:i') ?? '-',
                    $h?->start_date?->format('d M Y') ?? '-',
                    $h?->contract_type ?? '-',
                    $h?->signed_at?->format('d M Y H:i') ?? 'Belum',
                    $h?->email_sent ? 'Sudah' : 'Belum',
                    $h?->welcome_email_sent_at?->format('d M Y H:i') ?? 'Belum',

                    // ── TIMELINE ──
                    $a->created_at->format('d M Y'),
                    $hiredAt?->format('d M Y H:i') ?? $a->updated_at->format('d M Y'),
                    $a->ranking_score ?? '-',
                ];
            })->toArray();

        $headers = [
            // Identitas Pribadi (9)
            'ID','Nama Lengkap','NIK','Email','Telepon','Jenis Kelamin','Tempat Lahir','Tanggal Lahir','Usia',
            // Domisili (3)
            'Alamat Domisili','Kota','Provinsi',
            // Pendidikan (5)
            'Jenjang Pendidikan','Institusi','Jurusan','Tahun Lulus','IPK',
            // Pengalaman & Skill (4)
            'Jumlah Pengalaman','Total Pengalaman','Jumlah Skill','Daftar Skill',
            // Dokumen (3)
            'CV','KTP','Ijazah',
            // Posisi (9)
            'Posisi','Kode Posisi','Departemen','Perusahaan','Lokasi Kerja','Tipe Kerja','Jenis Kerja','Gaji Min Posisi','Gaji Max Posisi',
            // Hasil Tahapan (8)
            'Doc Screening','Pre Interview HR','Interview User','Psikotest','Interview HR','MCU','Klinik MCU','Tgl MCU',
            // Hiring (11)
            'Posisi Final','Gaji Ditawarkan','Gaji Final','Tgl Offering','Offering Berlaku Sampai','Tgl Terima Offering','Tgl Mulai Kerja','Jenis Kontrak','Tgl TTD Kontrak','Email Offering','Welcome Email',
            // Timeline (3)
            'Tgl Lamar','Tgl Diterima','Skor Ranking',
        ];
        return [$headers, $rows, 'laporan_kandidat_diterima'];
    }

    private function exportByDepartment(array $f): array
    {
        $rows = $this->applicationQuery($f)
            ->join('job_positions', 'applications.job_position_id', '=', 'job_positions.id')
            ->leftJoin('departments', 'job_positions.department_id', '=', 'departments.id')
            ->selectRaw('
                COALESCE(departments.name, "Lainnya") as dept,
                COUNT(*) as total,
                SUM(CASE WHEN applications.status="hired" THEN 1 ELSE 0 END) as hired,
                SUM(CASE WHEN applications.status="rejected" THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN applications.status NOT IN ("hired","rejected","withdrawn") THEN 1 ELSE 0 END) as in_process
            ')
            ->groupBy('dept')
            ->orderByDesc('total')
            ->get()
            ->map(fn($r) => [
                $r->dept, $r->total, $r->hired, $r->rejected, $r->in_process,
                $r->total > 0 ? round(($r->hired/$r->total)*100,1).'%' : '0%',
            ])->toArray();

        $headers = ['Departemen','Total Lamaran','Diterima','Ditolak','Proses','Conversion'];
        return [$headers, $rows, 'laporan_per_departemen'];
    }

    private function exportByJob(array $f): array
    {
        $rows = $this->applicationQuery($f)
            ->join('job_positions','applications.job_position_id','=','job_positions.id')
            ->leftJoin('departments','job_positions.department_id','=','departments.id')
            ->selectRaw('
                job_positions.title as title,
                job_positions.position_type as ptype,
                COALESCE(departments.name,"-") as dept,
                COUNT(*) as total,
                SUM(CASE WHEN applications.status="hired" THEN 1 ELSE 0 END) as hired,
                SUM(CASE WHEN applications.status="rejected" THEN 1 ELSE 0 END) as rejected
            ')
            ->groupBy('job_positions.id','title','ptype','dept')
            ->orderByDesc('total')
            ->get()
            ->map(fn($r) => [$r->title, $r->ptype, $r->dept, $r->total, $r->hired, $r->rejected])
            ->toArray();

        $headers = ['Posisi','Tipe','Departemen','Total','Diterima','Ditolak'];
        return [$headers, $rows, 'laporan_per_posisi'];
    }

    private function exportFunnel(array $f): array
    {
        $fn = $this->buildFunnel($f);
        $applied = max(1, $fn['applied']);
        $rows = [];
        foreach ($fn as $stage => $count) {
            $rows[] = [ucfirst(str_replace('_',' ',$stage)), $count, round(($count/$applied)*100, 1).'%'];
        }
        return [['Tahap','Jumlah','Persentase dari Applied'], $rows, 'laporan_funnel'];
    }

    /**
     * Stream CSV — UTF-8 BOM + delimiter semicolon.
     *
     * Kenapa semicolon:
     *  - Excel dengan locale Indonesia/Eropa mem-parse koma sebagai desimal,
     *    sehingga CSV ber-delimiter koma akan "nempel" ke satu kolom.
     *  - Semicolon (;) langsung dipecah ke kolom-kolom terpisah tanpa perlu
     *    wizard Text-to-Columns.
     */
    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM
            // Hint Excel agar pakai ; sebagai separator (baris meta pertama).
            fwrite($out, "sep=;\n");
            fputcsv($out, $headers, ';');
            foreach ($rows as $row) {
                // Normalisasi: pastikan nilai yang mengandung line-break tetap aman.
                $clean = array_map(function ($v) {
                    if (is_null($v)) return '';
                    return str_replace(["\r\n", "\r", "\n"], ' ', (string) $v);
                }, $row);
                fputcsv($out, $clean, ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
