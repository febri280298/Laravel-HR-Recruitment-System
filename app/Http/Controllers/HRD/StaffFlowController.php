<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Mail\StagePassedNotification;
use App\Models\Application;
use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Models\Interview;
use App\Models\MedicalCheckup;
use App\Models\Hiring;
use App\Models\SystemSetting;
use App\Models\WaNotificationTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class StaffFlowController extends Controller
{
    private function buildReviewData($applications): array
    {
        $data = [];
        foreach ($applications as $app) {
            $profile = $app->user->profile;
            $job     = $app->job;
            $docs = [];
            foreach (($app->user->documents ?? []) as $d)
                $docs[] = [
                    'id'   => $d->id,
                    'name' => $d->document_name ?? $d->document_type ?? 'Dokumen',
                    'path' => $d->file_path ?? null,
                    // URL ke route auth-gated download (dokumen di disk 'local',
                    // bukan via /storage/ public symlink)
                    'url'  => $d->file_path ? route('applicant.profile.document.download', $d) : null,
                ];
            $education = [];
            foreach (($app->user->education?->sortByDesc('graduation_year') ?? []) as $e)
                $education[] = ['level'=>strtoupper($e->education_level??''),'school'=>$e->institution_name??'','major'=>$e->field_of_study??'','year'=>$e->graduation_year??'-','gpa'=>$e->gpa];
            $experience = [];
            foreach (($app->user->experiences?->sortByDesc('start_date') ?? []) as $e)
                $experience[] = ['company'=>$e->company_name??'','position'=>$e->position_title??'','start'=>$e->start_date?\Carbon\Carbon::parse($e->start_date)->format('M Y'):'-','end'=>$e->is_current?'Sekarang':($e->end_date?\Carbon\Carbon::parse($e->end_date)->format('M Y'):'-'),'desc'=>$e->description??''];
            $data[$app->id] = [
                'id'=>$app->id,'name'=>$app->user->name,'nik'=>$app->user->nik??'-','email'=>$app->user->email??'-',
                'phone'=>$profile?->phone??'-','gender'=>$profile?->gender??'-','birth_place'=>$profile?->birth_place??'',
                'birth_date'=>$profile?->birth_date?\Carbon\Carbon::parse($profile->birth_date)->format('d M Y'):'-',
                'applied'=>$app->created_at->format('d M Y'),'cover'=>$app->cover_letter??'',
                'photo'=>$profile?->photo ? asset('storage/'.$profile->photo) : null,
                'job'=>$job?->title??'-','dept'=>$job?->department?->name??'-','location'=>$job?->location??'-',
                'salary_min'=>number_format($job?->salary_min??0,0,',','.'),'salary_max'=>number_format($job?->salary_max??0,0,',','.'),
                'docs'=>$docs,'education'=>$education,'experience'=>$experience,
                'skills'=>$app->user->skills?$app->user->skills->pluck('skill_name')->toArray():[],
            ];
        }
        return $data;
    }

    private function staffQuery()
    {
        return Application::with(['user.profile','job.company','job.department'])
            ->whereHas('job', fn($q) => $q->where('position_type','staff'));
    }

    /**
     * Hitung jumlah lamaran staff per kategori utk tahap tertentu (chip filter).
     * Hormati companyId, abaikan categoryId (chip lain tetap terlihat).
     */
    private function staffCategoryCounts(array $statuses, $companyId = null)
    {
        return DB::table('applications')
            ->join('job_positions','applications.job_position_id','=','job_positions.id')
            ->where('job_positions.position_type','staff')
            ->whereIn('applications.status', $statuses)
            ->whereNull('job_positions.deleted_at')
            ->when($companyId, fn($q) => $q->where('job_positions.company_id', $companyId))
            ->whereNotNull('job_positions.category_id')
            ->selectRaw('job_positions.category_id, COUNT(*) as total')
            ->groupBy('job_positions.category_id')
            ->pluck('total','category_id')
            ->toArray();
    }

    // ── 1. PRE SCREENING ──────────────────────────────────────────
    public function screeningIndex(\Illuminate\Http\Request $req)
    {
        $pending = $this->staffQuery()
            ->with(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company','job.category'])
            ->where('status','applied')
            ->when($req->company_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('company_id',$req->company_id)))
            ->when($req->category_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('category_id',$req->category_id)))
            ->latest()->get();
        $reviewData = $this->buildReviewData($pending);
        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');
        $history  = $this->staffQuery()->with(['user','job.company','screenings'])
            ->whereHas('screenings', fn($q)=>$q->whereBetween('created_at',[$dateFrom.' 00:00:00',$dateTo.' 23:59:59']))
            ->where('status','screening_passed')
            ->when($req->company_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('company_id',$req->company_id)))
            ->when($req->category_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('category_id',$req->category_id)))
            ->latest()->get();
        $historyFail = $this->staffQuery()->with(['user','job.company','screenings'])
            ->whereHas('screenings', fn($q)=>$q->whereBetween('created_at',[$dateFrom.' 00:00:00',$dateTo.' 23:59:59']))
            ->where('status','rejected')
            ->when($req->company_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('company_id',$req->company_id)))
            ->when($req->category_id, fn($q)=>$q->whereHas('job',fn($j)=>$j->where('category_id',$req->category_id)))
            ->latest()->get();
        $companies = \App\Models\Company::where('is_active',true)->get();
        // Hanya kategori yang dipakai job staff yang aktif
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['applied'], $req->company_id);
        $totalProcessed = $history->count() + $historyFail->count();
        $stats = [
            ['Pending Review', 'bi-clock-history',     '#FEF3C7', '#D97706', $pending->count()],
            ['Lulus',          'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',          'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $historyFail->count()],
            ['Diproses',       'bi-collection',        '#DBEAFE', '#2563EB', $totalProcessed],
            ['Lulus %',        'bi-graph-up',          '#EDE9FE', '#7C3AED', $totalProcessed > 0 ? round($history->count()/$totalProcessed*100).'%' : '0%'],
        ];
        return view('hrd.staff.1-screening', compact('pending','reviewData','history','historyFail','dateFrom','dateTo','companies','categories','categoryCounts','stats'));
    }

    public function screeningSubmit(Request $request, Application $application)
    {
        $request->validate([
            'result' => 'required|in:passed,failed,on_hold',
            'notes'  => 'nullable|string',
            'score'  => 'nullable|integer|min:0|max:100',
        ]);
        \App\Models\Screening::create([
            'application_id' => $application->id,
            'screened_by'    => auth()->id(),
            'result'         => $request->result,
            'notes'          => $request->notes,
            'score'          => $request->score,
        ]);
        if ($request->result === 'passed') {
            $application->updateStatus('screening_passed','Lulus Pre Screening Staff — siap Interview HR');
        } elseif ($request->result === 'failed') {
            $application->updateStatus('rejected','Tidak lulus Pre Screening Staff');
        }
        return redirect()->route('hrd.staff.screening-new')->with('success','Hasil Pre Screening disimpan!');
    }

    // ── BULK: Loloskan banyak kandidat ke Interview HR sekaligus ──
    public function screeningBulkPass(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'notes'             => 'nullable|string',
        ]);

        $count = DB::transaction(function () use ($request) {
            $apps = Application::with('job')
                ->whereIn('id', $request->application_ids)
                ->where('status', 'applied')
                ->lockForUpdate()
                ->get();

            $n = 0;
            foreach ($apps as $app) {
                if (! $app->job || $app->job->position_type !== 'staff') continue;

                \App\Models\Screening::create([
                    'application_id' => $app->id,
                    'screened_by'    => auth()->id(),
                    'result'         => 'passed',
                    'notes'          => $request->notes ?: 'Bulk pass — review massal',
                ]);
                $app->updateStatus('screening_passed', 'Lulus Pre Screening Staff (bulk)');
                $n++;
            }
            return $n;
        });

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil di-pass (cek status & tipe staff).');
        }
        return back()->with('success', "✅ {$count} kandidat berhasil diloloskan ke Interview HR.");
    }

    // ── BULK: Lewati Pre Screening untuk banyak kandidat sekaligus ──
    public function screeningBulkSkip(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'reason'            => 'required|string|min:5',
        ]);

        $count = DB::transaction(function () use ($request) {
            $apps = Application::with('job')
                ->whereIn('id', $request->application_ids)
                ->where('status', 'applied')
                ->lockForUpdate()
                ->get();

            $n = 0;
            foreach ($apps as $app) {
                if (! $app->job || $app->job->position_type !== 'staff') continue;

                $app->updateStatus(
                    'screening_passed',
                    'Pre Screening Staff dilewati (bulk) — Alasan: ' . $request->reason
                );
                $n++;
            }
            return $n;
        });

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dilewati.');
        }
        return back()->with('success', "⏭️ {$count} kandidat dilewati — langsung lanjut ke Interview HR.");
    }

    // ══════════════════════════════════════════════════════════════
    // EMAIL "LULUS TAHAP" — Pre Screening Staff (extensible per stage)
    // ══════════════════════════════════════════════════════════════
    private function applyMailConfigOnce(): void
    {
        static $applied = false;
        if ($applied) return;
        $applied = true;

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
     * Force fresh SMTP transport — dipanggil di awal setiap batch send.
     * Idempotent — mahalnya cuma 1 TLS handshake (~2-5s) untuk send pertama, sisanya pool.
     */
    private function freshMailer(): void
    {
        try { app('mail.manager')->forgetMailers(); } catch (\Throwable $e) {}
    }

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
     * Mapping stage → event template di wa_notification_templates (untuk staff flow).
     */
    private function passEmailDefaults(string $stage): array
    {
        $map = [
            'screening_passed' => [
                'stageLabel' => 'Pre Screening Staff',
                'nextStage'  => 'Interview HR',
                'subject'    => '🎉 Selamat — Anda Lolos Pre Screening Staff',
                'event'      => 'st_screening_passed',
            ],
            'interview_hr_invite' => [
                'stageLabel' => 'Interview HR',
                'nextStage'  => 'Interview HR',
                'subject'    => '📅 Undangan Interview HR — {perusahaan}',
                'event'      => 'st_interview_hr_scheduled',
            ],
            'interview_user_invite' => [
                'stageLabel' => 'Interview User',
                'nextStage'  => 'Interview User',
                'subject'    => '📅 Undangan Interview User — {perusahaan}',
                'event'      => 'st_interview_user_scheduled',
            ],
            'assessment_invite' => [
                'stageLabel' => 'Assessment Staff',
                'nextStage'  => 'Assessment CBT (online)',
                'subject'    => '📋 Undangan Assessment Staff — {perusahaan}',
                'event'      => 'st_assessment_assigned',
            ],
            'mcu_invite' => [
                'stageLabel' => 'Medical Check Up Staff',
                'nextStage'  => 'MCU di Klinik',
                'subject'    => '🏥 Undangan Medical Check Up — {perusahaan}',
                'event'      => 'st_medical_scheduled',
            ],
            'offering_invite' => [
                'stageLabel' => 'Offering Letter Staff',
                'nextStage'  => 'Penerimaan Tawaran',
                'subject'    => '📄 Offering Letter — {perusahaan}',
                'event'      => 'st_offering_sent',
            ],
        ];
        $cfg = $map[$stage] ?? [
            'stageLabel' => 'Tahap', 'nextStage' => 'Tahap Berikutnya',
            'subject' => 'Pemberitahuan Status Lamaran', 'event' => null,
        ];
        $cfg['body'] = $cfg['event']
            ? (WaNotificationTemplate::where('event', $cfg['event'])->value('body') ?: 'Selamat, Anda lolos tahap ini.')
            : 'Selamat, Anda lolos tahap ini.';
        return $cfg;
    }

    /**
     * Substitusi placeholder {nama} {posisi} {perusahaan} {tanggal} {waktu} {lokasi}
     * per kandidat. Untuk stage interview_*, ambil tanggal/lokasi dari interview.
     */
    private function resolvePlaceholders(string $body, Application $app, ?string $stage = null): string
    {
        $app->loadMissing(['user','job.company']);

        $tanggal = $waktu = $lokasi = '-';
        $deadline = $link = '-';

        $interviewType = match ($stage) {
            'interview_hr_invite'   => 'hr',
            'interview_user_invite' => 'user',
            default                 => null,
        };
        if ($interviewType) {
            $iv = $app->interviews()->where('interview_type', $interviewType)->latest()->first();
            if ($iv && $iv->scheduled_at) {
                $tanggal = \Carbon\Carbon::parse($iv->scheduled_at)->translatedFormat('l, d F Y');
                $waktu   = \Carbon\Carbon::parse($iv->scheduled_at)->format('H:i');
                $lokasi  = $iv->location ?: '-';
            }
        } elseif ($stage === 'assessment_invite') {
            // Assessment Staff = CBT online — ambil dari psikotest_sessions, bukan assessments table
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
            $mcu = $app->medicalCheckup;
            if ($mcu) {
                if ($mcu->scheduled_date) {
                    $tanggal = \Carbon\Carbon::parse($mcu->scheduled_date)->translatedFormat('l, d F Y');
                }
                $waktu  = '08:00 (datang dalam keadaan puasa min. 8 jam)';
                $klinik = $mcu->clinic_name ?: 'Klinik MCU';
                $alamat = $mcu->clinic_address ? ' — ' . $mcu->clinic_address : '';
                $lokasi = $klinik . $alamat;
            }
        } elseif ($stage === 'offering_invite') {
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
        }

        $vars = [
            '{nama}'       => $app->user->name ?? '-',
            '{posisi}'     => $app->job->title ?? '-',
            '{perusahaan}' => $app->job->company->name ?? '-',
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

        $cfg             = $this->passEmailDefaults($stage);
        $bodyResolved    = $this->resolvePlaceholders($body, $app, $stage);
        $subjectResolved = $this->resolvePlaceholders($subject, $app, $stage);

        // Send dengan 1× retry kalau gagal karena timeout/jaringan (umum di Gmail SMTP saat bulk)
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
                break; // sukses
            } catch (\Throwable $e) {
                $lastError = $e;
                $msg = strtolower($e->getMessage());
                $isTransient = str_contains($msg, 'timeout')
                    || str_contains($msg, 'connection could not be established')
                    || str_contains($msg, 'failed to respond')
                    || str_contains($msg, 'broken pipe')
                    || str_contains($msg, 'connection reset');
                if (! $isTransient || $attempt >= $maxAttempts) break;
                // Drop transport yg sudah corrupt agar retry buka koneksi SMTP fresh
                try { app('mail.manager')->forgetMailers(); } catch (\Throwable $ignore) {}
                usleep(800 * 1000);
            }
        }

        if ($lastError) {
            \Log::error('staff sendPassEmail gagal', ['stage' => $stage, 'app' => $app->id, 'msg' => $lastError->getMessage()]);
            return ['ok' => false, 'msg' => $this->friendlyMailError($lastError->getMessage())];
        }

        try {
            $sentAt = now();
            if ($stage === 'screening_passed') {
                $app->screenings()->latest()->first()?->update([
                    'pass_email_sent_at' => $sentAt,
                    'pass_email_sent_to' => $email,
                ]);
            } elseif ($stage === 'interview_hr_invite') {
                $app->interviews()->where('interview_type','hr')->latest()->first()?->update([
                    'invitation_sent_at' => $sentAt,
                    'invitation_sent_to' => $email,
                ]);
            } elseif ($stage === 'interview_user_invite') {
                $app->interviews()->where('interview_type','user')->latest()->first()?->update([
                    'invitation_sent_at' => $sentAt,
                    'invitation_sent_to' => $email,
                ]);
            } elseif ($stage === 'assessment_invite') {
                // Assessment Staff sekarang pakai psikotest_sessions (bukan assessments).
                // Update sesi terbaru yang masih aktif (pending/in_progress).
                $sess = $app->psikotestSessions()
                    ->whereIn('status', ['pending','in_progress'])
                    ->latest()->first();
                $sess?->update([
                    'invitation_sent_at' => $sentAt,
                    'invitation_sent_to' => $email,
                ]);
                // Backward compat: kalau masih ada record di tabel assessments, ikut update
                $app->assessments()->latest()->first()?->update([
                    'invitation_sent_at' => $sentAt,
                    'invitation_sent_to' => $email,
                ]);
            } elseif ($stage === 'mcu_invite') {
                $app->medicalCheckup?->update([
                    'email_sent'    => true,
                    'email_sent_at' => $sentAt,
                    'email_sent_to' => $email,
                ]);
            } elseif ($stage === 'offering_invite') {
                $app->hiring?->update([
                    'email_sent'         => true,
                    'invitation_sent_at' => $sentAt,
                    'invitation_sent_to' => $email,
                ]);
            }
            return ['ok' => true, 'msg' => $email];
        } catch (\Throwable $e) {
            \Log::error('staff sendPassEmail gagal', ['stage' => $stage, 'app' => $app->id, 'msg' => $e->getMessage()]);
            return ['ok' => false, 'msg' => $this->friendlyMailError($e->getMessage())];
        }
    }

    private const STAFF_VALID_STAGES = ['screening_passed', 'interview_hr_invite', 'interview_user_invite', 'assessment_invite', 'mcu_invite', 'offering_invite'];

    public function passEmailSingle(Request $request, string $stage, Application $application)
    {
        if (! in_array($stage, self::STAFF_VALID_STAGES)) {
            return back()->with('error', 'Tahap tidak valid.');
        }
        if (! $application->job || $application->job->position_type !== 'staff') {
            return back()->with('error', 'Kandidat bukan staff.');
        }
        $request->validate(['subject' => 'required|string', 'body' => 'required|string']);

        $r = $this->sendPassEmail($application, $stage, $request->subject, $request->body);
        return $r['ok']
            ? back()->with('success', "📧 Email terkirim ke {$r['msg']}")
            : back()->with('error', "❌ Gagal kirim email: {$r['msg']}");
    }

    public function passEmailBulk(Request $request, string $stage)
    {
        if (! in_array($stage, self::STAFF_VALID_STAGES)) {
            return back()->with('error', 'Tahap tidak valid.');
        }
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'subject'           => 'required|string',
            'body'              => 'required|string',
        ]);

        $apps = Application::with('job')->whereIn('id', $request->application_ids)->get();

        $sent = 0;
        $fails = [];
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'staff') continue;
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

    // ── 2. INTERVIEW HR & USER ────────────────────────────────────
    public function interviewIndex(\Illuminate\Http\Request $req)
    {
        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');
        $companyId  = $req->company_id;
        $categoryId = $req->category_id;

        // Interview yang dianggap "aktif" — cancelled tidak ikut, supaya
        // kandidat dengan HR/User interview cancelled tetap muncul di "Siap"
        // untuk di-jadwalkan ulang.
        $ivActiveStatuses = ['scheduled','completed','rescheduled'];

        $readyHR  = $this->staffQuery()->where('status','screening_passed')
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','hr')->whereIn('status', $ivActiveStatuses)
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // Hanya tampilkan interview HR yang BELUM selesai (status=scheduled, belum ada result)
        $scheduledHR = $this->staffQuery()
            ->where('status','interview_hr')
            ->whereHas('interviews', fn($q) => $q->where('interview_type','hr')
                ->where('status','scheduled')
                ->whereDoesntHave('results'))
            ->with(['interviews'=>fn($q)=>$q->where('interview_type','hr')->with('results')])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $readyUser = $this->staffQuery()->where('status','interview_hr_passed')
            ->whereDoesntHave('interviews', fn($q) =>
                $q->where('interview_type','user')->whereIn('status', $ivActiveStatuses)
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // Hanya tampilkan interview User yang BELUM selesai
        $scheduledUser = $this->staffQuery()
            ->where('status','interview_user')
            ->whereHas('interviews', fn($q) => $q->where('interview_type','user')
                ->where('status','scheduled')
                ->whereDoesntHave('results'))
            ->with(['interviews'=>fn($q)=>$q->where('interview_type','user')->with('results')])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $allReady = $readyHR->merge($readyUser)->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company']);
        $reviewData = $this->buildReviewData($allReady);

        // History LULUS: kandidat yang interview-nya completed + lulus (semua tahap setelah HR/User passed)
        $history = $this->staffQuery()->with(['user','job.company','interviews.results'])
            ->whereHas('interviews', fn($q) => $q->where('status','completed')
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
                ->whereHas('results', fn($r) => $r->where('recommendation','pass')))
            ->whereIn('status',['interview_hr_passed','interview_user_passed','assessment','assessment_passed','staff_medical','staff_medical_passed','offering','offering_accepted','staff_contract','hired'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();
        // History TIDAK LULUS: rejected DAN punya interview HR/User yang completed dengan rekomendasi fail
        $historyFail = $this->staffQuery()->with(['user','job.company','interviews.results'])
            ->where('status','rejected')
            ->whereHas('interviews', fn($q) => $q->where('status','completed')
                ->whereIn('interview_type', ['hr','user'])
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
                ->whereHas('results', fn($r) => $r->where('recommendation','fail')))
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $companies = \App\Models\Company::where('is_active',true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['screening_passed','interview_hr','interview_hr_passed','interview_user'], $companyId);
        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $readyHR->count() + $readyUser->count()],
            ['Terjadwal',    'bi-calendar-check',    '#DBEAFE', '#2563EB', $scheduledHR->count() + $scheduledUser->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $historyFail->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $readyHR->count() + $readyUser->count() + $scheduledHR->count() + $scheduledUser->count()],
        ];
        return view('hrd.staff.2-interview', compact('readyHR','scheduledHR','readyUser','scheduledUser','reviewData','history','historyFail','dateFrom','dateTo','companies','categories','categoryCounts','stats'));
    }

    public function interviewSchedule(Request $request)
    {
        $request->validate(['application_id'=>'required|exists:applications,id','type'=>'required|in:hr,user','scheduled_at'=>'required|date','location'=>'nullable|string','notes'=>'nullable|string']);
        $app = Application::findOrFail($request->application_id);
        Interview::create([
            'application_id' => $app->id,
            'interview_type' => $request->type,
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
        ]);
        $label = $request->type === 'hr' ? 'HR' : 'User';
        $app->updateStatus($request->type === 'hr' ? 'interview_hr' : 'interview_user', "Dijadwalkan Interview {$label} Staff");
        return back()->with('success',"Interview {$label} berhasil dijadwalkan.");
    }

    public function interviewResult(Request $request, Interview $interview)
    {
        $request->validate(['recommendation'=>'required|in:pass,fail','notes'=>'nullable|string']);
        $interview->results()->create(['interviewer_id'=>auth()->id(),'recommendation'=>$request->recommendation,'notes'=>$request->notes]);
        $interview->update(['status'=>'completed']);
        if ($request->recommendation === 'pass') {
            $next = $interview->interview_type === 'hr' ? 'interview_hr_passed' : 'assessment';
            $label = $interview->interview_type === 'hr' ? 'Lulus Interview HR Staff' : 'Lulus Interview User Staff — siap Assessment';
            $interview->application->updateStatus($next, $label);
        } else {
            $interview->application->updateStatus('rejected','Tidak lulus interview staff');
        }
        return back()->with('success','Hasil interview disimpan.');
    }

    /**
     * Bulk schedule interview HR/User — satu jadwal & lokasi untuk banyak kandidat.
     */
    public function interviewBulkSchedule(Request $request, string $type)
    {
        if (! in_array($type, ['hr','user'])) {
            return back()->with('error','Tipe interview tidak valid.');
        }
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'scheduled_at'      => 'required|date|after:now',
            'location'          => 'nullable|string',
            'notes'             => 'nullable|string',
        ]);

        $eligibleStatus = $type === 'hr' ? 'screening_passed' : 'interview_hr_passed';
        $count = DB::transaction(function () use ($request, $type, $eligibleStatus) {
            $apps = Application::with('job')
                ->whereIn('id', $request->application_ids)
                ->where('status', $eligibleStatus)
                ->lockForUpdate()
                ->get();

            $n = 0;
            foreach ($apps as $app) {
                if (! $app->job || $app->job->position_type !== 'staff') continue;
                if ($app->interviews()->where('interview_type',$type)->where('status','!=','cancelled')->exists()) continue;

                Interview::create([
                    'application_id' => $app->id,
                    'interview_type' => $type,
                    'scheduled_at'   => $request->scheduled_at,
                    'location'       => $request->location,
                    'notes'          => $request->notes,
                    'status'         => 'scheduled',
                ]);
                $label = $type === 'hr' ? 'HR' : 'User';
                $app->updateStatus($type === 'hr' ? 'interview_hr' : 'interview_user',
                    "Interview {$label} Staff dijadwalkan (kumpulan)");
                $n++;
            }
            return $n;
        });

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan.');
        }
        $label = $type === 'hr' ? 'Interview HR' : 'Interview User';
        return back()->with('success', "🗓️ {$count} kandidat dijadwalkan {$label} pada " . \Carbon\Carbon::parse($request->scheduled_at)->format('d M Y, H:i'));
    }

    /**
     * Bulk input hasil interview — satu rekomendasi untuk banyak interview sekaligus.
     */
    public function interviewBulkResult(Request $request, string $type)
    {
        if (! in_array($type, ['hr','user'])) {
            return back()->with('error','Tipe interview tidak valid.');
        }
        $request->validate([
            'interview_ids'   => 'required|array|min:1|max:200',
            'interview_ids.*' => 'integer|exists:interviews,id',
            'recommendation'  => 'required|in:pass,fail',
            'notes'           => 'nullable|string',
        ]);

        $interviews = Interview::with('application.job')
            ->whereIn('id', $request->interview_ids)
            ->where('interview_type', $type)
            ->get();

        $count = 0;
        foreach ($interviews as $itv) {
            if (! $itv->application || ! $itv->application->job || $itv->application->job->position_type !== 'staff') continue;
            if ($itv->results()->exists()) continue;

            $itv->results()->create([
                'interviewer_id' => auth()->id(),
                'recommendation' => $request->recommendation,
                'notes'          => $request->notes,
            ]);
            $itv->update(['status' => 'completed']);

            if ($request->recommendation === 'pass') {
                $next  = $type === 'hr' ? 'interview_hr_passed' : 'assessment';
                $label = $type === 'hr' ? 'Lulus Interview HR Staff (kumpulan)' : 'Lulus Interview User Staff (kumpulan) — siap Assessment';
                $itv->application->updateStatus($next, $label);
            } else {
                $itv->application->updateStatus('rejected', 'Tidak lulus Interview ' . ($type === 'hr' ? 'HR' : 'User') . ' Staff (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }
        $resultLabel = $request->recommendation === 'pass' ? '✅ LULUS' : '❌ TIDAK LULUS';
        $stageLabel  = $type === 'hr' ? 'Interview HR' : 'Interview User';
        return back()->with('success', "📝 Hasil {$stageLabel} kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    // ── 3. ASSESSMENT ─────────────────────────────────────────────
    // Refactored — pakai psikotest_packages + psikotest_sessions (CBT online).
    // Hasil auto-graded saat kandidat submit jawaban.
    public function assessmentIndex(\Illuminate\Http\Request $req)
    {
        $companyId  = $req->company_id;
        $categoryId = $req->category_id;

        // Sesi "in-flight" — pending/in_progress ATAU completed tapi belum di-release.
        // Kandidat dengan sesi seperti ini ada di "Assessment Berjalan", JANGAN
        // tampil lagi di "Siap Dijadwalkan". Closure dibungkus where(...) supaya
        // OR di dalamnya tidak break out dari constraint relasi (Laravel quirk).
        $inFlight = function($q) {
            $q->where(function($qq) {
                $qq->whereIn('status', ['pending','in_progress'])
                   ->orWhere(function($q2) {
                       $q2->where('status','completed')->whereNull('result_released_at');
                   });
            });
        };

        // Siap di-assign — status='assessment' AND tidak punya session in-flight
        $ready = $this->staffQuery()->where('status','assessment')
            ->whereDoesntHave('psikotestSessions', $inFlight)
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // ── Sedang berjalan: pending/in_progress, ATAU completed tapi belum di-release ──
        // Setelah HRD klik Release (atau Tanpa Release), result_released_at terisi
        // → kandidat keluar dari ongoing dan masuk rekapan/history otomatis.
        $ongoing = $this->staffQuery()
            ->whereHas('psikotestSessions', $inFlight)
            ->with(['psikotestSessions' => function($q) use ($inFlight) {
                $inFlight($q);
                $q->with('package')->latest();
            }])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $reviewData = $this->buildReviewData($ready->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company']));
        $companies = \App\Models\Company::where('is_active',true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['assessment'], $companyId);

        // Paket yang relevant utk staff (position_type=staff atau both)
        $packages = \App\Models\PsikotestPackage::forPosition('staff')
            ->where('is_active', true)
            ->withCount('questions')
            ->orderBy('title')
            ->get();

        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');

        // History (rekapan) — hanya yang sudah di-release supaya tidak duplikasi dengan ongoing
        // History pakai statusLogs sebagai source-of-truth supaya skip (yang
        // mungkin tidak punya session) tetap masuk rekap. statusLogs di-eager
        // load supaya view bisa deteksi sumber (override/skip/normal).
        $history = $this->staffQuery()
            ->with(['user','job.company','psikotestSessions.package','statusLogs'])
            ->where('status','assessment_passed')
            ->whereHas('statusLogs', fn($q) => $q
                ->where('to_status', 'assessment_passed')
                ->whereBetween('created_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59']))
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $historyFail = $this->staffQuery()
            ->with(['user','job.company','psikotestSessions.package','statusLogs'])
            ->where('status','rejected')
            ->whereHas('statusLogs', fn($q) => $q
                ->where('from_status', 'assessment')
                ->where('to_status', 'rejected')
                ->whereBetween('created_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59']))
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $stats = [
            ['Siap Jadwal',  'bi-person-plus',       '#FEF3C7', '#D97706', $ready->count()],
            ['Berjalan',     'bi-hourglass-split',   '#DBEAFE', '#2563EB', $ongoing->count()],
            ['Lulus',        'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Gagal',        'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $historyFail->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $ready->count() + $ongoing->count()],
        ];
        return view('hrd.staff.3-assessment', compact('ready','ongoing','reviewData','companies','categories','categoryCounts','packages','history','historyFail','dateFrom','dateTo','stats'));
    }

    /**
     * Assign assessment ke 1 kandidat — pilih paket + deadline.
     * Membuat psikotest_session, kandidat akan kerjakan via /applicant/psikotest/{session}.
     */
    public function assessmentSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'package_id'     => 'required|exists:psikotest_packages,id',
            'expires_at'     => 'required|date|after:now',
            'notes'          => 'nullable|string',
        ]);

        $app = Application::with('job')->findOrFail($request->application_id);
        if (! $app->job || $app->job->position_type !== 'staff') {
            return back()->with('error','Kandidat bukan staff.');
        }
        if ($app->psikotestSessions()->whereIn('status',['pending','in_progress'])->exists()) {
            return back()->with('error','Kandidat sudah punya sesi assessment aktif.');
        }

        \App\Models\PsikotestSession::create([
            'application_id' => $app->id,
            'package_id'     => $request->package_id,
            'expires_at'     => $request->expires_at,
            'status'         => 'pending',
            'assigned_by'    => auth()->id(),
        ]);

        $app->updateStatus('assessment','Assessment Staff diberikan — menunggu pengerjaan');
        return back()->with('success','✅ Assessment berhasil di-assign — kandidat dapat mengerjakan via portal.');
    }

    /**
     * Bulk assign assessment — paket & deadline sama untuk banyak kandidat.
     */
    public function assessmentBulkSchedule(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'package_id'        => 'required|exists:psikotest_packages,id',
            'expires_at'        => 'required|date|after:now',
            'notes'             => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status','assessment')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'staff') continue;
            if ($app->psikotestSessions()->whereIn('status',['pending','in_progress'])->exists()) continue;

            \App\Models\PsikotestSession::create([
                'application_id' => $app->id,
                'package_id'     => $request->package_id,
                'expires_at'     => $request->expires_at,
                'status'         => 'pending',
                'assigned_by'    => auth()->id(),
            ]);
            $app->updateStatus('assessment','Assessment Staff diberikan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil di-assign assessment.');
        }
        $pkg = \App\Models\PsikotestPackage::find($request->package_id);
        return back()->with('success', "📋 {$count} kandidat di-assign Assessment paket '{$pkg->title}' (deadline: " . \Carbon\Carbon::parse($request->expires_at)->format('d M Y H:i') . ")");
    }

    /**
     * Skip Assessment — manual override oleh HR (mis. paket pegang batal).
     * Hasil yang sebenarnya diisi oleh sistem auto-grade saat kandidat submit jawaban.
     */
    public function assessmentResult(Request $request, \App\Models\PsikotestSession $session)
    {
        if (! $session->application?->job || $session->application->job->position_type !== 'staff') {
            return back()->with('error','Sesi assessment ini bukan untuk staff.');
        }
        $request->validate([
            'result' => 'required|in:passed,failed',
            'notes'  => 'nullable|string',
        ]);
        $resultMap = ['passed' => 'pass', 'failed' => 'fail'];
        $session->update([
            'status' => 'completed',
            'completed_at' => $session->completed_at ?? now(),
            'result' => $resultMap[$request->result],
            'notes'  => $request->notes,
            // Override = set result + release langsung (silent, tanpa email)
            // supaya kandidat pindah ke rekapan, tidak nyangkut di "Assessment Berjalan".
            'result_released_at' => $session->result_released_at ?? now(),
            'released_by'        => $session->released_by ?? auth()->id(),
        ]);
        if ($request->result === 'passed') {
            $session->application->updateStatus('assessment_passed','Lulus Assessment Staff (manual override)');
        } else {
            $session->application->updateStatus('rejected','Tidak lulus Assessment Staff (manual override)');
        }
        return back()->with('success','Hasil assessment disimpan & dipindah ke rekapan.');
    }

    /**
     * Bulk override hasil assessment — jarang dipakai (auto-grade sudah handle).
     * Berguna kalau HR mau force pass/fail banyak kandidat sekaligus.
     */
    public function assessmentBulkResult(Request $request)
    {
        $request->validate([
            'session_ids'   => 'required|array|min:1|max:200',
            'session_ids.*' => 'integer|exists:psikotest_sessions,id',
            'result'        => 'required|in:passed,failed',
            'notes'         => 'nullable|string',
        ]);

        $sessions = \App\Models\PsikotestSession::with('application.job')
            ->whereIn('id', $request->session_ids)
            ->get();

        $count = 0;
        $resultMap = ['passed' => 'pass', 'failed' => 'fail'];
        foreach ($sessions as $s) {
            if (! $s->application?->job || $s->application->job->position_type !== 'staff') continue;
            $s->update([
                'status' => 'completed',
                'completed_at' => $s->completed_at ?? now(),
                'result' => $resultMap[$request->result],
                'notes'  => $request->notes,
                // Override = set result + release langsung (silent, tanpa email)
                'result_released_at' => $s->result_released_at ?? now(),
                'released_by'        => $s->released_by ?? auth()->id(),
            ]);
            if ($request->result === 'passed') {
                $s->application->updateStatus('assessment_passed','Lulus Assessment Staff (bulk manual)');
            } else {
                $s->application->updateStatus('rejected','Tidak lulus Assessment Staff (bulk manual)');
            }
            $count++;
        }
        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }
        $resultLabel = $request->result === 'passed' ? '✅ LULUS → MCU' : '❌ TIDAK LULUS';
        return back()->with('success', "📝 Hasil Assessment kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    /**
     * Release hasil assessment ke kandidat — update status app + kirim email berisi hasil.
     * Idempotent: kalau sudah di-release, skip.
     */
    public function assessmentReleaseResult(Request $request, \App\Models\PsikotestSession $session)
    {
        if (! $session->application?->job || $session->application->job->position_type !== 'staff') {
            return back()->with('error','Sesi assessment ini bukan untuk staff.');
        }
        if ($session->status !== 'completed') {
            return back()->with('error','Sesi belum selesai dikerjakan kandidat.');
        }
        if ($session->result_released_at) {
            return back()->with('error','Hasil sudah di-release sebelumnya.');
        }

        // Update status applikasi sesuai hasil auto-grade (atau override yg sudah di-set HRD)
        $score        = $session->score ?? 0;
        $passingScore = $session->package?->passing_score ?? 60;
        $resultLabel  = $session->result === 'pass' ? 'LULUS' : 'TIDAK LULUS';

        if ($session->result === 'pass') {
            $session->application->updateStatus('assessment_passed', "Lulus Assessment Staff — skor {$score}%");
        } else {
            $session->application->updateStatus('rejected', "Tidak lulus Assessment Staff — skor {$score}% (min. {$passingScore}%)");
        }

        $session->update([
            'result_released_at' => now(),
            'released_by' => auth()->id(),
        ]);

        // Tidak kirim email — kandidat lihat hasil di portal /applicant/dashboard.
        return back()->with('success', "✅ Hasil di-release ({$resultLabel}, skor {$score}%) — kandidat dapat melihat di portal.");
    }

    /**
     * Bulk release hasil assessment.
     */
    public function assessmentBulkReleaseResult(Request $request)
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

        $count = 0;
        foreach ($sessions as $session) {
            if (! $session->application?->job || $session->application->job->position_type !== 'staff') continue;
            $score = $session->score ?? 0;
            if ($session->result === 'pass') {
                $session->application->updateStatus('assessment_passed', "Lulus Assessment Staff — skor {$score}% (bulk release)");
            } else {
                $session->application->updateStatus('rejected', "Tidak lulus Assessment Staff — skor {$score}% (bulk release)");
            }
            $session->update(['result_released_at' => now(), 'released_by' => auth()->id()]);
            $count++;
            // Tidak kirim email — kandidat lihat hasil di portal.
        }

        if ($count === 0) {
            return back()->with('error','Tidak ada sesi yang bisa di-release (cek status & apakah belum di-release).');
        }
        return back()->with('success', "✅ {$count} hasil di-release — kandidat dapat melihat di portal.");
    }

    /**
     * Bulk release SILENT — pindahkan ke rekapan tanpa kirim email ke kandidat.
     * Berguna kalau HRD sudah inform manual lewat WA/telpon.
     */
    public function assessmentBulkReleaseSilent(Request $request)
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

        $count = 0;
        \Illuminate\Support\Facades\DB::transaction(function () use ($sessions, &$count) {
            foreach ($sessions as $session) {
                if (! $session->application?->job || $session->application->job->position_type !== 'staff') continue;
                $score = $session->score ?? 0;
                if ($session->result === 'pass') {
                    $session->application->updateStatus('assessment_passed', "Lulus Assessment Staff — skor {$score}% (release tanpa email)");
                } else {
                    $session->application->updateStatus('rejected', "Tidak lulus Assessment Staff — skor {$score}% (release tanpa email)");
                }
                $session->update(['result_released_at' => now(), 'released_by' => auth()->id()]);
                $count++;
            }
        });

        if ($count === 0) {
            return back()->with('error','Tidak ada sesi yang bisa di-release.');
        }
        return back()->with('success', "✅ {$count} hasil dipindah ke rekapan (tanpa kirim email).");
    }

    /**
     * Kirim email hasil (assessment / psikotest).
     */
    private function sendResultEmail(\App\Models\PsikotestSession $session): array
    {
        $this->applyMailConfigOnce();

        $app = $session->application;
        $email = $app->user->email;
        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'msg' => 'Email tidak valid'];
        }

        $score    = $session->score ?? 0;
        $isPass   = $session->result === 'pass';
        $isStaff  = $app->job?->position_type === 'staff';
        $stage    = $isStaff ? 'Assessment' : 'Psikotest';
        $tplEvent = $isStaff ? 'st_assessment_result' : 'ns_psikotest_result';
        $template = WaNotificationTemplate::where('event', $tplEvent)->first();
        $body     = $template?->body ?: "Halo {nama},\n\nHasil *{stagename}* untuk *{posisi}* di *{perusahaan}*:\n\nSkor: *{skor}%*\nStatus: *{hasil}*\n\n{nextstep}";

        $nextStep = $isPass
            ? ($isStaff ? 'Anda akan dijadwalkan untuk tahap berikutnya (Medical Check Up).' : 'Anda akan dijadwalkan untuk tahap berikutnya.')
            : 'Terima kasih atas partisipasi Anda. Tetap semangat untuk kesempatan berikutnya!';

        $vars = [
            '{nama}'       => $app->user->name ?? '-',
            '{posisi}'     => $app->job->title ?? '-',
            '{perusahaan}' => $app->job->company->name ?? '-',
            '{stagename}'  => $stage,
            '{skor}'       => $score,
            '{hasil}'      => $isPass ? 'LULUS ✓' : 'TIDAK LULUS ✗',
            '{nextstep}'   => $nextStep,
        ];
        $resolved = strtr($body, $vars);
        $subject  = "📊 Hasil {$stage} — {$app->job->company->name}";

        try {
            Mail::to($email)->send(new StagePassedNotification(
                application: $app->load(['user','job.company','job.department']),
                stageLabel:  "Hasil {$stage}",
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
            \Log::error('sendResultEmail gagal', ['session' => $session->id, 'msg' => $e->getMessage()]);
            return ['ok' => false, 'msg' => $this->friendlyMailError($e->getMessage())];
        }
    }

    // ── 4. MCU STAFF ──────────────────────────────────────────────
    public function medicalIndex(Request $req)
    {
        $companyId  = $req->company_id;
        $categoryId = $req->category_id;

        $ready = $this->staffQuery()->where('status','assessment_passed')
            ->whereDoesntHave('medicalCheckup')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // Hanya MCU yang belum di-input hasilnya (result masih 'pending').
        // Setelah HRD input result fit/fit_with_notes/unfit → otomatis pindah ke history.
        $scheduled = $this->staffQuery()
            ->whereHas('medicalCheckup', fn($q) => $q->where('result', 'pending'))
            ->with(['medicalCheckup'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $reviewData = $this->buildReviewData($ready->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company']));
        $companies = \App\Models\Company::where('is_active',true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['assessment_passed','staff_medical'], $companyId);

        // Stats - hanya untuk aplikasi staff
        $staffAppIds = $this->staffQuery()->pluck('id');
        $stats = [
            ['Terjadwal',     'bi-calendar-check',  '#DBEAFE', '#2563EB', \App\Models\MedicalCheckup::whereIn('application_id',$staffAppIds)->where('status','scheduled')->count()],
            ['Sedang Proses', 'bi-hourglass-split', '#FEF3C7', '#D97706', \App\Models\MedicalCheckup::whereIn('application_id',$staffAppIds)->where('status','in_progress')->count()],
            ['Selesai',       'bi-check-circle',    '#D1FAE5', '#059669', \App\Models\MedicalCheckup::whereIn('application_id',$staffAppIds)->where('status','completed')->count()],
            ['Hasil Fit',     'bi-heart-pulse',     '#ECFDF5', '#065F46', \App\Models\MedicalCheckup::whereIn('application_id',$staffAppIds)->whereIn('result',['fit','fit_with_notes'])->count()],
            ['Hasil Unfit',   'bi-x-circle',        '#FEE2E2', '#DC2626', \App\Models\MedicalCheckup::whereIn('application_id',$staffAppIds)->where('result','unfit')->count()],
        ];

        // History MCU — filter tanggal
        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');

        $history = $this->staffQuery()
            ->with(['user', 'job.company', 'medicalCheckup'])
            ->whereHas('medicalCheckup', fn($q) => $q
                ->whereIn('result', ['fit', 'fit_with_notes'])
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $historyFail = $this->staffQuery()
            ->with(['user', 'job.company', 'medicalCheckup'])
            ->whereHas('medicalCheckup', fn($q) => $q
                ->where('result', 'unfit')
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // Master Klinik aktif — dipakai di modal jadwal MCU (single & bulk)
        $clinics = \App\Models\Clinic::active()
            ->orderBy('name')->get(['id','code','name','address','city','phone']);

        return view('hrd.staff.4-medical', compact(
            'ready', 'scheduled', 'reviewData', 'companies', 'categories', 'categoryCounts', 'stats', 'clinics',
            'history', 'historyFail', 'dateFrom', 'dateTo'
        ));
    }

    public function medicalSchedule(Request $request)
    {
        $request->validate([
            'application_id'  => 'required|exists:applications,id',
            'scheduled_date'  => 'required|date|after_or_equal:today',
            'clinic_id'       => 'nullable|exists:clinics,id',
            'clinic_name'     => 'required_without:clinic_id|nullable|string',
            'clinic_address'  => 'nullable|string',
            'clinic_phone'    => 'nullable|string',
            'candidate_notes' => 'nullable|string',
        ]);

        // Snapshot dari master kalau clinic_id ada — biar konsisten meski master di-update nanti
        $clinic        = $request->clinic_id ? \App\Models\Clinic::find($request->clinic_id) : null;
        $clinicId      = $clinic?->id;
        $clinicName    = $clinic ? $clinic->name : $request->clinic_name;
        $clinicAddress = $clinic ? $clinic->address : $request->clinic_address;
        $clinicPhone   = $clinic ? $clinic->phone : $request->clinic_phone;

        $app = Application::findOrFail($request->application_id);
        MedicalCheckup::create([
            'application_id'  => $app->id,
            'scheduled_by'    => auth()->id(),
            'clinic_id'       => $clinicId,
            'scheduled_date'  => $request->scheduled_date,
            'clinic_name'     => $clinicName,
            'clinic_address'  => $clinicAddress,
            'clinic_phone'    => $clinicPhone,
            'candidate_notes' => $request->candidate_notes,
            'status'          => 'scheduled',
        ]);
        $app->updateStatus('staff_medical', 'MCU Staff dijadwalkan');
        return back()->with('success', 'MCU Staff berhasil dijadwalkan di ' . $clinicName . '.');
    }

    public function medicalResult(Request $request, MedicalCheckup $mcu)
    {
        $request->validate(['result'=>'required|in:fit,fit_with_notes,unfit','result_notes'=>'nullable|string']);
        $mcu->update(['result'=>$request->result,'result_notes'=>$request->result_notes,'status'=>'completed']);
        if (in_array($request->result,['fit','fit_with_notes']))
            $mcu->application->updateStatus('staff_medical_passed','Lulus MCU Staff');
        else
            $mcu->application->updateStatus('rejected','Tidak lulus MCU Staff');
        return back()->with('success','Hasil MCU Staff disimpan.');
    }

    public function medicalLetter(Application $application)
    {
        $application->load(['user.profile','job.company','medicalCheckup']);
        $companyModel = $application->job?->company;
        $company = $companyModel ? $companyModel->forLetter() : ['name'=>'PT Bonecom Tricom','address'=>'-','city'=>'','phone'=>'-','email'=>'-','logo'=>null,'code'=>'BTC','hrd_name'=>'HRD','hrd_title'=>'HR Department','hrd_signature'=>null,'surat_prefix'=>'BTC','mcu_clinic_name'=>null,'mcu_clinic_address'=>null,'mcu_clinic_phone'=>null];
        $user = $application->user; $profile = $user->profile; $job = $application->job; $mcu = $application->medicalCheckup;
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $prefix = $company['surat_prefix'] ?? $company['code'];
        $nomor_surat = str_pad($application->id,3,'0',STR_PAD_LEFT).'/HRD-'.$prefix.'/SK/'.$bulanRomawi.'/'.date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');
        if ($mcu && !$mcu->clinic_name && $company['mcu_clinic_name']) {
            $mcu->clinic_name = $company['mcu_clinic_name'];
            $mcu->clinic_address = $company['mcu_clinic_address'];
            $mcu->clinic_phone = $company['mcu_clinic_phone'];
        }
        $filename = 'surat-mcu-staff-'.$application->user->name.'.pdf';
        $renderer = app(\App\Services\ReportTemplateRenderer::class);
        $companyId = optional($job->company ?? null)->id;
        if ($tpl = $renderer->findActive('mcu_letter', $companyId)) {
            return $renderer->toPdf($tpl, compact('application','company','nomor_surat','tanggal_surat','user','profile','job','mcu'))
                ->download($filename);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.surat-pengantar-mcu', compact('application','company','nomor_surat','tanggal_surat','user','profile','job','mcu'));
        $pdf->setPaper('A4','portrait');
        return $pdf->download($filename);
    }

    /**
     * Bulk schedule MCU — satu klinik & tanggal untuk banyak kandidat.
     */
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
            'candidate_notes'   => 'nullable|string',
        ]);

        // Kalau pilih dari master, snapshot data klinik agar tetap konsisten
        $clinic        = $request->clinic_id ? \App\Models\Clinic::find($request->clinic_id) : null;
        $clinicId      = $clinic?->id;
        $clinicName    = $clinic ? $clinic->name : $request->clinic_name;
        $clinicAddress = $clinic ? $clinic->address : $request->clinic_address;
        $clinicPhone   = $clinic ? $clinic->phone : $request->clinic_phone;

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'assessment_passed')
            ->get();

        $count = 0;
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'staff') continue;
            if ($app->medicalCheckup) continue;

            MedicalCheckup::create([
                'application_id'  => $app->id,
                'scheduled_by'    => auth()->id(),
                'clinic_id'       => $clinicId,
                'scheduled_date'  => $request->scheduled_date,
                'clinic_name'     => $clinicName,
                'clinic_address'  => $clinicAddress,
                'clinic_phone'    => $clinicPhone,
                'candidate_notes' => $request->candidate_notes,
                'status'          => 'scheduled',
            ]);
            $app->updateStatus('staff_medical', 'MCU Staff dijadwalkan (kumpulan)');
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada kandidat yang berhasil dijadwalkan MCU.');
        }
        return back()->with('success', "🏥 {$count} kandidat dijadwalkan MCU di {$clinicName} pada " . \Carbon\Carbon::parse($request->scheduled_date)->translatedFormat('d F Y'));
    }

    /**
     * Bulk input hasil MCU — satu hasil (fit/unfit/fit_with_notes) untuk banyak.
     */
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
            if (! $mcu->application || ! $mcu->application->job || $mcu->application->job->position_type !== 'staff') continue;
            if ($mcu->status === 'completed' && $mcu->result && $mcu->result !== 'pending') continue;

            $mcu->update([
                'result'       => $request->result,
                'result_notes' => $request->result_notes,
                'status'       => 'completed',
            ]);

            if ($request->result !== 'unfit') {
                $mcu->application->updateStatus('staff_medical_passed', 'Hasil MCU Staff: ' . $request->result . ' (kumpulan)');
            } else {
                $mcu->application->updateStatus('rejected', 'Tidak lulus MCU Staff — Unfit (kumpulan)');
            }
            $count++;
        }

        if ($count === 0) {
            return back()->with('error', 'Tidak ada hasil yang berhasil disimpan.');
        }
        $resultLabel = $request->result === 'fit' ? '✅ FIT' :
                       ($request->result === 'fit_with_notes' ? '⚠️ FIT DENGAN CATATAN' : '❌ UNFIT');
        return back()->with('success', "📝 Hasil MCU Staff kumpulan tersimpan — {$count} kandidat: {$resultLabel}");
    }

    // ── 5. OFFERING LETTER ────────────────────────────────────────
    public function offeringIndex(\Illuminate\Http\Request $req)
    {
        $companyId  = $req->company_id;
        $categoryId = $req->category_id;

        $ready = $this->staffQuery()->where('status','staff_medical_passed')
            ->whereDoesntHave('hiring')
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();
        // "Offering Letter Terbit" = hanya yang masih menunggu respon kandidat
        // (hiring.status='pending'). Begitu accepted/rejected → otomatis pindah ke history.
        $processed = $this->staffQuery()
            ->where('status','offering')
            ->whereHas('hiring', fn($q) => $q->where('status','pending'))
            ->with(['hiring'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();
        $reviewData = $this->buildReviewData($ready->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company']));
        $companies = \App\Models\Company::where('is_active',true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['staff_medical_passed','offering'], $companyId);

        // Filter bulan berjalan (default: bulan ini)
        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');

        // History: offering diterima
        $history = $this->staffQuery()
            ->with(['user', 'job.company', 'hiring'])
            ->whereHas('hiring', fn($q) => $q
                ->where('status', 'accepted')
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        // History: offering ditolak
        $historyFail = $this->staffQuery()
            ->with(['user', 'job.company', 'hiring'])
            ->whereHas('hiring', fn($q) => $q
                ->where('status', 'rejected')
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $stats = [
            ['Siap Terbit',  'bi-file-earmark-plus', '#FEF3C7', '#D97706', $ready->count()],
            ['Pending',      'bi-hourglass-split',   '#DBEAFE', '#2563EB', $processed->count()],
            ['Diterima',     'bi-check-circle-fill', '#D1FAE5', '#059669', $history->count()],
            ['Ditolak',      'bi-x-circle-fill',     '#FEE2E2', '#DC2626', $historyFail->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $ready->count() + $processed->count()],
        ];
        return view('hrd.staff.5-offering', compact(
            'ready', 'processed', 'reviewData', 'companies', 'categories', 'categoryCounts',
            'history', 'historyFail', 'dateFrom', 'dateTo', 'stats'
        ));
    }

    public function offeringIssue(Request $request)
    {
        $request->validate(['application_id'=>'required|exists:applications,id','offered_salary'=>'required|numeric','offering_date'=>'required|date','offering_expires'=>'required|date|after:offering_date','position'=>'required|string','offering_notes'=>'nullable|string']);
        $app = Application::findOrFail($request->application_id);
        Hiring::updateOrCreate(['application_id'=>$app->id],[
            'hired_by'        => auth()->id(),
            'offered_salary'  => $request->offered_salary,
            'offering_date'   => $request->offering_date,
            'offering_expires'=> $request->offering_expires,
            'position'        => $request->position,
            'offering_notes'  => $request->offering_notes,
            'status'          => 'pending',
            'position_type'   => 'staff',
        ]);
        $app->updateStatus('offering','Offering Letter dikirim');
        return back()->with('success','Offering Letter berhasil diterbitkan.');
    }

    /**
     * Bulk issue offering letter — gaji per kandidat diambil otomatis dari
     * job_positions.salary_max (fallback ke salary_min). Tanggal & catatan
     * tetap sama untuk semua kandidat.
     */
    public function offeringBulkIssue(Request $request)
    {
        $request->validate([
            'application_ids'   => 'required|array|min:1|max:200',
            'application_ids.*' => 'integer|exists:applications,id',
            'offering_date'     => 'required|date',
            'offering_expires'  => 'required|date|after:offering_date',
            'offering_notes'    => 'nullable|string',
        ]);

        $apps = Application::with('job')
            ->whereIn('id', $request->application_ids)
            ->where('status', 'staff_medical_passed')
            ->get();

        $count = 0;
        $skippedNoSalary = []; // kandidat dengan posisi yg tidak punya salary range
        foreach ($apps as $app) {
            if (! $app->job || $app->job->position_type !== 'staff') continue;
            if ($app->hiring) continue;

            // Gaji per posisi: prefer salary_max, fallback ke salary_min
            $salary = $app->job->salary_max ?? $app->job->salary_min;
            if (! $salary || $salary <= 0) {
                $skippedNoSalary[] = $app->user->name . ' (' . ($app->job->title ?? '-') . ')';
                continue;
            }

            Hiring::updateOrCreate(['application_id' => $app->id], [
                'hired_by'         => auth()->id(),
                'offered_salary'   => $salary,
                'offering_date'    => $request->offering_date,
                'offering_expires' => $request->offering_expires,
                'position'         => $app->job->title ?? '-',
                'offering_notes'   => $request->offering_notes,
                'status'           => 'pending',
                'position_type'    => 'staff',
            ]);
            $app->updateStatus('offering', 'Offering Letter diterbitkan (kumpulan) — gaji Rp ' . number_format($salary, 0, ',', '.'));
            $count++;
        }

        if ($count === 0) {
            $err = 'Tidak ada kandidat yang berhasil di-issue offering.';
            if ($skippedNoSalary) $err .= ' Posisi belum punya salary range: ' . implode(', ', array_slice($skippedNoSalary, 0, 3));
            return back()->with('error', $err);
        }
        $msg = "📄 {$count} kandidat di-issue offering letter — gaji per posisi.";
        if ($skippedNoSalary) {
            $msg .= ' ⚠️ Skip ' . count($skippedNoSalary) . ' kandidat (posisi belum set salary): ' . implode(', ', array_slice($skippedNoSalary, 0, 3));
        }
        return back()->with('success', $msg);
    }

    public function offeringEdit(Hiring $hiring)
    {
        // Tidak boleh diedit jika sudah dikonfirmasi kandidat
        if ($hiring->status !== 'pending') {
            return redirect()->route('hrd.staff.offering')
                ->with('error', 'Offering yang sudah dikonfirmasi kandidat tidak dapat diubah.');
        }

        $hiring->load(['application.user.profile', 'application.job.company']);
        $application = $hiring->application;
        $user        = $application->user;
        $job         = $application->job;
        $company     = $job?->company?->forLetter() ?? [
            'name'=>'PT Bonecom Tricom','code'=>'BTC','address'=>'-','city'=>'',
            'phone'=>'-','email'=>'-','logo'=>null,'hrd_name'=>'HRD',
            'hrd_title'=>'HR Department','hrd_signature'=>null,'surat_prefix'=>'BTC',
        ];
        return view('hrd.staff.offering-edit', compact('hiring','application','user','job','company'));
    }

    public function offeringUpdate(\Illuminate\Http\Request $request, Hiring $hiring)
    {
        // Tidak boleh diupdate jika sudah dikonfirmasi kandidat
        if ($hiring->status !== 'pending') {
            return redirect()->route('hrd.staff.offering')
                ->with('error', 'Offering yang sudah dikonfirmasi kandidat tidak dapat diubah.');
        }

        $request->validate([
            'position'        => 'required|string',
            'offered_salary'  => 'required|numeric',
            'offering_date'   => 'required|date',
            'offering_expires'=> 'required|date|after:offering_date',
            'offering_notes'  => 'nullable|string',
        ]);

        $hiring->update([
            'position'        => $request->position,
            'offered_salary'  => $request->offered_salary,
            'offering_date'   => $request->offering_date,
            'offering_expires'=> $request->offering_expires,
            'offering_notes'  => $request->offering_notes,
        ]);

        return redirect()->route('hrd.staff.offering')->with('success', 'Offering Letter berhasil diupdate.');
    }

    public function offeringResponse(Request $request, Hiring $hiring)
    {
        $request->validate(['response'=>'required|in:accepted,rejected']);
        $hiring->update(['status'=>$request->response]);
        if ($request->response === 'accepted')
            $hiring->application->updateStatus('offering_accepted','Kandidat menerima Offering Letter');
        else
            $hiring->application->updateStatus('rejected','Kandidat menolak Offering Letter');
        return back()->with('success','Respon offering disimpan.');
    }

    // ── Upload File Offering Letter ──────────────────────────────
    public function offeringUploadFile(\Illuminate\Http\Request $request, Hiring $hiring)
    {
        $request->validate([
            'offering_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Hapus file lama jika ada
        if ($hiring->offering_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($hiring->offering_file)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($hiring->offering_file);
        }

        $file     = $request->file('offering_file');
        $fileName = $file->getClientOriginalName();
        $path     = $file->store('offering-letters', 'public');

        $hiring->update([
            'offering_file'      => $path,
            'offering_file_name' => $fileName,
        ]);

        return back()->with('success', 'File Offering Letter berhasil diupload.');
    }

    // ── Preview File Offering Letter (HRD & Pelamar) ─────────────
    public function offeringPreviewFile(Hiring $hiring, \Illuminate\Http\Request $request)
    {
        // Akses control: salah satu harus terpenuhi —
        // 1. Sudah login & user-nya pemilik application, ATAU pegawai HRD/admin.
        // 2. Punya token valid (untuk akses dari link email — kandidat belum login).
        $user = auth()->user();
        $isOwner = $user && $hiring->application?->user_id === $user->id;
        $isStaff = $user && in_array($user->role ?? '', ['admin','hrd']);
        $tokenOk = false;
        if ($t = $request->query('token')) {
            $stored = (string) ($hiring->offering_token ?? '');
            $tokenOk = $stored !== '' && hash_equals($stored, (string) $t)
                && $hiring->offering_token_expires_at
                && $hiring->offering_token_expires_at->isFuture();
        }
        if (! $isOwner && ! $isStaff && ! $tokenOk) {
            abort(403, 'Anda tidak punya akses ke offering letter ini.');
        }

        // Kalau HRD sudah upload file final, pakai itu.
        if ($hiring->offering_file) {
            $path = \Illuminate\Support\Facades\Storage::disk('public')->path($hiring->offering_file);
            if (file_exists($path)) {
                $mime = mime_content_type($path);
                return response()->file($path, [
                    'Content-Type'        => $mime,
                    'Content-Disposition' => 'inline; filename="' . ($hiring->offering_file_name ?? 'offering-letter.pdf') . '"',
                ]);
            }
        }

        // Fallback: generate on-the-fly dari template offering-letter.blade.php
        // (template yang sama dengan yang dipakai HRD — sudah ada kop, isi, TTD).
        $hiring->load(['application.user.profile','application.job.company']);
        $application = $hiring->application;
        if (!$application) abort(404, 'Data offering tidak lengkap.');

        $user    = $application->user;
        $profile = $user?->profile;
        $job     = $application->job;
        $company = $job?->company?->forLetter() ?? [
            'name'=>'PT Bonecom Tricom','code'=>'BTC','address'=>'-','city'=>'',
            'phone'=>'-','email'=>'-','logo'=>null,'hrd_name'=>'HRD',
            'hrd_title'=>'HR Department','hrd_signature'=>null,'surat_prefix'=>'BTC',
        ];
        $bulanRomawi   = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $prefix        = $company['surat_prefix'] ?? $company['code'] ?? 'BTC';
        $nomor_surat   = str_pad($application->id,3,'0',STR_PAD_LEFT) . '/HRD-' . $prefix . '/OL/' . $bulanRomawi . '/' . date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');
        $filename      = 'offering-letter-' . ($user->name ?? 'kandidat') . '.pdf';

        $renderer = app(\App\Services\ReportTemplateRenderer::class);
        $companyId = optional($job?->company)->id;
        if ($tpl = $renderer->findActive('offering_letter', $companyId)) {
            return $renderer->toPdf($tpl, compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'))
                ->stream($filename);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.offering-letter', compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'));
        $pdf->setPaper('A4','portrait');
        return $pdf->stream($filename);
    }

    /**
     * Pastikan hiring punya token offering yg valid (random + expiry).
     * Generate baru kalau belum ada atau sudah expired. Return token-nya.
     */
    public static function ensureOfferingToken(Hiring $hiring, int $daysValid = 14): string
    {
        if (!$hiring->offering_token
            || !$hiring->offering_token_expires_at
            || $hiring->offering_token_expires_at->isPast()) {
            $token = \Illuminate\Support\Str::random(64);
            $hiring->update([
                'offering_token'            => $token,
                'offering_token_expires_at' => now()->addDays($daysValid),
            ]);
            return $token;
        }
        return $hiring->offering_token;
    }

    public function offeringSendEmail(Hiring $hiring)
    {
        $hiring->load(['application.user', 'application.job.company']);
        $email = $hiring->application->user->email ?? null;

        if (!$email) {
            return back()->with('error', 'Kandidat tidak memiliki alamat email.');
        }

        // Pastikan token offering valid sebelum kirim email
        self::ensureOfferingToken($hiring);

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

    public function offeringUndangan(Hiring $hiring)
    {
        $hiring->load(['application.user.profile', 'application.job.company']);
        $application  = $hiring->application;
        $user         = $application->user;
        $profile      = $user->profile;
        $job          = $application->job;
        $company      = $job?->company?->forLetter() ?? [
            'name'=>'PT Bonecom Tricom','code'=>'BTC','address'=>'-','city'=>'',
            'phone'=>'-','email'=>'-','logo'=>null,'hrd_name'=>'HRD',
            'hrd_title'=>'HR Department','hrd_signature'=>null,'surat_prefix'=>'BTC',
        ];
        $bulanRomawi  = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $nomor_surat  = str_pad($application->id,3,'0',STR_PAD_LEFT).'/HRD-'.($company['surat_prefix']??$company['code']).'/OL/'.$bulanRomawi.'/'.date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');

        return view('hrd.staff.offering-undangan', compact(
            'hiring', 'application', 'company', 'user', 'profile', 'job',
            'nomor_surat', 'tanggal_surat'
        ));
    }

    public function offeringKirimUndangan(\Illuminate\Http\Request $request, Hiring $hiring)
    {
        $hiring->load(['application.user', 'application.job.company']);
        $email = $request->email ?: ($hiring->application->user->email ?? null);

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'Alamat email tidak valid.');
        }

        self::ensureOfferingToken($hiring);

        try {
            \Illuminate\Support\Facades\Mail::to($email)
                ->send(new \App\Mail\OfferingLetterSent($hiring));
            $hiring->update([
                'email_sent'         => true,
                'invitation_sent_at' => now(),
                'invitation_sent_to' => $email,
            ]);
            return redirect()->route('hrd.staff.offering')
                ->with('success', 'Offering Letter berhasil dikirim ke ' . $email . '.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim email: ' . $e->getMessage());
        }
    }

    public function offeringLetter(Application $application)
    {
        $application->load(['user.profile','job.company','hiring']);
        $company = $application->job?->company?->forLetter() ?? ['name'=>'PT Bonecom Tricom','code'=>'BTC','address'=>'-','city'=>'','phone'=>'-','email'=>'-','logo'=>null,'hrd_name'=>'HRD','hrd_title'=>'HR Department','hrd_signature'=>null,'surat_prefix'=>'BTC'];
        $user = $application->user; $profile = $user->profile; $job = $application->job; $hiring = $application->hiring;
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][date('n')-1];
        $nomor_surat = str_pad($application->id,3,'0',STR_PAD_LEFT).'/HRD-'.($company['surat_prefix']??$company['code']).'/OL/'.$bulanRomawi.'/'.date('Y');
        $tanggal_surat = \Carbon\Carbon::now()->translatedFormat('d F Y');
        $filename = 'offering-letter-'.$user->name.'.pdf';
        $renderer = app(\App\Services\ReportTemplateRenderer::class);
        $companyId = optional($job->company ?? null)->id;
        if ($tpl = $renderer->findActive('offering_letter', $companyId)) {
            return $renderer->toPdf($tpl, compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'))
                ->download($filename);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.offering-letter', compact('application','company','nomor_surat','tanggal_surat','user','profile','job','hiring'));
        $pdf->setPaper('A4','portrait');
        return $pdf->download($filename);
    }

    // ── Konfirmasi Offering dari Email (token-based, tanpa login) ──
    public function offeringConfirm(Hiring $hiring, string $response, \Illuminate\Http\Request $request)
    {
        if (!in_array($response, ['accepted', 'rejected'])) {
            abort(400);
        }

        // Validasi token: harus match kolom DB + belum expired (timing-safe compare)
        $stored = (string) ($hiring->offering_token ?? '');
        $given  = (string) ($request->token ?? '');
        $tokenValid = $stored !== ''
            && hash_equals($stored, $given)
            && $hiring->offering_token_expires_at
            && $hiring->offering_token_expires_at->isFuture();

        if (!$tokenValid) {
            return view('hrd.staff.offering-confirm', [
                'success' => false,
                'message' => 'Link konfirmasi tidak valid atau sudah kadaluarsa.',
            ]);
        }

        if ($hiring->status !== 'pending') {
            $label = $hiring->status === 'accepted' ? 'diterima' : 'ditolak';
            return view('hrd.staff.offering-confirm', [
                'success' => true,
                'already' => true,
                'message' => 'Offering ini sudah pernah ' . $label . '.',
                'status'  => $hiring->status,
            ]);
        }

        // Atomic: update + invalidate token sekali pakai
        \Illuminate\Support\Facades\DB::transaction(function () use ($hiring, $response) {
            $hiring->update([
                'status'                    => $response,
                'offering_token'            => null,
                'offering_token_expires_at' => null,
            ]);
            if ($response === 'accepted') {
                $hiring->application->updateStatus('offering_accepted', 'Kandidat menerima Offering Letter via email');
            } else {
                $hiring->application->updateStatus('rejected', 'Kandidat menolak Offering Letter via email');
            }
        });

        return view('hrd.staff.offering-confirm', [
            'success' => true,
            'already' => false,
            'message' => $response === 'accepted'
                ? 'Terima kasih! Anda telah menerima Offering Letter. Tim HRD akan segera menghubungi Anda.'
                : 'Anda telah menolak Offering Letter ini. Terima kasih atas waktu Anda.',
            'status'  => $response,
            'name'    => $hiring->application->user->name ?? '',
        ]);
    }

    // ── 6. PEMANGGILAN KONTRAK ────────────────────────────────────
    public function contractIndex(\Illuminate\Http\Request $req)
    {
        $companyId  = $req->company_id;
        $categoryId = $req->category_id;

        $ready = $this->staffQuery()->where('status','offering_accepted')
            ->with(['hiring'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();
        $processed = $this->staffQuery()->whereIn('status',['staff_contract','hired'])
            ->with(['hiring'])
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();
        $reviewData = $this->buildReviewData($ready->load(['user.profile','user.education','user.experiences','user.skills','user.documents','job.department','job.company']));
        $companies = \App\Models\Company::where('is_active',true)->get();
        $categories = \App\Models\JobCategory::whereIn('id',
            \App\Models\JobPosition::where('position_type','staff')->where('status','active')->pluck('category_id')
        )->orderBy('name')->get();
        $categoryCounts = $this->staffCategoryCounts(['offering_accepted','staff_contract','hired'], $companyId);

        $dateFrom = $req->date_from ?? now()->startOfMonth()->format('Y-m-d');
        $dateTo   = $req->date_to   ?? now()->format('Y-m-d');

        $history = $this->staffQuery()
            ->with(['user','job.company','hiring'])
            ->whereHas('hiring', fn($q) => $q
                ->where('status','accepted')
                ->whereNotNull('signed_at')
                ->whereBetween('signed_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $historyFail = $this->staffQuery()
            ->with(['user','job.company','hiring'])
            ->where('status','rejected')
            ->whereHas('hiring', fn($q) => $q
                ->whereNotNull('start_date')
                ->whereBetween('updated_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
            )
            ->when($companyId, fn($q) => $q->whereHas('job', fn($j) => $j->where('company_id', $companyId)))
            ->when($categoryId, fn($q) => $q->whereHas('job', fn($j) => $j->where('category_id', $categoryId)))
            ->latest()->get();

        $signedCount   = $processed->filter(fn($a) => !empty($a->hiring?->signed_at))->count();
        $unsignedCount = $processed->count() - $signedCount;
        $stats = [
            ['Siap Kontrak', 'bi-person-check',      '#FEF3C7', '#D97706', $ready->count()],
            ['Pending TTD',  'bi-hourglass-split',   '#FEE2E2', '#DC2626', $unsignedCount],
            ['Sudah TTD',    'bi-pen',               '#D1FAE5', '#059669', $signedCount],
            ['Hired',        'bi-person-badge-fill', '#DBEAFE', '#2563EB', $history->count()],
            ['Total Aktif',  'bi-collection',        '#EDE9FE', '#7C3AED', $ready->count() + $processed->count()],
        ];
        return view('hrd.staff.6-contract', compact(
            'ready','processed','reviewData','companies','categories','categoryCounts',
            'history','historyFail','dateFrom','dateTo','stats'
        ));
    }

    public function contractIssue(Request $request)
    {
        $request->validate(['application_id'=>'required|exists:applications,id','start_date'=>'required|date','contract_type'=>'required|string','notes'=>'nullable|string']);
        $app = Application::findOrFail($request->application_id);

        $signToken = \Illuminate\Support\Str::random(64);

        Hiring::where('application_id',$app->id)->update([
            'start_date'    => $request->start_date,
            'contract_type' => $request->contract_type,
            'notes'         => $request->notes,
            'sign_token'    => $signToken,
        ]);

        $app->updateStatus('staff_contract','Kontrak diterbitkan, menunggu TTD kandidat');

        // Kirim email undangan TTD jika ada email
        $hiring = Hiring::where('application_id',$app->id)->first();
        if ($hiring && $app->user->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($app->user->email)
                    ->send(new \App\Mail\ContractSignRequest($hiring));
                $hiring->update(['contract_sent' => true]);
            } catch (\Exception $e) {}
        }

        return back()->with('success','Kontrak berhasil diterbitkan. Email TTD dikirim ke kandidat.');
    }

    // ── Kirim Email TTD (dari drawer, terima email override) ─────
    public function contractSendSign(Hiring $hiring, \Illuminate\Http\Request $request)
    {
        // BUG FIX: dulu pakai Mail::send() langsung tanpa applyMailConfigOnce() →
        // config SMTP hasil update di Admin tidak ter-pickup, dan koneksi stale tidak di-retry.
        $this->applyMailConfigOnce();

        if (!$hiring->sign_token) {
            $hiring->update(['sign_token' => \Illuminate\Support\Str::random(64)]);
            $hiring->refresh();
        }
        // Ambil email dari request (bisa diubah di drawer) atau fallback ke email kandidat
        $email = $request->email ?: ($hiring->application->user->email ?? null);
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error','Alamat email tidak valid.');
        }

        // Retry pattern sama dgn sendPassEmail — mitigasi koneksi SMTP stale setelah idle
        $maxAttempts = 2;
        $lastError   = null;
        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                Mail::to($email)->send(new \App\Mail\ContractSignRequest($hiring));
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
                try { app('mail.manager')->forgetMailers(); } catch (\Throwable $ignore) {}
                usleep(500 * 1000);
            }
        }
        if ($lastError) {
            \Log::error('contractSendSign gagal', ['hiring' => $hiring->id, 'msg' => $lastError->getMessage()]);
            return back()->with('error','❌ Gagal kirim email: '.$this->friendlyMailError($lastError->getMessage()));
        }

        $hiring->update(['contract_sent' => true]);
        return back()->with('success','📧 Email TTD berhasil dikirim ke '.$email);
    }

    // ── Bulk Kirim Email TTD ──────────────────────────────────────
    public function contractBulkSign(\Illuminate\Http\Request $request)
    {
        // BUG FIX: same as contractSendSign — apply config + retry pattern
        $this->applyMailConfigOnce();

        $request->validate([
            'hiring_ids'   => 'required|array|min:1|max:200',
            'hiring_ids.*' => 'exists:hiring,id',
            'emails'       => 'required|array',
        ]);

        $sent = 0; $failed = [];

        foreach ($request->hiring_ids as $hiringId) {
            $hiring = Hiring::with(['application.user','application.job.company'])->find($hiringId);
            if (!$hiring) continue;
            if (!$hiring->sign_token) {
                $hiring->update(['sign_token' => \Illuminate\Support\Str::random(64)]);
                $hiring->refresh();
            }
            $email = $request->emails[$hiringId] ?? $hiring->application->user->email ?? null;
            if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $failed[] = ($hiring->application->user->name ?? 'Unknown') . ' (email invalid)';
                continue;
            }

            $maxAttempts = 2;
            $lastError   = null;
            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                try {
                    Mail::to($email)->send(new \App\Mail\ContractSignRequest($hiring));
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
                    try { app('mail.manager')->forgetMailers(); } catch (\Throwable $ignore) {}
                    usleep(500 * 1000);
                }
            }

            if ($lastError) {
                \Log::error('contractBulkSign gagal', ['hiring' => $hiring->id, 'msg' => $lastError->getMessage()]);
                $failed[] = ($hiring->application->user->name ?? 'Unknown') . ' (' . $this->friendlyMailError($lastError->getMessage()) . ')';
            } else {
                $hiring->update(['contract_sent' => true]);
                $sent++;
            }
        }

        $msg = "📧 Email TTD berhasil dikirim ke {$sent} kandidat.";
        if (!empty($failed)) $msg .= ' Gagal: '.implode('; ', array_slice($failed, 0, 3)).(count($failed) > 3 ? ' (+'.(count($failed)-3).' lain)' : '').'.';
        return back()->with($sent > 0 ? 'success' : 'error', $msg);
    }

    // ── Halaman TTD Online (kandidat) ─────────────────────────────
    public function contractSignPage(Hiring $hiring, \Illuminate\Http\Request $request)
    {
        if ($request->token !== $hiring->sign_token || !$hiring->sign_token) {
            abort(403, 'Link tidak valid.');
        }
        if ($hiring->signed_at) {
            return view('hrd.staff.contract-signed', ['hiring' => $hiring, 'already' => true]);
        }
        $hiring->load(['application.user.profile','application.job.company']);
        return view('hrd.staff.contract-sign', compact('hiring'));
    }

    // ── Simpan TTD ────────────────────────────────────────────────
    public function contractSaveSign(Hiring $hiring, \Illuminate\Http\Request $request)
    {
        if ($request->token !== $hiring->sign_token || !$hiring->sign_token) {
            abort(403, 'Link tidak valid.');
        }
        if ($hiring->signed_at) {
            return view('hrd.staff.contract-signed', ['hiring' => $hiring, 'already' => true]);
        }

        $request->validate([
            'signature'        => 'required|string|max:1500000', // ~1MB binary base64-encoded
            'signature_method' => 'required|in:draw,type,upload',
            'signed_full_name' => 'required|string|min:3|max:200',
        ], [
            'signature.max' => 'Tanda tangan terlalu besar (maks 1MB).',
        ]);

        // Validasi nama harus cocok dengan kandidat (case-insensitive, trim)
        $candidateName = trim((string) $hiring->application->user->name);
        $typedName     = trim((string) $request->signed_full_name);
        if (mb_strtolower($candidateName) !== mb_strtolower($typedName)) {
            return back()->with('error', 'Nama yang Anda ketik tidak sesuai dengan kandidat resmi.');
        }

        // Validasi data URL signature
        $sig = (string) $request->signature;
        if (!preg_match('#^data:image/(png|jpe?g);base64,#i', $sig)) {
            return back()->with('error', 'Format tanda tangan tidak valid.');
        }

        $hiring->update([
            'candidate_signature' => $sig,
            'signature_method'    => $request->signature_method,
            'signed_full_name'    => $typedName,
            'signed_ip'           => $request->ip(),
            'signed_user_agent'   => mb_substr((string) $request->userAgent(), 0, 500),
            'signature_hash'      => hash('sha256', $sig . '|' . $hiring->id . '|' . now()->toIso8601String()),
            'signed_at'           => now(),
        ]);
        $hiring->application->updateStatus('hired', 'Kontrak Staff ditandatangani kandidat secara online');

        return view('hrd.staff.contract-signed', ['hiring' => $hiring, 'already' => false]);
    }

    // ── SKIP STAGE ───────────────────────────────────────────────
    public function skipStage(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'stage'          => 'required|string',
            'reason'         => 'required|string|min:5',
        ]);
        $app = Application::findOrFail($request->application_id);
        $nextStatusMap = [
            'screening'     => ['screening_passed',    'Pre Screening Staff dilewati'],
            'interview_hr'  => ['interview_hr_passed', 'Interview HR Staff dilewati'],
            'interview_user'=> ['assessment',           'Interview User Staff dilewati'],
            'assessment'    => ['assessment_passed',    'Assessment Staff dilewati'],
            'staff_medical' => ['staff_medical_passed', 'MCU Staff dilewati'],
            'offering'      => ['offering_accepted',    'Offering Letter dilewati'],
        ];
        if (!isset($nextStatusMap[$request->stage])) {
            return back()->with('error', 'Stage tidak valid.');
        }
        [$nextStatus, $label] = $nextStatusMap[$request->stage];
        $app->updateStatus($nextStatus, $label . ' — Alasan: ' . $request->reason);

        // Kalau skip Assessment & ada session in-flight, tandai sebagai released
        // supaya tidak nyangkut di "Assessment Berjalan" dan ikut tampil di rekap.
        if ($request->stage === 'assessment') {
            $app->psikotestSessions()
                ->whereNull('result_released_at')
                ->update([
                    'result_released_at' => now(),
                    'released_by'        => auth()->id(),
                ]);
        }

        return back()->with('success', 'Tahap berhasil dilewati.');
    }
}