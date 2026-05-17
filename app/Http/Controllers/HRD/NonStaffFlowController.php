<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Mail\InterviewHRInvitation;
use App\Mail\StagePassedNotification;
use App\Models\InterviewResult;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use App\Models\SystemSetting;
use App\Models\Application;
use App\Models\Screening;
use App\Models\Interview;
use App\Models\PsikotestSession;
use App\Models\PsikotestPackage;
use App\Models\MedicalCheckup;
use App\Models\Hiring;
use App\Services\RankingService;
use Illuminate\Http\Request;

class NonStaffFlowController extends Controller
{
    protected RankingService $rankingService;
    public function __construct(RankingService $rankingService) { $this->rankingService = $rankingService; }

    // ── HELPERS ──────────────────────────────────────────────────
    private function nonStaffQuery() {
        return Application::whereHas('job', fn($q) =>
            $q->where('position_type', 'non_staff')
        );
    }

    /**
     * Hitung jumlah lamaran non-staff per kategori utk tahap tertentu.
     * Dipakai filter chip kategori — count menyesuaikan tahap (status whitelist).
     * Hormati companyId aktif tapi abaikan categoryId aktif (chip lain tetap terlihat).
     */
    private function nonStaffCategoryCounts(array $statuses, $companyId = null)
    {
        return \DB::table('applications')
            ->join('job_positions','applications.job_position_id','=','job_positions.id')
            ->where('job_positions.position_type','non_staff')
            ->whereIn('applications.status', $statuses)
            ->whereNull('job_positions.deleted_at')
            ->when($companyId, fn($q) => $q->where('job_positions.company_id', $companyId))
            ->whereNotNull('job_positions.category_id')
            ->selectRaw('job_positions.category_id, COUNT(*) as total')
            ->groupBy('job_positions.category_id')
            ->pluck('total','category_id')
            ->toArray();
    }

    /**
     * Pastikan Application termasuk lamaran non-staff.
     * Cegah endpoint non-staff dipakai untuk lamaran staff (data corruption antar pipeline).
     */
    private function assertNonStaff(Application $application): void
    {
        $application->loadMissing('job');
        if (! $application->job || $application->job->position_type !== 'non_staff') {
            abort(403, 'Lamaran ini bukan lamaran non-staff — endpoint tidak boleh dipakai.');
        }
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 1 — SCREENING DOKUMEN
    // ══════════════════════════════════════════════════════════════
    public function docScreeningIndex(Request $request)
    {
        // Subquery: total bulan pengalaman kerja per kandidat
        // (start_date sampai end_date — kalau is_current, pakai NOW())
        $expMonths = \DB::raw("(
            SELECT COALESCE(SUM(TIMESTAMPDIFF(MONTH, start_date, COALESCE(end_date, NOW()))), 0)
            FROM applicant_experience
            WHERE applicant_experience.user_id = applications.user_id
        ) AS exp_months");

        $applications = $this->nonStaffQuery()
            ->with(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company','job.category','screenings'])
            ->where('status', 'applied')
            ->when($request->job_id, fn($q) => $q->where('job_position_id', $request->job_id))
            ->when($request->company_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $request->company_id)))
            ->when($request->category_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $request->category_id)))
            ->select('applications.*')
            ->addSelect($expMonths)
            ->orderByDesc('exp_months')
            ->orderByDesc('applications.created_at')
            ->limit(500)->get();

        $companies  = \App\Models\Company::where('is_active', true)->get();
        // Hanya kategori yang dipakai job non-staff yang aktif (tidak tampil yang kosong)
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['applied'], $request->company_id);

        // Pre-build review data for JS modal (avoid arrow fn issues in Blade @json)
        $reviewData = [];
        foreach ($applications as $app) {
            $profile = $app->user->profile;
            $job     = $app->job;

            $docs = [];
            if ($app->user->documents) {
                foreach ($app->user->documents as $d) {
                    $docs[] = [
                        'id'   => $d->id,
                        'name' => $d->document_name ?? $d->document_type ?? 'Dokumen',
                        'path' => $d->file_path ?? null,
                        // URL ke route download (auth-gated, support inline preview)
                        // — JANGAN pakai /storage/{path} langsung karena dokumen disimpan
                        // di disk 'local' (storage/app/), bukan di public symlink.
                        'url'  => $d->file_path ? route('applicant.profile.document.download', $d) : null,
                    ];
                }
            }

            $education = [];
            if ($app->user->education) {
                foreach ($app->user->education->sortByDesc('graduation_year') as $e) {
                    $education[] = [
                        'level'  => strtoupper($e->education_level ?? ''),
                        'school' => $e->institution_name ?? '',
                        'major'  => $e->field_of_study ?? '',
                        'year'   => $e->graduation_year ?? '-',
                        'gpa'    => $e->gpa,
                    ];
                }
            }

            $experience = [];
            if ($app->user->experiences) {
                foreach ($app->user->experiences->sortByDesc('start_date') as $e) {
                    $experience[] = [
                        'company'  => $e->company_name ?? '',
                        'position' => $e->position_title ?? '',
                        'start'    => $e->start_date ? \Carbon\Carbon::parse($e->start_date)->format('M Y') : '-',
                        'end'      => $e->is_current ? 'Sekarang' : ($e->end_date ? \Carbon\Carbon::parse($e->end_date)->format('M Y') : '-'),
                        'desc'     => $e->description ?? '',
                    ];
                }
            }

            $reviewData[$app->id] = [
                'id'          => $app->id,
                'name'        => $app->user->name,
                'nik'         => $app->user->nik ?? '-',
                'email'       => $app->user->email ?? '-',
                'phone'       => $profile?->phone ?? '-',
                'gender'      => $profile?->gender ?? '-',
                'birth_place' => $profile?->birth_place ?? '',
                'birth_date'  => $profile?->birth_date ? \Carbon\Carbon::parse($profile->birth_date)->format('d M Y') : '-',
                'photo'       => $profile?->photo ? asset('storage/' . $profile->photo) : null,
                'applied'     => $app->created_at->format('d M Y'),
                'cover'       => $app->cover_letter ?? '',
                'job'         => $job?->title ?? '-',
                'dept'        => $job?->department?->name ?? '-',
                'location'    => $job?->location ?? '-',
                'salary_min'  => number_format($job?->salary_min ?? 0, 0, ',', '.'),
                'salary_max'  => number_format($job?->salary_max ?? 0, 0, ',', '.'),
                'docs'        => $docs,
                'education'   => $education,
                'experience'  => $experience,
                'skills'      => $app->user->skills ? $app->user->skills->pluck('skill_name') : [],
            ];
        }

        // Filter tanggal untuk history panel
        $dateFrom = $request->date_from ? \Carbon\Carbon::parse($request->date_from)->startOfDay() : now()->startOfMonth();
        $dateTo   = $request->date_to   ? \Carbon\Carbon::parse($request->date_to)->endOfDay()   : now()->endOfDay();

        // LOLOS: screening dengan result=passed di rentang tanggal
        $history = $this->nonStaffQuery()
            ->with(['user','job.department','job.company','screenings' => fn($q) => $q->latest()->limit(1)])
            ->whereHas('screenings', fn($q) =>
                $q->where('result', 'passed')
                  ->whereBetween('created_at', [$dateFrom, $dateTo])
            )
            ->where('status', '!=', 'rejected')
            ->when($request->company_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $request->company_id)))
            ->when($request->category_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $request->category_id)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS: ditolak di tahap screening dokumen (result=failed)
        $failed = $this->nonStaffQuery()
            ->with(['user','job.department','job.company','screenings' => fn($q) => $q->latest()->limit(1)])
            ->where('status', 'rejected')
            ->whereHas('screenings', fn($q) =>
                $q->where('result', 'failed')
                  ->whereBetween('created_at', [$dateFrom, $dateTo])
            )
            ->whereDoesntHave('interviews')
            ->when($request->company_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $request->company_id)))
            ->when($request->category_id, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $request->category_id)))
            ->latest()->limit(500)->get();

        $totalProcessed = $history->count() + $failed->count();
        $stats = [
            ['Pending Review', 'bi-clock-history',     '#FEF3C7', '#D97706', $applications->count()],
            ['Lulus',          'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',          'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Diproses',       'bi-collection',        '#DBEAFE', '#2563EB', $totalProcessed],
            ['Lulus %',        'bi-graph-up',          '#EDE9FE', '#7C3AED', $totalProcessed > 0 ? round($history->count()/$totalProcessed*100).'%' : '0%'],
        ];
        // Data untuk AG Grid (flat structure, JSON-friendly)
        $companyColors = [
            'BTC' => ['#1D4ED8','#DBEAFE'],
            'BTP' => ['#059669','#D1FAE5'],
            'RIM' => ['#7C3AED','#EDE9FE'],
            'BTI' => ['#EA580C','#FED7AA'],
            'BMI' => ['#0891B2','#CFFAFE'],
            'BMS' => ['#DB2777','#FCE7F3'],
        ];
        $gridData = $applications->map(function ($app) use ($companyColors) {
            $coCode = $app->job?->company?->code;
            $coCol  = $companyColors[$coCode] ?? ['#64748B','#F1F5F9'];
            return [
                'id'            => $app->id,
                'name'          => $app->user->name,
                'nik'           => $app->user->nik ?? '-',
                'photo'         => $app->user->profile?->photo ? asset('storage/'.$app->user->profile->photo) : null,
                'initial'       => mb_substr($app->user->name, 0, 1),
                'job_title'     => $app->job?->title ?? '-',
                'company_code'  => $coCode,
                'company_fg'    => $coCol[0],
                'company_bg'    => $coCol[1],
                'dept_name'     => $app->job?->department?->name ?? '-',
                'applied_date'  => $app->created_at->format('d M Y'),
                'applied_iso'   => $app->created_at->toIso8601String(),
                'doc_count'     => $app->user->documents ? $app->user->documents->count() : 0,
            ];
        })->values();

        return view('hrd.nonstaff.1-doc-screening', compact('applications', 'gridData', 'reviewData', 'companies', 'categories', 'categoryCounts', 'history', 'failed', 'dateFrom', 'dateTo', 'stats'));
    }

    public function docScreeningShow(Application $application)
    {
        $this->assertNonStaff($application);
        $application->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.requirements','screenings']);
        $scoreBreakdown = $this->rankingService->getScoreBreakdown($application);
        return view('hrd.nonstaff.1-doc-screening-show', compact('application','scoreBreakdown'));
    }

    public function docScreeningSubmit(Request $request, Application $application)
    {
        $this->assertNonStaff($application);

        $request->validate([
            'result' => 'required|in:passed,failed,on_hold',
            'notes'  => 'nullable|string',
        ]);

        Screening::create([
            'application_id' => $application->id,
            'screened_by'    => auth()->id(),
            'result'         => $request->result,
            'notes'          => $request->notes,
            'score'          => $request->score,
        ]);

        if ($request->result === 'passed') {
            $application->updateStatus('doc_screening_passed', 'Lulus screening dokumen — siap Psikotest');
            $this->rankingService->calculateJobRankings($application->job_position_id);
        } elseif ($request->result === 'failed') {
            $application->updateStatus('rejected', 'Tidak lulus screening dokumen');
        } else {
            $application->updateStatus('doc_screening', 'Dokumen ditahan — perlu review ulang');
        }

        return redirect()->route('hrd.nonstaff.doc-screening')->with('success', 'Hasil screening dokumen disimpan!');
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 2 — PRE INTERVIEW (oleh HR, setelah lolos doc screening)
    // ══════════════════════════════════════════════════════════════
    public function preInterviewIndex(Request $request)
    {
        $companyId       = $request->company_id;
        $categoryId      = $request->category_id;
        $searchReady     = $request->search_ready;
        $searchScheduled = $request->search_scheduled;

        // Pre-interview yang dianggap "aktif" — cancelled tidak ikut.
        $preActiveStatuses = ['scheduled','completed','rescheduled'];

        // Siap dijadwalkan pre interview
        $readyToSchedule = $this->nonStaffQuery()
            ->with(['user','job.company'])
            ->where('status', 'doc_screening_passed')
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','pre_screening')->whereIn('status', $preActiveStatuses)
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchReady, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchReady}%")))
            ->latest()->limit(500)->get();

        // Sudah dijadwalkan / berlangsung
        $scheduled = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','pre_screening')->with('results')])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','pre_screening')->whereIn('status', $preActiveStatuses)
            )
            ->whereIn('status', ['doc_screening_passed','pre_interview'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchScheduled, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchScheduled}%")))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['doc_screening_passed','pre_interview'], $companyId);

        // Filter tanggal history panel
        $dateFrom = $request->date_from ? \Carbon\Carbon::parse($request->date_from)->startOfDay() : now()->startOfMonth();
        $dateTo   = $request->date_to   ? \Carbon\Carbon::parse($request->date_to)->endOfDay()   : now()->endOfDay();

        // LOLOS: pre interview selesai DENGAN recommendation=pass
        // Filter pakai results.created_at — bukan scheduled_at (HRD bisa input hasil di luar jadwal)
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','pre_screening')->with('results')->latest()])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','pre_screening')
                  ->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','pass')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->where('status', '!=', 'rejected')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS: pre interview selesai DENGAN recommendation=fail
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','pre_screening')->with('results')])
            ->where('status','rejected')
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','pre_screening')->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','fail')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $readyToSchedule->count()],
            ['Terjadwal',    'bi-calendar-check',    '#DBEAFE', '#2563EB', $scheduled->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $readyToSchedule->count() + $scheduled->count()],
        ];
        return view('hrd.nonstaff.2-pre-interview', compact('readyToSchedule','scheduled','companies','categories','categoryCounts','history','failed','dateFrom','dateTo','stats'));
    }

    public function preInterviewSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at'   => 'required|date|after:now',
            'location'       => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        // Cegah duplicate — kalau sudah ada jadwal pre_screening yang belum batal, tolak
        if ($app->interviews()->where('interview_type','pre_screening')->where('status','!=','cancelled')->exists()) {
            return back()->with('error', 'Kandidat sudah punya jadwal Pre Interview. Batalkan jadwal lama dulu sebelum membuat baru.');
        }

        Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'pre_screening',
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);

        $app->updateStatus('pre_interview', 'Pre interview dijadwalkan');

        return back()->with('success', 'Pre interview berhasil dijadwalkan!');
    }

    // ── BULK: Jadwal Pre Interview untuk banyak kandidat sekaligus ──
    public function preInterviewBulkSchedule(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'scheduled_at'      => 'required|date|after:now',
            'location'          => 'nullable|string',
            'notes'             => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'doc_screening_passed')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            // Skip kalau sudah ada jadwal pre_screening
            if ($app->interviews()->where('interview_type', 'pre_screening')->exists()) continue;

            Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'pre_screening',
                'scheduled_at'   => $request->scheduled_at,
                'location'       => $request->location,
                'notes'          => $request->notes,
                'status'         => 'scheduled',
            ]);
            $app->updateStatus('pre_interview', 'Pre interview dijadwalkan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan.');
        }

        return back()->with('success', "🗓️ {$count} kandidat dijadwalkan pre interview pada " . \Carbon\Carbon::parse($request->scheduled_at)->format('d M Y, H:i'));
    }

    // ── BULK: Input Hasil Pre Interview untuk banyak interview sekaligus ──
    public function preInterviewBulkResult(Request $request)
    {
        $request->validate([
            'interview_ids'   => 'required|array|min:1|max:200',
            'interview_ids.*' => 'integer|exists:interviews,id',
            'recommendation'  => 'required|in:pass,fail',
            'total_score'     => 'nullable|integer|min:0|max:100',
            'notes'           => 'nullable|string',
        ]);

        $interviews = Interview::with('application.job')
            ->whereIn('id', $request->interview_ids)
            ->where('interview_type', 'pre_screening')
            ->get();

        $count = 0;
        foreach ($interviews as $itv) {
            if (! $itv->application || ! $itv->application->job || $itv->application->job->position_type !== 'non_staff') continue;
            if ($itv->results()->exists()) continue; // skip kalau sudah ada hasil

            $itv->results()->create([
                'interviewer_id' => auth()->id(),
                'recommendation' => $request->recommendation,
                'total_score'    => $request->total_score ?? 0,
                'notes'          => $request->notes,
            ]);
            $itv->update(['status' => 'completed']);

            if ($request->recommendation === 'pass') {
                $itv->application->updateStatus('pre_interview_passed', 'Lulus pre interview (kumpulan)');
            } else {
                $itv->application->updateStatus('rejected', 'Tidak lulus pre interview (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan (cek apakah sudah pernah diinput).');
        }

        $resultLabel = $request->recommendation === 'pass' ? '✅ LULUS' : '❌ TIDAK LULUS';
        return back()->with('success', "📝 Hasil kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    public function preInterviewResult(Request $request, Interview $interview)
    {
        $this->assertNonStaff($interview->application);

        $request->validate([
            'recommendation' => 'required|in:pass,fail',
            'total_score'    => 'nullable|integer|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        if ($interview->results()->exists()) {
            return back()->with('error', 'Hasil pre interview sudah pernah diinput sebelumnya.');
        }

        $interview->results()->create([
            'interviewer_id' => auth()->id(),
            'recommendation' => $request->recommendation,
            'total_score'    => $request->total_score ?? 0,
            'notes'          => $request->notes,
        ]);
        $interview->update(['status' => 'completed']);

        if ($request->recommendation === 'pass') {
            $interview->application->updateStatus('pre_interview_passed', 'Lulus pre interview — siap Psikotest/Interview HR');
        } else {
            $interview->application->updateStatus('rejected', 'Tidak lulus pre interview');
        }

        return back()->with('success', 'Hasil pre interview disimpan!');
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 3 — INTERVIEW USER (setelah Pre Interview HR)
    // ══════════════════════════════════════════════════════════════
    public function interviewUserIndex(Request $request)
    {
        $companyId       = $request->company_id;
        $categoryId      = $request->category_id;
        $searchReady     = $request->search_ready;
        $searchScheduled = $request->search_scheduled;

        // Interview USER yang dianggap "aktif" — cancelled tidak ikut.
        $userActiveStatuses = ['scheduled','completed','rescheduled'];

        // Siap dijadwalkan Interview User (lulus Psikotes — flow baru: Psikotes mendahului Interview User)
        $readyToSchedule = $this->nonStaffQuery()
            ->with(['user','job.company'])
            ->whereIn('status', ['psikotest_passed','pre_interview_passed']) // pre_interview_passed legacy
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','user')->whereIn('status', $userActiveStatuses)
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchReady, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchReady}%")))
            ->latest()->limit(500)->get();

        // Sudah dijadwalkan / berlangsung
        $scheduled = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','user')])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','user')->whereIn('status', $userActiveStatuses)
            )
            ->whereIn('status', ['psikotest_passed','pre_interview_passed','interview_user'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchScheduled, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchScheduled}%")))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['psikotest_passed','pre_interview_passed','interview_user'], $companyId);

        // Filter tanggal history panel
        $dateFrom = $request->date_from ? \Carbon\Carbon::parse($request->date_from)->startOfDay() : now()->startOfMonth();
        $dateTo   = $request->date_to   ? \Carbon\Carbon::parse($request->date_to)->endOfDay()   : now()->endOfDay();

        // LOLOS: interview user selesai DENGAN recommendation=pass
        // Filter pakai results.created_at (waktu input hasil) — bukan scheduled_at
        // karena HRD bisa input hasil sebelum waktu interview yg terjadwal
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','user')->with('results')->latest()])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','user')
                  ->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','pass')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->where('status', '!=', 'rejected')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS: interview user selesai DENGAN recommendation=fail
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','user')->with('results')])
            ->where('status','rejected')
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','user')->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','fail')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $readyToSchedule->count()],
            ['Terjadwal',    'bi-calendar-check',    '#DBEAFE', '#2563EB', $scheduled->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $readyToSchedule->count() + $scheduled->count()],
        ];
        return view('hrd.nonstaff.3-interview-user', compact('readyToSchedule','scheduled','companies','categories','categoryCounts','history','failed','dateFrom','dateTo','stats'));
    }

    public function interviewUserSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at'   => 'required|date|after:now',
            'location'       => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        if ($app->interviews()->where('interview_type','user')->where('status','!=','cancelled')->exists()) {
            return back()->with('error', 'Kandidat sudah punya jadwal Interview User. Batalkan jadwal lama dulu sebelum membuat baru.');
        }

        Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'user',
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);

        $app->updateStatus('interview_user', 'Interview User dijadwalkan');

        return back()->with('success', 'Interview User berhasil dijadwalkan!');
    }

    // ── BULK: Jadwal Interview User untuk banyak kandidat sekaligus ──
    public function interviewUserBulkSchedule(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'scheduled_at'      => 'required|date|after:now',
            'location'          => 'nullable|string',
            'notes'             => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->whereIn('status', ['psikotest_passed','pre_interview_passed']) // psikotest_passed = flow baru, pre_interview_passed = legacy
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            if ($app->interviews()->where('interview_type', 'user')->exists()) continue;

            Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'user',
                'scheduled_at'   => $request->scheduled_at,
                'location'       => $request->location,
                'notes'          => $request->notes,
                'status'         => 'scheduled',
            ]);
            $app->updateStatus('interview_user', 'Interview User dijadwalkan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan.');
        }

        return back()->with('success', "🗓️ {$count} kandidat dijadwalkan Interview User pada " . \Carbon\Carbon::parse($request->scheduled_at)->format('d M Y, H:i'));
    }

    // ── BULK: Input Hasil Interview User untuk banyak interview sekaligus ──
    public function interviewUserBulkResult(Request $request)
    {
        $request->validate([
            'interview_ids'   => 'required|array|min:1|max:200',
            'interview_ids.*' => 'integer|exists:interviews,id',
            'recommendation'  => 'required|in:pass,fail',
            'total_score'     => 'nullable|integer|min:0|max:100',
            'notes'           => 'nullable|string',
        ]);

        $interviews = Interview::with('application.job')
            ->whereIn('id', $request->interview_ids)
            ->where('interview_type', 'user')
            ->get();

        $count = 0;
        foreach ($interviews as $itv) {
            if (! $itv->application || ! $itv->application->job || $itv->application->job->position_type !== 'non_staff') continue;
            if ($itv->results()->exists()) continue;

            $itv->results()->create([
                'interviewer_id' => auth()->id(),
                'recommendation' => $request->recommendation,
                'total_score'    => $request->total_score ?? 0,
                'notes'          => $request->notes,
            ]);
            $itv->update(['status' => 'completed']);

            if ($request->recommendation === 'pass') {
                $itv->application->updateStatus('interview_user_passed', 'Lulus Interview User (kumpulan)');
            } else {
                $itv->application->updateStatus('rejected', 'Tidak lulus Interview User (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }

        $resultLabel = $request->recommendation === 'pass' ? '✅ LULUS' : '❌ TIDAK LULUS';
        return back()->with('success', "📝 Hasil kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    public function interviewUserResult(Request $request, Interview $interview)
    {
        $this->assertNonStaff($interview->application);

        $request->validate([
            'recommendation' => 'required|in:pass,fail',
            'total_score'    => 'nullable|integer|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        if ($interview->results()->exists()) {
            return back()->with('error', 'Hasil Interview User sudah pernah diinput sebelumnya.');
        }

        $interview->results()->create([
            'interviewer_id' => auth()->id(),
            'recommendation' => $request->recommendation,
            'total_score'    => $request->total_score ?? 0,
            'notes'          => $request->notes,
        ]);
        $interview->update(['status' => 'completed']);

        if ($request->recommendation === 'pass') {
            $interview->application->updateStatus('interview_user_passed', 'Lulus Interview User — siap Psikotest / Interview HR');
        } else {
            $interview->application->updateStatus('rejected', 'Tidak lulus Interview User');
        }

        return back()->with('success', 'Hasil Interview User disimpan!');
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 4 — PSIKOTEST (OPSIONAL, setelah Interview User)
    // ══════════════════════════════════════════════════════════════
    public function psikotestIndex(Request $request)
    {
        $packages        = PsikotestPackage::where('is_active', true)->get();
        $companyId       = $request->company_id;
        $categoryId      = $request->category_id;
        $searchReady     = $request->search_ready;
        $searchSessions  = $request->search_sessions;

        // Kandidat siap psikotest (flow baru: lulus Screening Data → langsung psikotes sebelum Interview User)
        $ready = $this->nonStaffQuery()
            ->with(['user','job.company'])
            ->whereIn('status', ['doc_screening_passed','interview_user_passed']) // interview_user_passed legacy data
            ->whereDoesntHave('psikotestSessions', fn($q) => $q->whereIn('status',['pending','in_progress','completed']))
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchReady, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchReady}%")))
            ->latest()->limit(500)->get();

        // Kandidat yang sedang dalam pipeline psikotest:
        // - pending: belum mulai
        // - in_progress: sedang kerjakan
        // - completed: sudah selesai TAPI hasil belum di-release HRD
        //   (yang sudah release pindah ke section "Lulus" via statusLogs psikotest_passed)
        $sessions = $this->nonStaffQuery()
            ->with(['user','job.company','psikotestSessions.package'])
            ->whereHas('psikotestSessions', fn($q) =>
                $q->whereIn('status', ['pending','in_progress','completed'])
                  ->whereNull('result_released_at')
            )
            ->whereIn('status', ['doc_screening_passed','interview_user_passed','psikotest'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchSessions, fn($q) => $q->whereHas('user', fn($u) => $u->where('name','like',"%{$searchSessions}%")))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['doc_screening_passed','interview_user_passed','psikotest'], $companyId);

        // Filter tanggal history panel
        $dateFrom = $request->date_from ? \Carbon\Carbon::parse($request->date_from)->startOfDay() : now()->startOfMonth();
        $dateTo   = $request->date_to   ? \Carbon\Carbon::parse($request->date_to)->endOfDay()   : now()->endOfDay();

        // LOLOS: kandidat yang transisi statusnya ke 'psikotest_passed' dalam range
        // Catches BOTH: yang complete psikotest dengan pass, DAN yang dilewati (skip)
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','psikotestSessions.package','statusLogs'])
            ->whereHas('statusLogs', fn($q) =>
                $q->where('to_status', 'psikotest_passed')
                  ->whereBetween('created_at', [$dateFrom, $dateTo])
            )
            ->where('status', '!=', 'rejected')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS: kandidat yang reject DI tahap psikotest
        // (from_status='psikotest' agar tidak ikut yg reject di tahap lain)
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','psikotestSessions.package','statusLogs'])
            ->where('status', 'rejected')
            ->whereHas('statusLogs', fn($q) =>
                $q->where('to_status', 'rejected')
                  ->where('from_status', 'psikotest')
                  ->whereBetween('created_at', [$dateFrom, $dateTo])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $ready->count()],
            ['Berjalan',     'bi-hourglass-split',   '#DBEAFE', '#2563EB', $sessions->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $ready->count() + $sessions->count()],
        ];
        return view('hrd.nonstaff.4-psikotest', compact('ready','sessions','packages','companies','categories','categoryCounts','history','failed','dateFrom','dateTo','stats'));
    }

    public function psikotestAssign(Request $request)
    {
        $request->validate([
            'application_id'  => 'required|exists:applications,id',
            'package_id'      => 'required|exists:psikotest_packages,id',
            'expires_at'      => 'required|date|after:now',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        // Cegah duplicate — kalau sudah ada session aktif, tolak
        if ($app->psikotestSessions()->whereIn('status',['pending','in_progress'])->exists()) {
            return back()->with('error', 'Kandidat sudah punya sesi psikotest aktif.');
        }

        PsikotestSession::create([
            'application_id' => $app->id,
            'package_id'     => $request->package_id,
            'expires_at'     => $request->expires_at,
            'status'         => 'pending',
            'assigned_by'    => auth()->id(),
        ]);

        $app->updateStatus('psikotest', 'Psikotest diberikan — menunggu pengerjaan');

        return back()->with('success', 'Psikotest berhasil di-assign!');
    }

    // ── BULK: Assign Psikotest ke banyak kandidat sekaligus ──
    public function psikotestBulkAssign(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'package_id'        => 'required|exists:psikotest_packages,id',
            'expires_at'        => 'required|date|after:now',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->whereIn('status', ['doc_screening_passed','interview_user_passed']) // flow baru: psikotes setelah screening
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            // Skip kalau sudah punya sesi aktif
            if ($app->psikotestSessions()->whereIn('status',['pending','in_progress'])->exists()) continue;

            PsikotestSession::create([
                'application_id' => $app->id,
                'package_id'     => $request->package_id,
                'expires_at'     => $request->expires_at,
                'status'         => 'pending',
                'assigned_by'    => auth()->id(),
            ]);
            $app->updateStatus('psikotest', 'Psikotest diberikan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil di-assign psikotest.');
        }

        $pkg = PsikotestPackage::find($request->package_id);
        return back()->with('success', "📋 {$count} kandidat di-assign psikotest paket '{$pkg->title}' (deadline: " . \Carbon\Carbon::parse($request->expires_at)->format('d M Y H:i') . ")");
    }

    public function psikotestSkip(Request $request)
    {
        $request->validate(['application_id' => 'required|exists:applications,id']);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        $app->updateStatus('psikotest_passed', 'Psikotes dilewati (opsional) — langsung Interview User');

        return back()->with('success', 'Kandidat dilanjutkan ke Interview HR tanpa psikotest.');
    }

    /**
     * Release hasil psikotest non-staff ke kandidat — update status app + kirim email.
     */
    /**
     * Override result jadi 'pass' untuk kandidat yang fail, lalu langsung release.
     * Use case: HRD ingin meloloskan kandidat meskipun skor di bawah passing
     * (misal karena pertimbangan lain — pengalaman, soft skill, dll).
     */
    public function psikotestOverridePass(Request $request, \App\Models\PsikotestSession $session)
    {
        $this->assertNonStaff($session->application);
        if ($session->status !== 'completed') {
            return back()->with('error','Sesi belum selesai dikerjakan kandidat.');
        }
        if ($session->result_released_at) {
            return back()->with('error','Hasil sudah di-release sebelumnya.');
        }

        $score = $session->score ?? 0;
        $session->update([
            'result'             => 'pass',
            'result_released_at' => now(),
            'released_by'        => auth()->id(),
            'notes'              => trim(($session->notes ? $session->notes."\n" : '') . '[Override] HRD meloloskan kandidat meski skor '.$score.'% di bawah passing '.($session->package?->passing_score ?? 60).'%'),
        ]);
        $session->application->updateStatus('psikotest_passed', "Lulus Psikotest (OVERRIDE) — skor {$score}%");

        $r = $this->sendPsikotestResultEmail($session);
        $msg = "✅ Kandidat di-loloskan (Override). Skor {$score}%.";
        if ($r['ok']) $msg .= " 📧 Email terkirim ke {$r['msg']}.";
        else          $msg .= " ⚠️ Email gagal: {$r['msg']}.";
        return back()->with('success', $msg);
    }

    public function psikotestReleaseResult(Request $request, \App\Models\PsikotestSession $session)
    {
        $this->assertNonStaff($session->application);
        if ($session->status !== 'completed') {
            return back()->with('error','Sesi belum selesai dikerjakan kandidat.');
        }
        if ($session->result_released_at) {
            return back()->with('error','Hasil sudah di-release sebelumnya.');
        }

        $score        = $session->score ?? 0;
        $passingScore = $session->package?->passing_score ?? 60;
        $resultLabel  = $session->result === 'pass' ? 'LULUS' : 'TIDAK LULUS';

        if ($session->result === 'pass') {
            $session->application->updateStatus('psikotest_passed', "Lulus Psikotest — skor {$score}%");
        } else {
            $session->application->updateStatus('rejected', "Tidak lulus Psikotest — skor {$score}% (min. {$passingScore}%)");
        }

        $session->update(['result_released_at' => now(), 'released_by' => auth()->id()]);

        $r = $this->sendPsikotestResultEmail($session);
        $msg = "✅ Hasil di-release ({$resultLabel}, skor {$score}%).";
        if ($r['ok']) $msg .= " 📧 Email terkirim ke {$r['msg']}.";
        else          $msg .= " ⚠️ Email gagal: {$r['msg']}.";

        return back()->with('success', $msg);
    }

    public function psikotestBulkReleaseResult(Request $request)
    {
        $request->validate([
            'session_ids'   => 'required|array|min:1|max:200',
            'session_ids.*' => 'integer|exists:psikotest_sessions,id',
        ]);

        $sessions = \App\Models\PsikotestSession::with('application.job','package')
            ->whereIn('id', $request->session_ids)
            ->where('status','completed')
            ->whereNull('result_released_at')
            ->get();

        $count = 0; $emailSent = 0; $emailFails = [];
        foreach ($sessions as $session) {
            if (! $session->application?->job || $session->application->job->position_type !== 'non_staff') continue;
            $score = $session->score ?? 0;
            if ($session->result === 'pass') {
                $session->application->updateStatus('psikotest_passed', "Lulus Psikotest — skor {$score}% (bulk release)");
            } else {
                $session->application->updateStatus('rejected', "Tidak lulus Psikotest — skor {$score}% (bulk release)");
            }
            $session->update(['result_released_at' => now(), 'released_by' => auth()->id()]);
            $count++;

            $r = $this->sendPsikotestResultEmail($session);
            if ($r['ok']) $emailSent++;
            else          $emailFails[] = $session->application->user->name;
        }

        if ($count === 0) {
            return back()->with('error','Tidak ada sesi yang bisa di-release.');
        }
        $msg = "✅ {$count} hasil di-release. 📧 {$emailSent} email terkirim.";
        if ($emailFails) $msg .= ' Gagal: ' . implode(', ', array_slice($emailFails, 0, 3));
        return back()->with('success', $msg);
    }

    private function sendPsikotestResultEmail(\App\Models\PsikotestSession $session): array
    {
        $this->applyMailConfigOnce();
        $app = $session->application;
        $email = $app->user->email;
        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'msg' => 'Email tidak valid'];
        }

        $score = $session->score ?? 0;
        $isPass = $session->result === 'pass';
        $template = \App\Models\WaNotificationTemplate::where('event','ns_psikotest_result')->first();
        $body = $template?->body ?: "Halo {nama},\n\nHasil *{stagename}*:\n\nSkor: *{skor}%*\nStatus: *{hasil}*\n\n{nextstep}";
        $nextStep = $isPass ? 'Anda akan dijadwalkan untuk tahap berikutnya.' : 'Terima kasih atas partisipasi Anda.';

        $vars = [
            '{nama}'       => $app->user->name ?? '-',
            '{posisi}'     => $app->job->title ?? '-',
            '{perusahaan}' => $app->job->company->name ?? '-',
            '{stagename}'  => 'Psikotest',
            '{skor}'       => $score,
            '{hasil}'      => $isPass ? 'LULUS ✓' : 'TIDAK LULUS ✗',
            '{nextstep}'   => $nextStep,
        ];
        $resolved = strtr($body, $vars);
        $subject  = "📊 Hasil Psikotest — {$app->job->company->name}";

        try {
            \Mail::to($email)->send(new \App\Mail\StagePassedNotification(
                application: $app->load(['user','job.company','job.department']),
                stageLabel:  'Hasil Psikotest',
                nextStage:   $isPass ? 'Tahap berikutnya' : 'Proses selesai',
                bodyMessage: $resolved,
                subjectLine: $subject,
            ));
            $session->update([
                'result_email_sent_at' => now(),
                'result_email_sent_to' => $email,
            ]);
            return ['ok' => true, 'msg' => $email];
        } catch (\Throwable $e) {
            \Log::error('sendPsikotestResultEmail gagal', ['session' => $session->id, 'msg' => $e->getMessage()]);
            return ['ok' => false, 'msg' => $this->friendlyMailError($e->getMessage())];
        }
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 5 — INTERVIEW HR (setelah Psikotest)
    // ══════════════════════════════════════════════════════════════
    public function interviewIndex(Request $request)
    {
        $companyId    = $request->company_id;
        $categoryId   = $request->category_id;
        $searchReady  = $request->search_ready;
        $searchActive = $request->search_active;

        // Filter interview HR yang dianggap "aktif" (yang membuat kandidat
        // tidak perlu di-jadwalkan ulang). Cancelled TIDAK masuk hitungan —
        // kandidat dengan HR interview cancelled harus tetap muncul di "Siap"
        // supaya bisa di-jadwalkan ulang.
        $hrActiveStatuses = ['scheduled','completed','rescheduled'];

        // Siap Interview HR — paginate 5
        // Flow baru: setelah Interview User → Interview HR (sebelumnya setelah Psikotes)
        $readyForHR = $this->nonStaffQuery()
            ->with(['user','job.company','job.department'])
            ->whereIn('status', ['interview_user_passed','psikotest_passed']) // psikotest_passed = legacy
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','hr')->whereIn('status', $hrActiveStatuses)
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchReady, fn($q) => $q->where(function($q2) use ($searchReady) {
                $q2->whereHas('user', fn($u) => $u->where('name','like',"%{$searchReady}%"))
                   ->orWhereHas('job',  fn($j) => $j->where('title','like',"%{$searchReady}%"));
            }))
            ->latest()->limit(500)->get();

        // Aktif di tahap interview HR — punya interview HR yang aktif
        $active = $this->nonStaffQuery()
            ->with(['user','job.company','job.department','interviews.results'])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','hr')->whereIn('status', $hrActiveStatuses)
            )
            ->whereIn('status', ['interview_user_passed','psikotest_passed','interview_hr'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchActive, fn($q) => $q->where(function($q2) use ($searchActive) {
                $q2->whereHas('user', fn($u) => $u->where('name','like',"%{$searchActive}%"))
                   ->orWhereHas('job',  fn($j) => $j->where('title','like',"%{$searchActive}%"));
            }))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['interview_user_passed','psikotest_passed','interview_hr'], $companyId);

        // Filter bulan berjalan (default) — bukan hari ini
        $dateFrom = $request->date_from
            ? \Carbon\Carbon::parse($request->date_from)->startOfDay()
            : now()->startOfMonth();
        $dateTo = $request->date_to
            ? \Carbon\Carbon::parse($request->date_to)->endOfDay()
            : now()->endOfDay();

        // LOLOS: interview HR selesai DENGAN recommendation=pass
        // Filter pakai results.created_at — bukan scheduled_at
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','hr')->with('results')->latest()])
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','hr')
                  ->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','pass')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->where('status', '!=', 'rejected')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS: interview HR selesai DENGAN recommendation=fail
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','interviews' => fn($q) => $q->where('interview_type','hr')->with('results')])
            ->where('status','rejected')
            ->whereHas('interviews', fn($q) =>
                $q->where('interview_type','hr')->where('status','completed')
                  ->whereHas('results', fn($r) =>
                      $r->where('recommendation','fail')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                  )
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $readyForHR->count()],
            ['Terjadwal',    'bi-calendar-check',    '#DBEAFE', '#2563EB', $active->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $readyForHR->count() + $active->count()],
        ];
        return view('hrd.nonstaff.5-interview-hr', compact('readyForHR','active','companies','categories','categoryCounts','history','failed','dateFrom','dateTo','stats'));
    }

    public function interviewScheduleHR(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at'   => 'required|date|after:now',
            'location'       => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        if ($app->interviews()->where('interview_type','hr')->where('status','!=','cancelled')->exists()) {
            return back()->with('error', 'Kandidat sudah punya jadwal Interview HR. Batalkan jadwal lama dulu sebelum membuat baru.');
        }

        Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'hr',
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);

        $app->updateStatus('interview_hr', 'Interview HR dijadwalkan');

        return back()->with('success', 'Interview HR berhasil dijadwalkan!');
    }

    // ── BULK: Jadwal Interview HR untuk banyak kandidat sekaligus ──
    public function interviewHrBulkSchedule(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'scheduled_at'      => 'required|date|after:now',
            'location'          => 'nullable|string',
            'notes'             => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->whereIn('status', ['interview_user_passed','psikotest_passed']) // flow baru: setelah Interview User
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            if ($app->interviews()->where('interview_type', 'hr')->where('status','!=','cancelled')->exists()) continue;

            Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'hr',
                'scheduled_at'   => $request->scheduled_at,
                'location'       => $request->location,
                'notes'          => $request->notes,
                'status'         => 'scheduled',
            ]);
            $app->updateStatus('interview_hr', 'Interview HR dijadwalkan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan.');
        }

        return back()->with('success', "🗓️ {$count} kandidat dijadwalkan Interview HR pada " . \Carbon\Carbon::parse($request->scheduled_at)->format('d M Y, H:i'));
    }

    // ── BULK: Input Hasil Interview HR untuk banyak interview sekaligus ──
    public function interviewHrBulkResult(Request $request)
    {
        $request->validate([
            'interview_ids'   => 'required|array|min:1|max:200',
            'interview_ids.*' => 'integer|exists:interviews,id',
            'recommendation'  => 'required|in:pass,fail',
            'total_score'     => 'nullable|integer|min:0|max:100',
            'notes'           => 'nullable|string',
        ]);

        $interviews = Interview::with('application.job')
            ->whereIn('id', $request->interview_ids)
            ->where('interview_type', 'hr')
            ->get();

        $count = 0;
        foreach ($interviews as $itv) {
            if (! $itv->application || ! $itv->application->job || $itv->application->job->position_type !== 'non_staff') continue;
            if ($itv->results()->exists()) continue;

            $itv->results()->create([
                'interviewer_id' => auth()->id(),
                'recommendation' => $request->recommendation,
                'total_score'    => $request->total_score ?? 0,
                'notes'          => $request->notes,
            ]);
            $itv->update(['status' => 'completed']);

            if ($request->recommendation === 'pass') {
                $itv->application->updateStatus('interview_passed', 'Lulus Interview HR (kumpulan) — siap MCU');
                $this->rankingService->calculateJobRankings($itv->application->job_position_id);
            } else {
                $itv->application->updateStatus('rejected', 'Tidak lulus Interview HR (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }

        $resultLabel = $request->recommendation === 'pass' ? '✅ LULUS → MCU' : '❌ TIDAK LULUS';
        return back()->with('success', "📝 Hasil kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    public function interviewResult(Request $request, Interview $interview)
    {
        $this->assertNonStaff($interview->application);

        $request->validate([
            'recommendation' => 'required|in:pass,fail',
            'total_score'    => 'nullable|integer|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        if ($interview->results()->exists()) {
            return back()->with('error', 'Hasil Interview HR sudah pernah diinput sebelumnya.');
        }

        $interview->results()->create([
            'interviewer_id' => auth()->id(),
            'recommendation' => $request->recommendation,
            'total_score'    => $request->total_score ?? 0,
            'notes'          => $request->notes,
        ]);
        $interview->update(['status' => 'completed']);

        $app = $interview->application;

        if ($request->recommendation === 'pass') {
            $app->updateStatus('interview_passed', 'Lulus Interview HR — siap Medical Check Up');
            $this->rankingService->calculateJobRankings($app->job_position_id);
        } else {
            $app->updateStatus('rejected', 'Tidak lulus Interview HR');
        }

        return back()->with('success', 'Hasil Interview HR disimpan!');
    }

    private function applyEmailConfig(): void
    {
        // Sama persis dengan AuthController yang sudah terbukti bekerja
        $map = [
            'mail_mailer'       => 'mail.default',
            'mail_host'         => 'mail.mailers.smtp.host',
            'mail_port'         => 'mail.mailers.smtp.port',
            'mail_username'     => 'mail.mailers.smtp.username',
            'mail_password'     => 'mail.mailers.smtp.password',
            'mail_encryption'   => 'mail.mailers.smtp.encryption',
            'mail_from_address' => 'mail.from.address',
            'mail_from_name'    => 'mail.from.name',
        ];
        foreach ($map as $key => $configKey) {
            $val = SystemSetting::where('key', $key)->value('value');
            if ($val) Config::set($configKey, $val);
        }
    }



    // ══════════════════════════════════════════════════════════════
    // TAHAP 5 — MEDICAL CHECK UP
    // ══════════════════════════════════════════════════════════════
    public function interviewHRPreviewInvite(\App\Models\Interview $interview)
    {
        $this->assertNonStaff($interview->application);
        $interview->load(['application.user','application.job.company','application.job.department']);
        $defaultNotes = $interview->notes ?? '';

        $companyModel = $interview->application->job?->company;
        $company = $companyModel ? $companyModel->forLetter() : [
            'name' => \App\Models\SystemSetting::get('company_name', config('app.name')),
            'logo' => null,
        ];
        $logoUrl = isset($company['logo']) && $company['logo']
            ? (str_starts_with($company['logo'], 'http') ? $company['logo'] : asset('storage/' . $company['logo']))
            : null;

        return view('hrd.nonstaff.interview-hr-invite-preview', compact('interview','defaultNotes','company','logoUrl'));
    }

    public function interviewHRSendInvite(\Illuminate\Http\Request $request, \App\Models\Interview $interview)
    {
        $this->assertNonStaff($interview->application);

        $request->validate([
            'custom_notes'    => 'nullable|string|max:1000',
            'recipient_name'  => 'nullable|string|max:255',
            'recipient_email' => 'nullable|email|max:255',
        ]);

        $user  = $interview->application->user;
        $email = $request->filled('recipient_email') ? $request->recipient_email : $user->email;
        $recipientName = $request->filled('recipient_name') ? $request->recipient_name : $user->name;

        if (!$email) {
            return back()->with('error', 'Kandidat tidak memiliki alamat email.');
        }

        try {
            $customNotes = $request->custom_notes;
            $companyModel2 = $interview->application->job?->company;
            $companyData = $companyModel2 ? $companyModel2->forLetter() : [];
            $logoUrl = isset($companyData['logo']) && $companyData['logo']
                ? (str_starts_with($companyData['logo'], 'http') ? $companyData['logo'] : asset('storage/' . $companyData['logo']))
                : null;

            Mail::to($email, $recipientName)
                ->send(new InterviewHRInvitation($interview, $customNotes, $logoUrl, $recipientName));

            $interview->update(['invitation_sent_at' => now()]);

            return redirect()->route('hrd.nonstaff.interview')
                ->with('success', "✅ Undangan interview berhasil dikirim ke {$email}!");

        } catch (\Symfony\Component\Mailer\Exception\TransportException $e) {
            \Illuminate\Support\Facades\Log::error('SMTP Transport Error', ['msg' => $e->getMessage()]);
            return back()->with('error', '❌ Koneksi SMTP gagal: ' . $e->getMessage());
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail Send Error', ['msg' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->with('error', '❌ Gagal mengirim email: ' . $e->getMessage());
        }
    }

    private function activeClinics()
    {
        return \App\Models\Clinic::active()->orderBy('name')->get(['id','code','name','address','city','phone']);
    }

    public function medicalIndex(Request $request)
    {
        $companyId     = $request->company_id;
        $categoryId    = $request->category_id;
        $searchReady   = $request->search_ready;
        $searchScheduled = $request->search_scheduled;

        // Siap dijadwalkan MCU — paginate 5
        $readyToSchedule = $this->nonStaffQuery()
            ->with(['user','job.company','job.department'])
            ->where('status', 'interview_passed')
            ->whereDoesntHave('medicalCheckup')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchReady, fn($q) => $q->where(function($q2) use ($searchReady) {
                $q2->whereHas('user', fn($u) => $u->where('name','like',"%{$searchReady}%"))
                   ->orWhereHas('job',  fn($j) => $j->where('title','like',"%{$searchReady}%"));
            }))
            ->latest()->limit(500)->get();

        // Yang sudah ada jadwal MCU — paginate 5
        $scheduled = $this->nonStaffQuery()
            ->with(['user','job.company','job.department','medicalCheckup'])
            ->whereHas('medicalCheckup')
            ->whereIn('status', ['interview_passed','medical'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->when($searchScheduled, fn($q) => $q->where(function($q2) use ($searchScheduled) {
                $q2->whereHas('user', fn($u) => $u->where('name','like',"%{$searchScheduled}%"))
                   ->orWhereHas('job',  fn($j) => $j->where('title','like',"%{$searchScheduled}%"));
            }))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['interview_passed','medical'], $companyId);

        // Filter tanggal history panel
        $dateFrom = $request->date_from ? \Carbon\Carbon::parse($request->date_from)->startOfDay() : now()->startOfMonth();
        $dateTo   = $request->date_to   ? \Carbon\Carbon::parse($request->date_to)->endOfDay()   : now()->endOfDay();

        // LOLOS — MCU completed dengan hasil fit / fit_with_notes
        // Filter pakai updated_at (saat hasil disimpan), lebih akurat daripada scheduled_date
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','medicalCheckup'])
            ->whereHas('medicalCheckup', fn($q) =>
                $q->where('status','completed')
                  ->whereIn('result', ['fit','fit_with_notes'])
                  ->whereBetween('updated_at', [$dateFrom, $dateTo])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // TIDAK LOLOS — MCU unfit (kandidat otomatis di-reject oleh medicalResult())
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','medicalCheckup'])
            ->whereHas('medicalCheckup', fn($q) =>
                $q->where('status','completed')
                  ->where('result','unfit')
                  ->whereBetween('updated_at', [$dateFrom, $dateTo])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $clinics = $this->activeClinics();
        $stats = [
            ['Siap Jadwal',  'bi-calendar-plus',     '#FEF3C7', '#D97706', $readyToSchedule->count()],
            ['Terjadwal',    'bi-calendar-check',    '#DBEAFE', '#2563EB', $scheduled->count()],
            ['Hasil Fit',    'bi-heart-pulse',       '#ECFDF5', '#065F46', $history->count()],
            ['Hasil Unfit',  'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $readyToSchedule->count() + $scheduled->count()],
        ];
        return view('hrd.nonstaff.6-medical', compact('readyToSchedule','scheduled','companies','categories','categoryCounts','clinics','history','failed','dateFrom','dateTo','stats'));
    }

    public function medicalSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_date' => 'required|date|after:today',
            'clinic_id'      => 'nullable|exists:clinics,id',
            'clinic_name'    => 'required_without:clinic_id|nullable|string',
            'clinic_address' => 'nullable|string',
            'clinic_phone'   => 'nullable|string',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        if ($app->medicalCheckup) {
            return back()->with('error', 'Kandidat sudah punya jadwal MCU. Batalkan dulu sebelum membuat baru.');
        }

        $clinic = $request->clinic_id ? \App\Models\Clinic::find($request->clinic_id) : null;

        MedicalCheckup::create([
            'application_id' => $app->id,
            'scheduled_by'   => auth()->id(),
            'clinic_id'      => $clinic?->id,
            'scheduled_date' => $request->scheduled_date,
            'clinic_name'    => $clinic ? $clinic->name : $request->clinic_name,
            'clinic_address' => $clinic ? $clinic->address : $request->clinic_address,
            'clinic_phone'   => $clinic ? $clinic->phone : $request->clinic_phone,
            'status'         => 'scheduled',
        ]);

        $app->updateStatus('medical', 'MCU dijadwalkan — surat perintah diterbitkan');

        return back()->with('success', 'MCU berhasil dijadwalkan!');
    }

    public function medicalResult(Request $request, MedicalCheckup $mcu)
    {
        $this->assertNonStaff($mcu->application);

        $request->validate([
            'result'       => 'required|in:fit,unfit,fit_with_notes',
            'result_notes' => 'nullable|string',
        ]);

        if ($mcu->status === 'completed' && $mcu->result && $mcu->result !== 'pending') {
            return back()->with('error', 'Hasil MCU sudah pernah diinput sebelumnya.');
        }

        $mcu->update([
            'result'       => $request->result,
            'result_notes' => $request->result_notes,
            'status'       => 'completed',
        ]);

        if ($request->result !== 'unfit') {
            $mcu->application->updateStatus('medical_passed', 'Hasil MCU: ' . $request->result . ' — siap Kontrak');
        } else {
            $mcu->application->updateStatus('rejected', 'Tidak lulus MCU — Unfit');
        }

        return back()->with('success', 'Hasil MCU disimpan!');
    }

    // ── BULK: Jadwal MCU untuk banyak kandidat sekaligus ──
    public function medicalBulkSchedule(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'scheduled_date'    => 'required|date|after:today',
            'clinic_id'         => 'nullable|exists:clinics,id',
            'clinic_name'       => 'required_without:clinic_id|nullable|string',
            'clinic_address'    => 'nullable|string',
            'clinic_phone'      => 'nullable|string',
        ]);

        // Jika pilih dari master, snapshot data klinik agar tetap konsisten meski master diubah
        $clinic = $request->clinic_id ? \App\Models\Clinic::find($request->clinic_id) : null;
        $clinicId      = $clinic?->id;
        $clinicName    = $clinic ? $clinic->name : $request->clinic_name;
        $clinicAddress = $clinic ? $clinic->address : $request->clinic_address;
        $clinicPhone   = $clinic ? $clinic->phone : $request->clinic_phone;

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'interview_passed')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            if ($app->medicalCheckup) continue;

            MedicalCheckup::create([
                'application_id' => $app->id,
                'scheduled_by'   => auth()->id(),
                'clinic_id'      => $clinicId,
                'scheduled_date' => $request->scheduled_date,
                'clinic_name'    => $clinicName,
                'clinic_address' => $clinicAddress,
                'clinic_phone'   => $clinicPhone,
                'status'         => 'scheduled',
            ]);
            $app->updateStatus('medical', 'MCU dijadwalkan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan MCU.');
        }

        return back()->with('success', "🏥 {$count} kandidat dijadwalkan MCU di {$clinicName} pada " . \Carbon\Carbon::parse($request->scheduled_date)->translatedFormat('d F Y'));
    }

    // ── BULK: Input Hasil MCU untuk banyak kandidat sekaligus ──
    public function medicalBulkResult(Request $request)
    {
        $request->validate([
            'mcu_ids'      => 'required|array|min:1|max:200',
            'mcu_ids.*'    => 'integer|exists:medical_checkups,id',
            'result'       => 'required|in:fit,unfit,fit_with_notes',
            'result_notes' => 'nullable|string',
        ]);

        $mcus = MedicalCheckup::with('application.job')
            ->whereIn('id', $request->mcu_ids)
            ->get();

        $count = 0;
        foreach ($mcus as $mcu) {
            if (! $mcu->application || ! $mcu->application->job || $mcu->application->job->position_type !== 'non_staff') continue;
            if ($mcu->status === 'completed' && $mcu->result && $mcu->result !== 'pending') continue;

            $mcu->update([
                'result'       => $request->result,
                'result_notes' => $request->result_notes,
                'status'       => 'completed',
            ]);

            if ($request->result !== 'unfit') {
                $mcu->application->updateStatus('medical_passed', 'Hasil MCU: ' . $request->result . ' (kumpulan)');
            } else {
                $mcu->application->updateStatus('rejected', 'Tidak lulus MCU — Unfit (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }

        $resultLabel = $request->result === 'fit' ? '✅ FIT' :
                       ($request->result === 'fit_with_notes' ? '⚠️ FIT DENGAN CATATAN' : '❌ UNFIT');
        return back()->with('success', "📝 Hasil MCU kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    public function medicalDownloadLetter(Application $application)
    {
        $this->assertNonStaff($application);
        $application->load(['user.profile','job.department','job.company','medicalCheckup']);

        // Ambil data perusahaan dari lowongan kandidat
        $companyModel = $application->job?->company;
        $company = $companyModel ? $companyModel->forLetter() : [
            'name'    => \App\Models\SystemSetting::get('company_name', 'PT Bonecom Tricom'),
            'address' => \App\Models\SystemSetting::get('company_address', 'Jakarta, Indonesia'),
            'city'    => '',
            'phone'   => \App\Models\SystemSetting::get('company_phone', '-'),
            'email'   => \App\Models\SystemSetting::get('company_email', 'hr@perusahaan.com'),
            'website' => '',
            'logo'    => null,
            'code'    => 'BTC',
        ];

        $user          = $application->user;
        $profile       = $application->user->profile;
        $job           = $application->job;
        $mcu           = $application->medicalCheckup;
        // Nomor surat format: 180/HRD-BTI/SK/III/2026
        $bulanRomawi   = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $prefix        = $company['surat_prefix'] ?? $company['code'];
        $nomor_surat   = str_pad($application->id, 3, '0', STR_PAD_LEFT)
                         . '/HRD-' . $prefix . '/SK/' . $bulanRomawi . '/' . date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');
        // Gunakan klinik dari company jika MCU tidak ada kliniknya
        if ($mcu && !$mcu->clinic_name && $company['mcu_clinic_name']) {
            $mcu->clinic_name    = $company['mcu_clinic_name'];
            $mcu->clinic_address = $company['mcu_clinic_address'];
            $mcu->clinic_phone   = $company['mcu_clinic_phone'];
        }

        $filename = 'surat-mcu-' . $application->user->name . '.pdf';

        // Pakai template kustom admin jika ada, else fallback blade.
        $renderer = app(\App\Services\ReportTemplateRenderer::class);
        $companyId = optional($job->company ?? null)->id;
        if ($tpl = $renderer->findActive('mcu_letter', $companyId)) {
            return $renderer->toPdf($tpl, compact('application','company','nomor_surat','tanggal_surat','user','profile','job','mcu'))
                ->download($filename);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.surat-pengantar-mcu', compact('application','company','nomor_surat','tanggal_surat','user','profile','job','mcu'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download($filename);
    }

    // ══════════════════════════════════════════════════════════════
    // TAHAP 7 — OFFERING & KONTRAK
    // Flow: medical_passed → (kirim tawaran) → offering →
    //       (terima) → offering_accepted → (terbit kontrak) → hired
    //       (tolak)  → withdrawn
    // ══════════════════════════════════════════════════════════════
    public function contractIndex(Request $request)
    {
        $companyId  = $request->company_id;
        $categoryId = $request->category_id;

        // A. Siap ditawari (lulus MCU)
        $readyToOffer = $this->nonStaffQuery()
            ->with(['user.profile','job.company','medicalCheckup'])
            ->where('status', 'medical_passed')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // B. Menunggu respon kandidat (sudah dikirim tawaran)
        $pendingResponse = $this->nonStaffQuery()
            ->with(['user.profile','job.company','hiring'])
            ->where('status', 'offering')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // C. Siap terbit kontrak (kandidat sudah terima tawaran)
        $readyForContract = $this->nonStaffQuery()
            ->with(['user.profile','job.company','hiring'])
            ->where('status', 'offering_accepted')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $companies = \App\Models\Company::where('is_active', true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','non_staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->nonStaffCategoryCounts(['medical_passed','offering','offering_accepted','hired','withdrawn'], $companyId);

        // History: semua yang sudah resmi diterima (hired)
        $history = $this->nonStaffQuery()
            ->with(['user','job.company','hiring'])
            ->where('status', 'hired')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        // Gagal/Withdraw: yang mundur (termasuk menolak offering)
        $failed = $this->nonStaffQuery()
            ->with(['user','job.company','statusLogs' => fn($q) => $q->where('to_status','withdrawn')->latest()])
            ->where('status', 'withdrawn')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->limit(500)->get();

        $stats = [
            ['Siap Tawar',   'bi-file-earmark-plus', '#FEF3C7', '#D97706', $readyToOffer->count()],
            ['Pending',      'bi-hourglass-split',   '#DBEAFE', '#2563EB', $pendingResponse->count()],
            ['Siap Kontrak', 'bi-pen',               '#FEF7E5', '#92400E', $readyForContract->count()],
            ['Hired',        'bi-person-badge-fill', '#D1FAE5', '#059669', $history->count()],
            ['Mundur',       'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $failed->count()],
        ];
        return view('hrd.nonstaff.7-contract', compact(
            'readyToOffer','pendingResponse','readyForContract','companies','categories','categoryCounts','history','failed','stats'
        ));
    }

    // ── OFFERING: Kirim tawaran kerja ─────────────────────────────
    public function offeringIssue(Request $request)
    {
        $request->validate([
            'application_id'    => 'required|exists:applications,id',
            'offered_salary'    => 'required|numeric|min:0',
            'start_date'        => 'required|date|after_or_equal:today',
            'offering_expires'  => 'required|date|after:today',
            'position'          => 'nullable|string',
            'offering_notes'    => 'nullable|string',
        ]);

        $app = Application::with('job')->findOrFail($request->application_id);
        $this->assertNonStaff($app);

        // Allow create offering kalau status medical_passed
        // ATAU re-create kalau sebelumnya offering ditolak (withdrawn) — kandidat bisa di-reoffer
        if (! in_array($app->status, ['medical_passed','offering'])) {
            return back()->with('error', 'Kandidat harus lulus MCU dulu sebelum dikirim tawaran. Status saat ini: ' . $app->status);
        }

        // Validasi salary minimal masuk akal (50% dari salary_min posisi sebagai sanity check)
        $minSalary = $app->job?->salary_min ?? 0;
        if ($minSalary && $request->offered_salary < $minSalary * 0.5) {
            return back()->with('error', "⚠️ Gaji ditawarkan terlalu rendah (di bawah 50% dari gaji minimum posisi: Rp " . number_format($minSalary, 0, ',', '.') . "). Periksa kembali nominalnya.");
        }

        Hiring::updateOrCreate(
            ['application_id' => $app->id],
            [
                'hired_by'         => auth()->id(),
                'position'         => $request->position ?: ($app->job->title ?? '-'),
                'offered_salary'   => $request->offered_salary,
                'salary'           => $request->offered_salary,
                'start_date'       => $request->start_date,
                'offering_date'    => now(),
                'offering_expires' => $request->offering_expires,
                'offering_notes'   => $request->offering_notes,
                'position_type'    => 'non_staff',
                'status'           => 'pending',
                'email_sent'       => false,    // reset email flag — perlu kirim ulang
            ]
        );

        $app->updateStatus('offering', 'Tawaran kerja dikirim — menunggu respon kandidat');

        return back()->with('success', '✅ Tawaran kerja berhasil dibuat untuk ' . $app->user->name . '. Silakan kirim email atau download surat tawaran.');
    }

    // ── BULK: Kirim tawaran ke banyak kandidat sekaligus ──
    public function offeringBulkIssue(Request $request)
    {
        $request->validate([
            'application_ids'    => 'required|array|min:1|max:200',
            'application_ids.*'  => 'integer|exists:applications,id',
            'offered_salary'     => 'required|numeric|min:0',
            'start_date'         => 'required|date|after_or_equal:today',
            'offering_expires'   => 'required|date|after:today',
            'offering_notes'     => 'nullable|string',
            'salary_mode'        => 'nullable|in:fixed,job_min,job_max',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->whereIn('status', ['medical_passed','offering'])
            ->get();

        $count = 0;
        $skipped = 0;
        $mode = $request->salary_mode ?: 'fixed';

        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') { $skipped++; continue; }

            // Tentukan gaji per kandidat:
            //  - 'fixed'   = pakai $request->offered_salary untuk semua (sama)
            //  - 'job_min' = pakai job->salary_min per kandidat (mengikuti posisi)
            //  - 'job_max' = pakai job->salary_max per kandidat
            $salary = match ($mode) {
                'job_min' => $app->job->salary_min ?: $request->offered_salary,
                'job_max' => $app->job->salary_max ?: $request->offered_salary,
                default   => $request->offered_salary,
            };

            Hiring::updateOrCreate(
                ['application_id' => $app->id],
                [
                    'hired_by'         => auth()->id(),
                    'position'         => $app->job->title ?? '-',
                    'offered_salary'   => $salary,
                    'salary'           => $salary,
                    'start_date'       => $request->start_date,
                    'offering_date'    => now(),
                    'offering_expires' => $request->offering_expires,
                    'offering_notes'   => $request->offering_notes,
                    'position_type'    => 'non_staff',
                    'status'           => 'pending',
                    'email_sent'       => false,
                ]
            );
            $app->updateStatus('offering', 'Tawaran kerja dikirim (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dibuatkan tawaran.');
        }

        $modeLabel = $mode === 'fixed' ? 'gaji sama (Rp '.number_format($request->offered_salary,0,',','.').')'
                   : ($mode === 'job_min' ? 'gaji = salary_min posisi masing-masing' : 'gaji = salary_max posisi masing-masing');

        return back()->with('success', "📨 {$count} tawaran berhasil dibuat — {$modeLabel}. Lanjutkan ke kirim email." . ($skipped ? " ({$skipped} dilewati karena status tidak valid)" : ''));
    }

    // ── BULK: Kirim email offering ke banyak kandidat sekaligus ──
    public function offeringBulkSendEmail(Request $request)
    {
        $request->validate([
            'hiring_ids'   => 'required|array|min:1|max:200',
            'hiring_ids.*' => 'integer|exists:hiring,id',
        ]);

        $this->applyMailConfigOnce();

        $hires = Hiring::with(['application.user','application.job.company'])
            ->whereIn('id', $request->hiring_ids)
            ->get();

        $sent = 0;
        $fails = [];
        foreach ($hires as $h) {
            if (! $h->application || ! $h->application->job || $h->application->job->position_type !== 'non_staff') continue;
            $email = $h->application->user->email;
            if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $fails[] = $h->application->user->name . ' (email kosong)';
                continue;
            }
            try {
                \App\Http\Controllers\HRD\StaffFlowController::ensureOfferingToken($h);
                \Illuminate\Support\Facades\Mail::to($email)
                    ->send(new \App\Mail\OfferingLetterSent($h));
                $h->update([
                    'email_sent'         => true,
                    'invitation_sent_at' => now(),
                    'invitation_sent_to' => $email,
                ]);
                $sent++;
            } catch (\Throwable $e) {
                \Log::error('offeringBulkSendEmail gagal', ['hiring' => $h->id, 'msg' => $e->getMessage()]);
                $fails[] = $h->application->user->name . ' (' . $this->friendlyMailError($e->getMessage()) . ')';
            }
        }

        if ($sent === 0) {
            return back()->with('error', 'Tidak ada email offering yang berhasil dikirim. ' . (count($fails) ? implode('; ', array_slice($fails, 0, 3)) : ''));
        }
        $msg = "📧 {$sent} offering letter berhasil dikirim ke kandidat.";
        if (count($fails)) $msg .= ' ' . count($fails) . ' gagal: ' . implode('; ', array_slice($fails, 0, 3));
        return back()->with('success', $msg);
    }

    // ── OFFERING: Rekam respon kandidat (accept / reject) ──────────
    public function offeringResponse(Request $request, Hiring $hiring)
    {
        $this->assertNonStaff($hiring->application);

        $request->validate([
            'response' => 'required|in:accepted,rejected',
            'notes'    => 'nullable|string',
        ]);

        $app = $hiring->application;

        if ($app->status !== 'offering') {
            return back()->with('error', 'Tawaran sudah pernah direspon sebelumnya.');
        }

        if ($request->response === 'accepted') {
            $hiring->update(['status' => 'accepted', 'notes' => $request->notes]);
            $app->updateStatus('offering_accepted', 'Kandidat menerima tawaran kerja');
            return back()->with('success', 'Kandidat menerima tawaran. Siap diterbitkan kontrak.');
        }

        $hiring->update(['status' => 'rejected', 'notes' => $request->notes]);
        $app->updateStatus('withdrawn', 'Kandidat menolak tawaran kerja' . ($request->notes ? ' — ' . $request->notes : ''));
        return back()->with('success', 'Respon penolakan dicatat. Kandidat keluar dari pipeline.');
    }

    // ── OFFERING: Generate PDF surat tawaran ──────────────────────
    // ── OFFERING: Kirim Email ke kandidat ──
    public function offeringSendEmail(Request $request, Hiring $hiring)
    {
        $hiring->load(['application.user', 'application.job.company']);
        $this->assertNonStaff($hiring->application);

        $request->validate([
            'email' => 'nullable|email',
        ]);

        $email = $request->email ?: ($hiring->application->user->email ?? null);

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'Alamat email tidak valid.');
        }

        \App\Http\Controllers\HRD\StaffFlowController::ensureOfferingToken($hiring);

        try {
            \Illuminate\Support\Facades\Mail::to($email)
                ->send(new \App\Mail\OfferingLetterSent($hiring));

            $hiring->update([
                'email_sent'         => true,
                'invitation_sent_at' => now(),
                'invitation_sent_to' => $email,
            ]);

            return back()->with('success', 'Offering Letter berhasil dikirim ke ' . $email . '.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim email: ' . $e->getMessage());
        }
    }

    public function offeringLetter(Application $application)
    {
        $this->assertNonStaff($application);

        $application->load(['user.profile','job.company','hiring']);
        if (! $application->hiring) {
            abort(404, 'Data offering belum dibuat.');
        }

        $companyModel = $application->job?->company;
        $company = $companyModel ? $companyModel->forLetter() : [
            'name'        => \App\Models\SystemSetting::get('company_name', 'PT Bonecom Tricom'),
            'code'        => 'BTC',
            'address'     => \App\Models\SystemSetting::get('company_address', '-'),
            'city'        => '',
            'phone'       => \App\Models\SystemSetting::get('company_phone', '-'),
            'email'       => \App\Models\SystemSetting::get('company_email', '-'),
            'logo'        => null,
            'hrd_name'    => 'HRD',
            'hrd_title'   => 'HR Department',
            'hrd_signature' => null,
            'surat_prefix'=> 'BTC',
        ];

        $user    = $application->user;
        $profile = $user->profile;
        $job     = $application->job;
        $hiring  = $application->hiring;
        $bulanRomawi   = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $nomor_surat   = str_pad($application->id, 3, '0', STR_PAD_LEFT)
                         . '/HRD-' . ($company['surat_prefix'] ?? $company['code']) . '/OL/' . $bulanRomawi . '/' . date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');

        $filename = 'offering-letter-' . $user->name . '.pdf';

        // Pakai template kustom admin jika ada.
        $renderer = app(\App\Services\ReportTemplateRenderer::class);
        $companyId = optional($job->company ?? null)->id;
        if ($tpl = $renderer->findActive('offering_letter', $companyId)) {
            return $renderer->toPdf($tpl, compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'))
                ->download($filename);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.offering-letter', compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download($filename);
    }

    // ══════════════════════════════════════════════════════════════
    // UNIVERSAL SKIP STAGE
    // ══════════════════════════════════════════════════════════════
    // ══════════════════════════════════════════════════════════════
    // CANCEL JADWAL — Interview (semua tipe) & MCU
    // ══════════════════════════════════════════════════════════════
    public function cancelInterview(Request $request, Interview $interview)
    {
        $this->assertNonStaff($interview->application);

        if ($interview->results()->exists() || $interview->status === 'completed') {
            return back()->with('error', 'Interview yang sudah ada hasilnya tidak bisa dibatalkan.');
        }

        $revertMap = [
            'pre_screening' => ['from' => 'pre_interview',  'to' => 'doc_screening_passed',  'label' => 'Pre Interview HR'],
            'user'          => ['from' => 'interview_user', 'to' => 'pre_interview_passed',  'label' => 'Interview User'],
            'hr'            => ['from' => 'interview_hr',   'to' => 'psikotest_passed',      'label' => 'Interview HR'],
        ];

        $cfg = $revertMap[$interview->interview_type] ?? null;
        if (! $cfg) {
            return back()->with('error', 'Tipe interview tidak dikenali.');
        }

        $app = $interview->application;
        $interview->delete();

        if ($app->status === $cfg['from']) {
            $app->updateStatus($cfg['to'], 'Jadwal ' . $cfg['label'] . ' dibatalkan' . ($request->reason ? ' — ' . $request->reason : ''));
        }

        return back()->with('success', 'Jadwal ' . $cfg['label'] . ' berhasil dibatalkan. Kandidat kembali ke daftar siap dijadwalkan.');
    }

    public function cancelMedical(Request $request, MedicalCheckup $mcu)
    {
        $this->assertNonStaff($mcu->application);

        if ($mcu->status === 'completed' && $mcu->result && $mcu->result !== 'pending') {
            return back()->with('error', 'MCU yang sudah ada hasilnya tidak bisa dibatalkan.');
        }

        $app = $mcu->application;
        $mcu->delete();

        if ($app->status === 'medical') {
            $app->updateStatus('interview_passed', 'Jadwal MCU dibatalkan' . ($request->reason ? ' — ' . $request->reason : ''));
        }

        return back()->with('success', 'Jadwal MCU berhasil dibatalkan. Kandidat kembali ke daftar siap dijadwalkan.');
    }

    // ── BULK: Lolosin doc screening untuk banyak kandidat sekaligus ──
    public function docScreeningBulkPass(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'notes'             => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'applied')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;

            Screening::create([
                'application_id' => $app->id,
                'screened_by'    => auth()->id(),
                'result'         => 'passed',
                'notes'          => $request->notes ?: 'Bulk pass — review massal',
            ]);
            $app->updateStatus('doc_screening_passed', 'Lulus screening dokumen (bulk)');
            $this->rankingService->calculateJobRankings($app->job_position_id);
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil di-pass (cek status & tipe non-staff).');
        }

        return back()->with('success', "✅ {$count} kandidat berhasil diloloskan ke Pre Interview HR.");
    }

    // ── BULK: Lewati doc screening untuk banyak kandidat sekaligus ──
    public function docScreeningBulkSkip(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'reason'            => 'required|string|min:5',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'applied')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;

            $app->updateStatus(
                'doc_screening_passed',
                'Screening Dokumen dilewati (bulk) — Alasan: ' . $request->reason
            );
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dilewati.');
        }

        return back()->with('success', "⏭️ {$count} kandidat dilewati — langsung lanjut ke Pre Interview HR.");
    }

    // ══════════════════════════════════════════════════════════════
    // EMAIL "LULUS TAHAP" — Doc Screening | Pre Interview HR | Interview HR
    // ══════════════════════════════════════════════════════════════
    private function applyMailConfigOnce(): void
    {
        static $applied = false;
        if ($applied) return;
        $applied = true;

        // Pakai SMTP dari SystemSetting kalau di-override admin, fallback ke config/mail
        $map = [
            'mail_mailer'       => 'mail.default',
            'mail_host'         => 'mail.mailers.smtp.host',
            'mail_port'         => 'mail.mailers.smtp.port',
            'mail_username'     => 'mail.mailers.smtp.username',
            'mail_password'     => 'mail.mailers.smtp.password',
            'mail_encryption'   => 'mail.mailers.smtp.encryption',
            'mail_from_address' => 'mail.from.address',
            'mail_from_name'    => 'mail.from.name',
        ];
        foreach ($map as $key => $cfg) {
            $val = SystemSetting::get($key);
            if ($val !== null && $val !== '') Config::set($cfg, $val);
        }

        // Timeout pendek — fail-fast supaya retry langsung dapat fresh connection.
        // SMTP handshake normal ~2-5s; >25s pasti stale/network issue.
        Config::set('mail.mailers.smtp.timeout', 25);

        // Setiap request HRD: kosongin mailer cache supaya pasti pakai fresh transport.
        // Mencegah masalah "selalu gagal kalau lama tidak digunakan" karena koneksi
        // SMTP yang di-cache di Symfony Mailer sudah stale (server close idle conn).
        try { app('mail.manager')->forgetMailers(); } catch (\Throwable $e) {}
    }

    /**
     * Translate technical SMTP error ke pesan yg lebih ramah HR
     */
    private function friendlyMailError(string $rawError): string
    {
        if (str_contains($rawError, 'Connection could not be established') || str_contains($rawError, 'failed to respond')) {
            return 'Koneksi ke server email timeout. Cek koneksi internet, firewall, atau coba lagi nanti.';
        }
        if (str_contains($rawError, 'Authentication failed') || str_contains($rawError, 'auth')) {
            return 'Autentikasi SMTP gagal. Cek username/password mail di Admin → Settings.';
        }
        if (str_contains($rawError, 'TLS') || str_contains($rawError, 'SSL')) {
            return 'Masalah enkripsi TLS/SSL. Pastikan port & encryption sesuai (587/tls atau 465/ssl).';
        }
        return $rawError;
    }

    /**
     * Mapping stage → event template di wa_notification_templates.
     * Body diambil dari template yang sudah dikelola Super Admin.
     * Optional $app: kalau di-pass, nextStage untuk stage tertentu (hired_welcome)
     * akan di-enrich dengan info aktual (tanggal & jam masuk kerja).
     */
    private function passEmailDefaults(string $stage, ?Application $app = null): array
    {
        $map = [
            'doc_screening' => [
                'stageLabel' => 'Screening Dokumen',
                'nextStage'  => 'Pre Interview HR',
                'subject'    => '🎉 Selamat — Anda Lolos Screening Dokumen',
                'event'      => 'ns_doc_screening_passed',
            ],
            'pre_interview_invite' => [
                'stageLabel' => 'Pre Interview HR',
                'nextStage'  => 'Pre Interview HR',
                'subject'    => '📅 Undangan Pre Interview HR — {perusahaan}',
                'event'      => 'ns_pre_interview_scheduled',
            ],
            'interview_user_invite' => [
                'stageLabel' => 'Interview User',
                'nextStage'  => 'Interview User',
                'subject'    => '📅 Undangan Interview User — {perusahaan}',
                'event'      => 'ns_interview_user_scheduled',
            ],
            'psikotest_invite' => [
                'stageLabel' => 'Psikotest',
                'nextStage'  => 'Psikotest CBT',
                'subject'    => '📋 Undangan Psikotest CBT — {perusahaan}',
                'event'      => 'ns_psikotest_assigned',
            ],
            'interview_hr_invite' => [
                'stageLabel' => 'Interview HR',
                'nextStage'  => 'Interview HR Final',
                'subject'    => '📅 Undangan Interview HR Final — {perusahaan}',
                'event'      => 'ns_interview_hr_scheduled',
            ],
            'mcu_invite' => [
                'stageLabel' => 'Medical Check Up',
                'nextStage'  => 'Medical Check Up',
                'subject'    => '🏥 Undangan Medical Check Up — {perusahaan}',
                'event'      => 'ns_medical_scheduled',
            ],
            'offering_invite' => [
                'stageLabel' => 'Offering Letter',
                'nextStage'  => 'Penerimaan Tawaran',
                'subject'    => '📄 Offering Letter — {perusahaan}',
                'event'      => 'ns_offering_sent',
            ],
            'hired_welcome' => [
                'stageLabel' => 'Welcome On Board',
                'nextStage'  => 'Hari Pertama Kerja',
                'subject'    => '🎉 Selamat Bergabung di {perusahaan}',
                'event'      => 'ns_contract_issued',
            ],
            'interview_hr' => [
                'stageLabel' => 'Interview HR',
                'nextStage'  => 'Medical Check Up',
                'subject'    => '🎉 Selamat — Anda Lolos Interview HR',
                'event'      => 'ns_medical_scheduled',
            ],
        ];
        $cfg = $map[$stage] ?? [
            'stageLabel' => 'Tahap', 'nextStage' => 'Tahap Berikutnya',
            'subject' => 'Pemberitahuan Status Lamaran', 'event' => null,
        ];

        // Ambil body dari template DB
        $cfg['body'] = $cfg['event']
            ? (\App\Models\WaNotificationTemplate::where('event', $cfg['event'])->value('body') ?: 'Selamat, Anda lolos tahap ini.')
            : 'Selamat, Anda lolos tahap ini.';

        // Untuk hired_welcome: enrich nextStage dengan tanggal & jam masuk dari Hiring.
        // Tujuan: di body email, label "Tahap Berikutnya" tampil lengkap
        // "Hari Pertama Kerja: Senin, 25 Mei 2026 — 08:00 WIB" tanpa kandidat harus tanya HRD.
        if ($stage === 'hired_welcome' && $app) {
            $h = $app->hiring;
            if ($h && $h->start_date) {
                $startDate = \Carbon\Carbon::parse($h->start_date)->translatedFormat('l, d F Y');
                $cfg['nextStage'] = 'Hari Pertama Kerja: ' . $startDate . ' — 08:00 WIB';
            }
        }

        return $cfg;
    }

    /**
     * Substitusi placeholder {nama} {posisi} {perusahaan} {tanggal} {waktu} {lokasi}
     * pada body template, sesuai data kandidat & stage.
     * $stage menentukan interview type mana yang dipakai untuk {tanggal}/{waktu}/{lokasi}.
     */
    private function resolvePlaceholders(string $body, Application $app, ?string $stage = null): string
    {
        $app->loadMissing(['user','job.company']);
        $user = $app->user;
        $job  = $app->job;

        // Pilih interview type berdasarkan stage agar lokasi/jadwal yang dipakai akurat
        $interviewType = match ($stage) {
            'pre_interview_invite'  => 'pre_screening',
            'interview_user_invite' => 'user',
            'interview_hr_invite'   => 'hr',
            'interview_hr'          => 'hr',
            default                 => null,
        };

        $tanggal = $waktu = $lokasi = '-';
        $deadline = '-';
        $link = '-';

        if ($stage === 'psikotest_invite') {
            // Khusus psikotest: tanggal/lokasi tidak relevan — pakai expires_at sebagai deadline & link ke exam
            $session = $app->psikotestSessions()
                ->whereIn('status', ['pending','in_progress'])
                ->latest()->first();
            if ($session) {
                if ($session->expires_at) {
                    $deadline = \Carbon\Carbon::parse($session->expires_at)->translatedFormat('l, d F Y H:i');
                    $tanggal  = \Carbon\Carbon::parse($session->expires_at)->translatedFormat('l, d F Y');
                    $waktu    = \Carbon\Carbon::parse($session->expires_at)->format('H:i');
                }
                $link   = url('/applicant/psikotest/' . $session->id);
                $lokasi = 'Online (CBT) — ' . $link;
            }
        } elseif ($stage === 'mcu_invite') {
            // Khusus MCU: pakai medicalCheckup
            $mcu = $app->medicalCheckup;
            if ($mcu) {
                if ($mcu->scheduled_date) {
                    $tanggal = \Carbon\Carbon::parse($mcu->scheduled_date)->translatedFormat('l, d F Y');
                }
                $waktu = '08:00 (datang dalam keadaan puasa min. 8 jam)';
                $klinik = $mcu->clinic_name ?: 'Klinik MCU';
                $alamat = $mcu->clinic_address ? ' — ' . $mcu->clinic_address : '';
                $lokasi = $klinik . $alamat;
            }
        } elseif ($stage === 'offering_invite') {
            // Khusus offering: pakai hiring
            $h = $app->hiring;
            if ($h) {
                if ($h->offering_expires) {
                    $deadline = \Carbon\Carbon::parse($h->offering_expires)->translatedFormat('l, d F Y');
                    $tanggal  = \Carbon\Carbon::parse($h->offering_expires)->translatedFormat('l, d F Y');
                }
                if ($h->start_date) {
                    $waktu = 'Mulai kerja: ' . \Carbon\Carbon::parse($h->start_date)->translatedFormat('d F Y');
                }
                $lokasi = $h->offered_salary
                    ? 'Gaji ditawarkan: Rp ' . number_format($h->offered_salary, 0, ',', '.')
                    : 'Lihat detail di surat tawaran';
                $link   = url('/applicant/applications/' . $app->id);
            }
        } elseif ($stage === 'hired_welcome') {
            // Welcome onboard: tanggal mulai kerja jadi {tanggal}, jam standar 08:00 WIB jadi {waktu}
            // (Hiring model belum simpan jam start kerja; pakai jam standar masuk kantor)
            $h = $app->hiring;
            if ($h) {
                if ($h->start_date) {
                    $tanggal  = \Carbon\Carbon::parse($h->start_date)->translatedFormat('l, d F Y');
                    $deadline = \Carbon\Carbon::parse($h->start_date)->translatedFormat('d F Y');
                }
                $waktu  = '08:00 WIB';
                $lokasi = $job->company->address ?? ($job->location ?? 'Kantor ' . ($job->company->name ?? 'Perusahaan'));
                $link   = url('/applicant/applications/' . $app->id);
            }
        } else {
            $iv = $interviewType
                ? $app->interviews()->where('interview_type', $interviewType)->latest()->first()
                : $app->interviews()->whereIn('status', ['scheduled'])->latest()->first();
            if ($iv && $iv->scheduled_at) {
                $tanggal = \Carbon\Carbon::parse($iv->scheduled_at)->translatedFormat('l, d F Y');
                $waktu   = \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i');
                $lokasi  = $iv->location ?: '-';
            }
        }

        $vars = [
            '{nama}'       => $user->name ?? '-',
            '{posisi}'     => $job->title ?? '-',
            '{perusahaan}' => $job->company->name ?? '-',
            '{tanggal}'    => $tanggal,
            '{waktu}'      => $waktu,
            '{lokasi}'     => $lokasi,
            '{deadline}'   => $deadline,
            '{link}'       => $link,
        ];

        return strtr($body, $vars);
    }

    private function sendPassEmail(Application $app, string $stage, string $subject, string $body): array
    {
        $this->applyMailConfigOnce();

        $email = $app->user->email;
        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'msg' => 'Email tidak valid: ' . $app->user->name];
        }

        $cfg = $this->passEmailDefaults($stage, $app);

        // Substitusi placeholder {nama} {posisi} {perusahaan} ... per kandidat
        $bodyResolved    = $this->resolvePlaceholders($body, $app, $stage);
        $subjectResolved = $this->resolvePlaceholders($subject, $app, $stage);

        // Send dengan 1× retry — kalau gagal karena timeout/jaringan (umum saat koneksi SMTP stale),
        // forget mailers untuk paksa fresh transport, lalu coba lagi.
        $maxAttempts = 2;
        $lastError   = null;
        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                Mail::to($email)->send(new StagePassedNotification(
                    application:  $app->load(['user','job.company','job.department']),
                    stageLabel:   $cfg['stageLabel'],
                    nextStage:    $cfg['nextStage'],
                    bodyMessage:  $bodyResolved,
                    subjectLine:  $subjectResolved,
                ));
                $lastError = null;
                break;
            } catch (\Throwable $e) {
                $lastError = $e;
                $msg = strtolower($e->getMessage());
                $isTransient = str_contains($msg, 'timeout')
                    || str_contains($msg, 'connection could not be established')
                    || str_contains($msg, 'failed to respond')
                    || str_contains($msg, 'broken pipe')
                    || str_contains($msg, 'connection reset');
                if (! $isTransient || $attempt >= $maxAttempts) break;
                // Drop transport stale → retry akan pakai fresh connection
                try { app('mail.manager')->forgetMailers(); } catch (\Throwable $ignore) {}
                usleep(500 * 1000);
            }
        }

        if ($lastError) {
            \Log::error('sendPassEmail gagal', ['stage' => $stage, 'app' => $app->id, 'msg' => $lastError->getMessage()]);
            return ['ok' => false, 'msg' => $this->friendlyMailError($lastError->getMessage())];
        }

        try {
            $sentAt = now();
            switch ($stage) {
                case 'doc_screening':
                    $app->screenings()->latest()->first()?->update([
                        'pass_email_sent_at' => $sentAt,
                        'pass_email_sent_to' => $email,
                    ]);
                    break;
                case 'pre_interview_invite':
                    // Tandai interview pre_screening sbg sudah dikirim undangan
                    $app->interviews()
                        ->where('interview_type', 'pre_screening')
                        ->latest()->first()?->update([
                            'invitation_sent_at' => $sentAt,
                            'invitation_sent_to' => $email,
                        ]);
                    break;
                case 'interview_user_invite':
                    $app->interviews()
                        ->where('interview_type', 'user')
                        ->latest()->first()?->update([
                            'invitation_sent_at' => $sentAt,
                            'invitation_sent_to' => $email,
                        ]);
                    break;
                case 'psikotest_invite':
                    $app->psikotestSessions()
                        ->whereIn('status', ['pending','in_progress'])
                        ->latest()->first()?->update([
                            'invitation_sent_at' => $sentAt,
                            'invitation_sent_to' => $email,
                        ]);
                    break;
                case 'interview_hr_invite':
                    $app->interviews()
                        ->where('interview_type', 'hr')
                        ->latest()->first()?->update([
                            'invitation_sent_at' => $sentAt,
                            'invitation_sent_to' => $email,
                        ]);
                    break;
                case 'mcu_invite':
                    $app->medicalCheckup?->update([
                        'email_sent'    => true,
                        'email_sent_at' => $sentAt,
                        'email_sent_to' => $email,
                    ]);
                    break;
                case 'offering_invite':
                    $app->hiring?->update([
                        'email_sent'         => true,
                        'invitation_sent_at' => $sentAt,
                        'invitation_sent_to' => $email,
                    ]);
                    break;
                case 'hired_welcome':
                    $app->hiring?->update([
                        'welcome_email_sent_at' => $sentAt,
                        'welcome_email_sent_to' => $email,
                    ]);
                    break;
                case 'interview_hr':
                    $iv = $app->interviews()->where('interview_type','hr')->latest()->first();
                    $iv?->results()->latest()->first()?->update([
                        'pass_email_sent_at' => $sentAt,
                        'pass_email_sent_to' => $email,
                    ]);
                    break;
            }

            return ['ok' => true, 'msg' => $email];
        } catch (\Throwable $e) {
            // Email sudah terkirim, tapi update tracking di DB gagal — log saja, tetap balikin OK
            \Log::warning('sendPassEmail tracking update gagal', ['stage' => $stage, 'app' => $app->id, 'msg' => $e->getMessage()]);
            return ['ok' => true, 'msg' => $email];
        }
    }

    private const VALID_STAGES = [
        'doc_screening',          // Tahap 1 — rekapan screening (passed congrats)
        'pre_interview_invite',   // Tahap 2 — undangan jadwal pre-interview
        'interview_user_invite',  // Tahap 3 — undangan jadwal interview user
        'psikotest_invite',       // Tahap 4 — undangan psikotest
        'interview_hr_invite',    // Tahap 5 — undangan jadwal interview HR
        'mcu_invite',             // Tahap 6 — undangan MCU
        'offering_invite',        // Tahap 7 — kirim offering letter
        'hired_welcome',          // Tahap 7 — welcome / kontrak diterbitkan
        'interview_hr',           // (legacy)
    ];

    public function passEmailSingle(Request $request, string $stage, Application $application)
    {
        $this->assertNonStaff($application);
        if (! in_array($stage, self::VALID_STAGES)) {
            return back()->with('error', 'Tahap tidak valid.');
        }
        $request->validate(['subject' => 'required|string', 'body' => 'required|string']);

        $r = $this->sendPassEmail($application, $stage, $request->subject, $request->body);
        return $r['ok']
            ? back()->with('success', "📧 Email terkirim ke {$r['msg']}")
            : back()->with('error', "❌ Gagal kirim email: {$r['msg']}");
    }

    public function passEmailBulk(Request $request, string $stage)
    {
        if (! in_array($stage, self::VALID_STAGES)) {
            return back()->with('error', 'Tahap tidak valid.');
        }
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'subject'           => 'required|string',
            'body'              => 'required|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->get();

        $sent = 0;
        $fails = [];
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'non_staff') continue;
            $r = $this->sendPassEmail($app, $stage, $request->subject, $request->body);
            if ($r['ok']) $sent++;
            else $fails[] = $app->user->name . ' (' . $r['msg'] . ')';
        }

        if ($sent === 0) {
            return back()->with('error', 'Tidak ada email yang berhasil terkirim. ' . (count($fails) ? implode('; ', array_slice($fails, 0, 3)) : ''));
        }

        $msg = "📧 {$sent} email lolos berhasil dikirim.";
        if (count($fails)) $msg .= ' ' . count($fails) . ' gagal: ' . implode('; ', array_slice($fails, 0, 3));
        return back()->with('success', $msg);
    }

    public function skipStage(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'stage'          => 'required|in:doc_screening,pre_interview,interview_user,psikotest,interview_hr,medical',
            'reason'         => 'required|string|min:5',
        ]);

        $app = Application::findOrFail($request->application_id);
        $this->assertNonStaff($app);

        $flowMap = [
            'doc_screening'  => ['to' => 'doc_screening_passed',  'note' => 'Screening Dokumen dilewati (opsional)'],
            'pre_interview'  => ['to' => 'pre_interview_passed',   'note' => 'Pre Interview HR dilewati (opsional)'],
            'interview_user' => ['to' => 'interview_user_passed',  'note' => 'Interview User dilewati (opsional)'],
            'psikotest'      => ['to' => 'psikotest_passed',       'note' => 'Psikotest dilewati (opsional)'],
            'interview_hr'   => ['to' => 'interview_passed',       'note' => 'Interview HR dilewati (opsional)'],
            'medical'        => ['to' => 'medical_passed',         'note' => 'Medical Check Up dilewati (opsional)'],
        ];

        $cfg = $flowMap[$request->stage];
        $app->updateStatus($cfg['to'], $cfg['note'] . ' — Alasan: ' . $request->reason);

        $stageLabel = [
            'doc_screening'  => 'Screening Dokumen',
            'pre_interview'  => 'Pre Interview HR',
            'interview_user' => 'Interview User',
            'psikotest'      => 'Psikotest',
            'interview_hr'   => 'Interview HR',
            'medical'        => 'Medical Check Up',
        ];

        return back()->with('success', 'Tahap ' . $stageLabel[$request->stage] . ' dilewati. Kandidat lanjut ke tahap berikutnya.');
    }

    public function contractIssue(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'start_date'     => 'required|date',
            'position'       => 'nullable|string',
            'salary'         => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $app = Application::with('hiring','job')->findOrFail($request->application_id);
        $this->assertNonStaff($app);

        if ($app->status !== 'offering_accepted') {
            return back()->with('error', 'Kontrak hanya bisa diterbitkan setelah kandidat MENYETUJUI tawaran offering.');
        }

        $existingHiring = $app->hiring;
        if (! $existingHiring) {
            return back()->with('error', 'Data offering tidak ditemukan — harap kirim tawaran terlebih dahulu.');
        }

        // Semua data diambil dari offering yang disetujui; form hanya boleh override
        // bila benar-benar diisi (HR bisa edit start_date/notes bila perlu).
        $existingHiring->update([
            'hired_by'       => auth()->id(),
            'start_date'     => $request->filled('start_date') ? $request->start_date : $existingHiring->start_date,
            'position'       => $request->filled('position')   ? $request->position   : ($existingHiring->position ?? $app->job->title),
            'salary'         => $request->filled('salary')     ? $request->salary     : ($existingHiring->offered_salary ?? $existingHiring->salary),
            'offered_salary' => $existingHiring->offered_salary,    // preserve
            'offering_notes' => $existingHiring->offering_notes,    // preserve
            'offering_date'  => $existingHiring->offering_date,     // preserve
            'offering_expires' => $existingHiring->offering_expires,// preserve
            'notes'          => $request->notes ?: $existingHiring->offering_notes,
            'status'         => 'accepted',
        ]);

        $app->updateStatus('hired', 'Surat kontrak diterbitkan — kandidat resmi diterima');

        return back()->with('success', 'Surat kontrak berhasil diterbitkan! Kandidat resmi diterima.');
    }
}