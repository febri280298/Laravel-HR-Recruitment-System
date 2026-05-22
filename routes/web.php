<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboard;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Applicant\JobController as ApplicantJob;
use App\Http\Controllers\Applicant\McuLetterController;
use App\Http\Controllers\HRD\DashboardController as HRDDashboard;
use App\Http\Controllers\HRD\ScreeningController;
use App\Http\Controllers\HRD\InterviewController;
use App\Http\Controllers\HRD\RankingController;
use App\Http\Controllers\HRD\MedicalCheckupController;
use App\Http\Controllers\HRD\JobController as HRDJob;
use App\Http\Controllers\HRD\PsikotestController as HRDPsikotest;
use App\Http\Controllers\HRD\StaffScreeningController;
use App\Http\Controllers\HRD\StaffInterviewController;
use App\Http\Controllers\HRD\NonStaffFlowController;
use App\Http\Controllers\HRD\StaffFlowController;
use App\Http\Controllers\Admin\PsikotestController as AdminPsikotest;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\McuTemplateController;
use App\Http\Controllers\Admin\ReportTemplateController;
use App\Http\Controllers\Admin\WaBlastController;
use App\Http\Controllers\HRD\WaController;
use App\Http\Controllers\HRD\ReportController as HRDReport;
use App\Http\Controllers\Applicant\PsikotestController as ApplicantPsikotest;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LicenseController;
use Illuminate\Support\Facades\Route;

// ============================================================
// LICENSE — trial 30 hari + aktivasi key
// (di-list paling atas supaya tidak ke-intercept middleware lain)
// ============================================================
Route::get('/license-expired', [LicenseController::class, 'expired'])->name('license.expired');
Route::post('/license/activate', [LicenseController::class, 'activate'])->name('license.activate');

// ============================================================
// COMING SOON (countdown page sebelum release date)
// ============================================================
Route::get('/coming-soon', function () {
    // Admin bisa menonaktifkan Coming Soon dari UI → balikkan ke homepage.
    $enabled = \App\Models\SystemSetting::get('release_enabled', '1');
    if (in_array((string) $enabled, ['0', 'false', 'off', ''], true)) {
        return redirect('/');
    }
    $raw = config('app.release_date') ?: \App\Models\SystemSetting::get('release_date');
    if (!$raw) {
        return redirect('/');
    }
    try {
        $releaseAt = \Carbon\Carbon::parse($raw, config('app.timezone', 'Asia/Jakarta'));
    } catch (\Throwable $e) {
        return redirect('/');
    }
    // Kalau sudah lewat release, balikkan ke homepage
    if (now()->gte($releaseAt)) {
        return redirect('/');
    }
    return view('coming-soon', compact('releaseAt'));
})->name('coming-soon');

// ============================================================
// INSTALLER ROUTES
// ============================================================
Route::get('/install', [InstallerController::class, 'index'])->name('install');
Route::get('/install/step/{step}', [InstallerController::class, 'step'])->name('install.step');
Route::post('/install/check-requirements', [InstallerController::class, 'checkRequirements'])->name('install.check');
Route::post('/install/test-database', [InstallerController::class, 'testDatabase'])->name('install.test-db');
Route::post('/install/save-database', [InstallerController::class, 'saveDatabase'])->name('install.save-db');
Route::post('/install/run-migrations', [InstallerController::class, 'runMigrations'])->name('install.migrate');
Route::post('/install/create-admin', [InstallerController::class, 'createAdmin'])->name('install.admin');

// ============================================================
// AUTH ROUTES
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])   ->name('login');
    Route::post('/login',    [AuthController::class, 'login'])       ->name('login.post')->middleware('throttle:login');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])    ->name('register.post')->middleware('throttle:register');

    // ── Two Factor Authentication (OTP) ──
    Route::get('/otp',         [AuthController::class, 'showOtp'])  ->name('otp.show');
    Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])->name('otp.verify')->middleware('throttle:verify-otp');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend')->middleware('throttle:send-otp');

    // ── Forgot / Reset Password ──
    Route::get('/forgot-password',           [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password/send-otp', [AuthController::class, 'sendForgotOtp'])    ->name('password.send-otp')->middleware('throttle:send-otp');
    Route::get('/reset-password',            [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',           [AuthController::class, 'resetPassword'])    ->name('password.reset.post')->middleware('throttle:verify-otp');
});

// Halaman TTD kontrak (publik, token-based)
Route::get('/contract/{hiring}/sign',  [StaffFlowController::class, 'contractSignPage'])->name('contract.sign');
Route::post('/contract/{hiring}/sign', [StaffFlowController::class, 'contractSaveSign'])->name('contract.save-sign');

// Konfirmasi offering dari link email (publik, token-based + throttle anti-bruteforce)
Route::get('/offering/{hiring}/confirm/{response}', [StaffFlowController::class, 'offeringConfirm'])
    ->name('offering.confirm')
    ->where('response', 'accepted|rejected')
    ->middleware('throttle:10,5'); // 10 hit / 5 menit per IP

// Preview file offering untuk pelamar — publik (auth ATAU token valid).
// Throttle anti-bruteforce token guessing.
Route::get('/offering/{hiring}/preview', [StaffFlowController::class, 'offeringPreviewFile'])
    ->name('offering.preview-file')
    ->middleware('throttle:60,5');

Route::post('/logout',      [AuthController::class, 'logout'])    ->name('auth.logout')->middleware('auth');
Route::post('/ocr/process', [AuthController::class, 'processOCR'])->name('ocr.process')->middleware('throttle:10,1');
Route::post('/register/validate-nik', [AuthController::class, 'validateNik'])->name('register.validate-nik')->middleware('throttle:nik-validate');
Route::post('/register/send-otp',    [AuthController::class, 'sendOtp'])     ->name('register.send-otp')  ->middleware('throttle:send-otp');
Route::post('/register/verify-otp',  [AuthController::class, 'verifyOtp'])   ->name('register.verify-otp')->middleware('throttle:verify-otp');

// Toggle aktif/nonaktif 2FA (dari halaman settings user)
Route::post('/settings/2fa/toggle', [AuthController::class, 'toggle2FA'])
    ->name('settings.2fa.toggle')
    ->middleware('auth');

// ============================================================
// PUBLIC ROUTES
// ============================================================
Route::get('/', function () {
    $jobs = \App\Models\JobPosition::active()->with(['department','category','company'])->latest()->take(5)->get();
    return view('public.landing', compact('jobs'));
})->name('home');

Route::get('/jobs', function () {
    $query = \App\Models\JobPosition::active()->with(['department','category','company']);
    if (request('search'))     $query->where('title','like','%'.request('search').'%');
    if (request('department')) $query->where('department_id', request('department'));
    if (request('company'))    $query->where('company_id',    request('company'));
    $jobs = $query->latest()->paginate(12);
    $departments = \App\Models\Department::where('status','active')->orderBy('name')->get();
    $companies = \App\Models\Company::where('is_active', true)
        ->whereHas('jobPositions', fn($q) => $q->active())
        ->withCount(['jobPositions as active_jobs_count' => fn($q) => $q->active()])
        ->orderByDesc('active_jobs_count')
        ->get();
    return view('public.jobs', compact('jobs','departments','companies'));
})->name('public.jobs');

Route::get('/jobs/{job}', function (\App\Models\JobPosition $job) {
    $job->load(['department','category','requirements','skills','company']);
    $relatedJobs = \App\Models\JobPosition::active()
        ->where('id', '!=', $job->id)
        ->where(function ($q) use ($job) {
            $q->where('company_id', $job->company_id)
              ->orWhere('department_id', $job->department_id);
        })
        ->with('company','department')
        ->latest()
        ->limit(4)
        ->get();
    return view('public.job-detail', compact('job','relatedJobs'));
})->name('public.job-detail');

// Dashboard redirect
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// ============================================================
// APPLICANT ROUTES
// ============================================================
Route::middleware(['auth'])->prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/dashboard', [ApplicantDashboard::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/basic', [ProfileController::class, 'updateBasic'])->name('profile.basic');
    Route::post('/profile/education', [ProfileController::class, 'storeEducation'])->name('profile.education.store');
    Route::delete('/profile/education/{education}', [ProfileController::class, 'deleteEducation'])->name('profile.education.delete');
    Route::post('/profile/experience', [ProfileController::class, 'storeExperience'])->name('profile.experience.store');
    Route::delete('/profile/experience/{experience}', [ProfileController::class, 'deleteExperience'])->name('profile.experience.delete');
    Route::post('/profile/skill', [ProfileController::class, 'storeSkill'])->name('profile.skill.store');
    Route::delete('/profile/skill/{skill}', [ProfileController::class, 'deleteSkill'])->name('profile.skill.delete');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::delete('/profile/address/{address}', [ProfileController::class, 'deleteAddress'])->name('profile.address.delete');
    Route::post('/profile/document', [ProfileController::class, 'uploadDocument'])->name('profile.document.upload');
    Route::get('/profile/document/{document}/download', [ProfileController::class, 'downloadDocument'])->name('profile.document.download');
    Route::delete('/profile/document/{document}', [ProfileController::class, 'deleteDocument'])->name('profile.document.delete');

    Route::get('/jobs', [ApplicantJob::class, 'index'])->name('jobs');
    Route::get('/jobs/{job}', [ApplicantJob::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job}/apply', [ApplicantJob::class, 'apply'])->name('jobs.apply');

    Route::get('/applications', [ApplicantJob::class, 'applications'])->name('applications');
    Route::get('/applications/{application}', [ApplicantJob::class, 'applicationDetail'])->name('applications.show');
    Route::post('/applications/{application}/respond-offering', [ApplicantJob::class, 'respondOffering'])->name('applications.respond-offering');
    Route::get('/mcu/{mcu}/download', [McuLetterController::class, 'download'])->name('mcu.download');

    // Psikotest CBT - Pelamar
    Route::get('/psikotest/{session}', [ApplicantPsikotest::class, 'show'])->name('psikotest.exam');
    Route::post('/psikotest/{session}/submit', [ApplicantPsikotest::class, 'submit'])->name('psikotest.submit');
    Route::get('/psikotest/{session}/result', [ApplicantPsikotest::class, 'result'])->name('psikotest.result');
    // Proctor - Kandidat
    Route::post('/proctor/{session}/snapshot', [\App\Http\Controllers\ProctorController::class, 'storeSnapshot'])->name('proctor.snapshot');
    Route::post('/proctor/{session}/activity',  [\App\Http\Controllers\ProctorController::class, 'storeActivity'])->name('proctor.activity');
    Route::post('/proctor/{session}/consent',   [\App\Http\Controllers\ProctorController::class, 'grantConsent'])->name('proctor.consent');
});

// ============================================================
// HRD ROUTES
// ============================================================
Route::middleware(['auth'])->prefix('hrd')->name('hrd.')->group(function () {
    Route::get('/dashboard', [HRDDashboard::class, 'index'])->name('dashboard');

    Route::get('/jobs', [HRDJob::class, 'index'])->name('jobs');
    Route::get('/jobs/create', [HRDJob::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [HRDJob::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [HRDJob::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [HRDJob::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [HRDJob::class, 'destroy'])->name('jobs.destroy');
    Route::post('/jobs/{job}/toggle-status', [HRDJob::class, 'toggleStatus'])->name('jobs.toggle-status');
    Route::get('/jobs/export', [HRDJob::class, 'export'])->name('jobs.export');

    Route::get('/screening', [ScreeningController::class, 'index'])->name('screening');
    Route::get('/screening/{application}', [ScreeningController::class, 'show'])->name('screening.show');
    Route::post('/screening/{application}', [ScreeningController::class, 'submit'])->name('screening.submit');

    Route::get('/interview', [InterviewController::class, 'index'])->name('interview');
    Route::get('/interview/create', [InterviewController::class, 'create'])->name('interview.create');
    Route::post('/interview', [InterviewController::class, 'schedule'])->name('interview.schedule');
    Route::post('/interview/schedule-user', [InterviewController::class, 'scheduleUser'])->name('interview.schedule-user');
    Route::post('/interview/{interview}/result', [InterviewController::class, 'result'])->name('interview.result');

    Route::get('/mcu', [MedicalCheckupController::class, 'index'])->name('mcu');
    Route::post('/mcu/schedule', [MedicalCheckupController::class, 'schedule'])->name('mcu.schedule');
    Route::patch('/mcu/{mcu}/result', [MedicalCheckupController::class, 'updateResult'])->name('mcu.result');
    Route::post('/mcu/{mcu}/resend-email', [MedicalCheckupController::class, 'resendEmail'])->name('mcu.resend-email');

    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking');
    Route::post('/ranking/recalculate', [RankingController::class, 'recalculate'])->name('ranking.recalculate');

    // Psikotest CBT - HRD
    Route::get('/psikotest', [HRDPsikotest::class, 'index'])->name('psikotest');
    Route::post('/psikotest/assign', [HRDPsikotest::class, 'assign'])->name('psikotest.assign');
    // Proctor Monitor - HRD (HARUS sebelum route {session} agar tidak tertangkap)
    Route::get('/psikotest/monitor',                    [\App\Http\Controllers\ProctorController::class, 'monitorDashboard'])->name('psikotest.monitor');
    Route::get('/psikotest/monitor/active',             [\App\Http\Controllers\ProctorController::class, 'monitorActiveJson'])->name('psikotest.monitor.active');
    Route::get('/psikotest/monitor/{session}/timeline', [\App\Http\Controllers\ProctorController::class, 'sessionTimeline'])->name('psikotest.monitor.timeline');
    // Route dengan parameter {session} HARUS di bawah route static
    Route::get('/psikotest/{session}', [HRDPsikotest::class, 'show'])->name('psikotest.show');
    Route::patch('/psikotest/{session}/result', [HRDPsikotest::class, 'updateResult'])->name('psikotest.result');

    // ── STAFF ROUTES ──
    Route::get('/staff/screening', [StaffScreeningController::class, 'index'])->name('staff.screening');
    Route::get('/staff/screening/{application}', [StaffScreeningController::class, 'show'])->name('staff.screening.show')->whereNumber('application');
    Route::post('/staff/screening/{application}', [StaffScreeningController::class, 'submit'])->name('staff.screening.submit')->whereNumber('application');

    Route::get('/staff/interview', [StaffInterviewController::class, 'index'])->name('staff.interview');
    Route::post('/staff/interview/schedule', [StaffInterviewController::class, 'schedule'])->name('staff.interview.schedule');
    Route::post('/staff/interview/schedule-user', [StaffInterviewController::class, 'scheduleUser'])->name('staff.interview.schedule-user');
    Route::post('/staff/interview/{interview}/result', [StaffInterviewController::class, 'result'])->name('staff.interview.result');

    // ── STAFF FLOW LENGKAP ──
    Route::get('/staff/screening-new',                       [StaffFlowController::class, 'screeningIndex'])->name('staff.screening-new');
    Route::post('/staff/screening/{application}/submit-new', [StaffFlowController::class, 'screeningSubmit'])->name('staff.screening.submit-new')->whereNumber('application');
    Route::post('/staff/screening/bulk-pass',                [StaffFlowController::class, 'screeningBulkPass'])->name('staff.screening.bulk-pass');
    Route::post('/staff/screening/bulk-skip',                [StaffFlowController::class, 'screeningBulkSkip'])->name('staff.screening.bulk-skip');

    // ── EMAIL "LULUS TAHAP" — Staff ──
    Route::post('/staff/pass-email/{stage}/bulk',            [StaffFlowController::class, 'passEmailBulk'])
        ->where('stage', 'screening_passed|interview_hr_invite|interview_user_invite|assessment_invite|mcu_invite|offering_invite')
        ->name('staff.pass-email.bulk');
    Route::post('/staff/pass-email/{stage}/{application}',   [StaffFlowController::class, 'passEmailSingle'])
        ->where('stage', 'screening_passed|interview_hr_invite|interview_user_invite|assessment_invite|mcu_invite|offering_invite')
        ->whereNumber('application')
        ->name('staff.pass-email.single');

    Route::get('/staff/interview-new',                          [StaffFlowController::class, 'interviewIndex'])->name('staff.interview-new');
    Route::post('/staff/interview-new/schedule',                [StaffFlowController::class, 'interviewSchedule'])->name('staff.interview.schedule-new');
    Route::post('/staff/interview-new/{interview}/result',      [StaffFlowController::class, 'interviewResult'])->name('staff.interview.result-new');
    Route::post('/staff/interview-new/{type}/bulk-schedule',    [StaffFlowController::class, 'interviewBulkSchedule'])
        ->where('type','hr|user')->name('staff.interview.bulk-schedule');
    Route::post('/staff/interview-new/{type}/bulk-result',      [StaffFlowController::class, 'interviewBulkResult'])
        ->where('type','hr|user')->name('staff.interview.bulk-result');

    Route::get('/staff/assessment',                          [StaffFlowController::class, 'assessmentIndex'])->name('staff.assessment');
    Route::post('/staff/assessment/bulk-schedule',           [StaffFlowController::class, 'assessmentBulkSchedule'])->name('staff.assessment.bulk-schedule');
    Route::post('/staff/assessment/bulk-result',             [StaffFlowController::class, 'assessmentBulkResult'])->name('staff.assessment.bulk-result');
    Route::post('/staff/assessment/{session}/release',       [StaffFlowController::class, 'assessmentReleaseResult'])->name('staff.assessment.release')->whereNumber('session');
    Route::post('/staff/assessment/bulk-release',            [StaffFlowController::class, 'assessmentBulkReleaseResult'])->name('staff.assessment.bulk-release');
    Route::post('/staff/assessment/bulk-release-silent',     [StaffFlowController::class, 'assessmentBulkReleaseSilent'])->name('staff.assessment.bulk-release-silent');
    Route::post('/staff/assessment/schedule',                [StaffFlowController::class, 'assessmentSchedule'])->name('staff.assessment.schedule');
    Route::post('/staff/assessment/{session}/result',        [StaffFlowController::class, 'assessmentResult'])->name('staff.assessment.result')->whereNumber('session');
    Route::get('/staff/assessment/{assessment}/undangan',    [StaffFlowController::class, 'assessmentUndangan'])->name('staff.assessment.undangan');
    Route::post('/staff/assessment/{assessment}/undangan',   [StaffFlowController::class, 'assessmentKirimUndangan'])->name('staff.assessment.kirim-undangan');

    Route::get('/staff/medical',                             [StaffFlowController::class, 'medicalIndex'])->name('staff.medical');
    Route::post('/staff/medical/bulk-schedule',              [StaffFlowController::class, 'medicalBulkSchedule'])->name('staff.medical.bulk-schedule');
    Route::post('/staff/medical/bulk-result',                [StaffFlowController::class, 'medicalBulkResult'])->name('staff.medical.bulk-result');
    Route::post('/staff/medical/schedule',                   [StaffFlowController::class, 'medicalSchedule'])->name('staff.medical.schedule');
    Route::post('/staff/medical/{mcu}/result',               [StaffFlowController::class, 'medicalResult'])->name('staff.medical.result')->whereNumber('mcu');
    Route::get('/staff/medical/{application}/letter',        [StaffFlowController::class, 'medicalLetter'])->name('staff.medical.letter');
    Route::post('/staff/medical/bulk-email',                 [StaffFlowController::class, 'medicalBulkEmail'])->name('staff.medical.bulk-email');
    Route::post('/staff/medical/{mcu}/send-email',           [StaffFlowController::class, 'medicalSendEmail'])->name('staff.medical.send-email');
    Route::get('/staff/medical/{mcu}/undangan',              [StaffFlowController::class, 'medicalUndangan'])->name('staff.medical.undangan');
    Route::post('/staff/medical/{mcu}/undangan',             [StaffFlowController::class, 'medicalKirimUndangan'])->name('staff.medical.kirim-undangan');

    Route::get('/staff/offering',                            [StaffFlowController::class, 'offeringIndex'])->name('staff.offering');
    Route::post('/staff/offering/issue',                     [StaffFlowController::class, 'offeringIssue'])->name('staff.offering.issue');
    Route::post('/staff/offering/bulk-issue',                [StaffFlowController::class, 'offeringBulkIssue'])->name('staff.offering.bulk-issue');
    Route::post('/staff/offering/{hiring}/response',         [StaffFlowController::class, 'offeringResponse'])->name('staff.offering.response');
    Route::get('/staff/offering/{application}/letter',       [StaffFlowController::class, 'offeringLetter'])->name('staff.offering.letter');
    Route::get('/staff/offering/{hiring}/edit',              [StaffFlowController::class, 'offeringEdit'])->name('staff.offering.edit');
    Route::post('/staff/offering/{hiring}/update',           [StaffFlowController::class, 'offeringUpdate'])->name('staff.offering.update');
    Route::post('/staff/offering/{hiring}/upload-file',      [StaffFlowController::class, 'offeringUploadFile'])->name('staff.offering.upload-file');
    Route::get('/staff/offering/{hiring}/preview-file',      [StaffFlowController::class, 'offeringPreviewFile'])->name('staff.offering.preview-file');
    Route::post('/staff/offering/{hiring}/send-email',       [StaffFlowController::class, 'offeringSendEmail'])->name('staff.offering.send-email');
    Route::get('/staff/offering/{hiring}/undangan',          [StaffFlowController::class, 'offeringUndangan'])->name('staff.offering.undangan');
    Route::post('/staff/offering/{hiring}/undangan',         [StaffFlowController::class, 'offeringKirimUndangan'])->name('staff.offering.kirim-undangan');

    Route::get('/staff/contract',                            [StaffFlowController::class, 'contractIndex'])->name('staff.contract');
    Route::post('/staff/contract/issue',                     [StaffFlowController::class, 'contractIssue'])->name('staff.contract.issue');
    Route::get('/staff/contract/{hiring}/undangan',          [StaffFlowController::class, 'contractUndangan'])->name('staff.contract.undangan');
    Route::post('/staff/contract/{hiring}/undangan',         [StaffFlowController::class, 'contractKirimUndangan'])->name('staff.contract.kirim-undangan');
    Route::post('/staff/contract/{hiring}/send-sign',        [StaffFlowController::class, 'contractSendSign'])->name('staff.contract.send-sign');
    Route::post('/staff/contract/bulk-sign',                 [StaffFlowController::class, 'contractBulkSign'])->name('staff.contract.bulk-sign');
    Route::post('/staff/skip-stage',                         [StaffFlowController::class, 'skipStage'])->name('staff.skip');

    // ── NON-STAFF FLOW ROUTES ──
    // Tahap 1: Screening Dokumen
    Route::get('/nonstaff/doc-screening',                        [NonStaffFlowController::class, 'docScreeningIndex'])->name('nonstaff.doc-screening');
    Route::get('/nonstaff/doc-screening/{application}',          [NonStaffFlowController::class, 'docScreeningShow'])->name('nonstaff.doc-screening.show');
    Route::post('/nonstaff/doc-screening/{application}/submit',  [NonStaffFlowController::class, 'docScreeningSubmit'])->name('nonstaff.doc-screening.submit');
    Route::post('/nonstaff/doc-screening/bulk-pass',             [NonStaffFlowController::class, 'docScreeningBulkPass'])->name('nonstaff.doc-screening.bulk-pass');
    Route::post('/nonstaff/doc-screening/bulk-skip',             [NonStaffFlowController::class, 'docScreeningBulkSkip'])->name('nonstaff.doc-screening.bulk-skip');
    // Tahap 2: Pre Interview
    Route::get('/nonstaff/pre-interview',                        [NonStaffFlowController::class, 'preInterviewIndex'])->name('nonstaff.pre-interview');
    Route::post('/nonstaff/pre-interview/schedule',              [NonStaffFlowController::class, 'preInterviewSchedule'])->name('nonstaff.pre-interview.schedule');
    Route::post('/nonstaff/pre-interview/bulk-schedule',         [NonStaffFlowController::class, 'preInterviewBulkSchedule'])->name('nonstaff.pre-interview.bulk-schedule');
    Route::post('/nonstaff/pre-interview/bulk-result',           [NonStaffFlowController::class, 'preInterviewBulkResult'])->name('nonstaff.pre-interview.bulk-result');
    Route::post('/nonstaff/pre-interview/{interview}/result',    [NonStaffFlowController::class, 'preInterviewResult'])->name('nonstaff.pre-interview.result');
    // Tahap 3: Interview User
    Route::get('/nonstaff/interview-user',                       [NonStaffFlowController::class, 'interviewUserIndex'])->name('nonstaff.interview-user');
    Route::post('/nonstaff/interview-user/schedule',             [NonStaffFlowController::class, 'interviewUserSchedule'])->name('nonstaff.interview-user.schedule');
    Route::post('/nonstaff/interview-user/bulk-schedule',        [NonStaffFlowController::class, 'interviewUserBulkSchedule'])->name('nonstaff.interview-user.bulk-schedule');
    Route::post('/nonstaff/interview-user/bulk-result',          [NonStaffFlowController::class, 'interviewUserBulkResult'])->name('nonstaff.interview-user.bulk-result');
    Route::post('/nonstaff/interview-user/{interview}/result',   [NonStaffFlowController::class, 'interviewUserResult'])->name('nonstaff.interview-user.result');
    // Tahap 4: Psikotest (Opsional)
    Route::get('/nonstaff/psikotest',                            [NonStaffFlowController::class, 'psikotestIndex'])->name('nonstaff.psikotest');
    Route::post('/nonstaff/psikotest/assign',                    [NonStaffFlowController::class, 'psikotestAssign'])->name('nonstaff.psikotest.assign');
    Route::post('/nonstaff/psikotest/bulk-assign',               [NonStaffFlowController::class, 'psikotestBulkAssign'])->name('nonstaff.psikotest.bulk-assign');
    Route::post('/nonstaff/psikotest/skip',                      [NonStaffFlowController::class, 'psikotestSkip'])->name('nonstaff.psikotest.skip');
    Route::post('/nonstaff/psikotest/{session}/release',         [NonStaffFlowController::class, 'psikotestReleaseResult'])->name('nonstaff.psikotest.release')->whereNumber('session');
    Route::post('/nonstaff/psikotest/{session}/override-pass',   [NonStaffFlowController::class, 'psikotestOverridePass'])->name('nonstaff.psikotest.override-pass')->whereNumber('session');
    Route::post('/nonstaff/psikotest/bulk-release',              [NonStaffFlowController::class, 'psikotestBulkReleaseResult'])->name('nonstaff.psikotest.bulk-release');
    Route::post('/nonstaff/skip-stage',                          [NonStaffFlowController::class, 'skipStage'])->name('nonstaff.skip-stage');

    // ── EMAIL "LULUS TAHAP" — Doc Screening | Pre Interview | Interview HR ──
    Route::post('/nonstaff/pass-email/{stage}/bulk',             [NonStaffFlowController::class, 'passEmailBulk'])
        ->where('stage', 'doc_screening|pre_interview_invite|interview_user_invite|psikotest_invite|interview_hr_invite|mcu_invite|offering_invite|hired_welcome|interview_hr')
        ->name('nonstaff.pass-email.bulk');
    Route::post('/nonstaff/pass-email/{stage}/{application}',    [NonStaffFlowController::class, 'passEmailSingle'])
        ->where('stage', 'doc_screening|pre_interview_invite|interview_user_invite|psikotest_invite|interview_hr_invite|mcu_invite|offering_invite|hired_welcome|interview_hr')
        ->name('nonstaff.pass-email.single');
    // Cancel jadwal (universal — semua tipe interview & MCU)
    Route::delete('/nonstaff/interview/{interview}/cancel',      [NonStaffFlowController::class, 'cancelInterview'])->name('nonstaff.interview.cancel');
    Route::delete('/nonstaff/medical/{mcu}/cancel',              [NonStaffFlowController::class, 'cancelMedical'])->name('nonstaff.medical.cancel');
    // Tahap 5: Interview HR
    Route::get('/nonstaff/interview-hr',                            [NonStaffFlowController::class, 'interviewIndex'])->name('nonstaff.interview');
    Route::post('/nonstaff/interview-hr/schedule',                  [NonStaffFlowController::class, 'interviewScheduleHR'])->name('nonstaff.interview.schedule-hr');
    Route::post('/nonstaff/interview-hr/bulk-schedule',             [NonStaffFlowController::class, 'interviewHrBulkSchedule'])->name('nonstaff.interview-hr.bulk-schedule');
    Route::post('/nonstaff/interview-hr/bulk-result',               [NonStaffFlowController::class, 'interviewHrBulkResult'])->name('nonstaff.interview-hr.bulk-result');
    Route::post('/nonstaff/interview-hr/{interview}/result',        [NonStaffFlowController::class, 'interviewResult'])->name('nonstaff.interview.result');
    Route::get('/nonstaff/interview-hr/{interview}/preview-invite', [NonStaffFlowController::class, 'interviewHRPreviewInvite'])->name('nonstaff.interview.preview-invite');
    Route::post('/nonstaff/interview-hr/{interview}/send-invite',   [NonStaffFlowController::class, 'interviewHRSendInvite'])->name('nonstaff.interview.send-invite');
    // Tahap 6: Medical
    Route::get('/nonstaff/medical',                          [NonStaffFlowController::class, 'medicalIndex'])->name('nonstaff.medical');
    Route::post('/nonstaff/medical/schedule',                [NonStaffFlowController::class, 'medicalSchedule'])->name('nonstaff.medical.schedule');
    Route::post('/nonstaff/medical/bulk-schedule',           [NonStaffFlowController::class, 'medicalBulkSchedule'])->name('nonstaff.medical.bulk-schedule');
    Route::post('/nonstaff/medical/bulk-result',             [NonStaffFlowController::class, 'medicalBulkResult'])->name('nonstaff.medical.bulk-result');
    Route::post('/nonstaff/medical/{mcu}/result',            [NonStaffFlowController::class, 'medicalResult'])->name('nonstaff.medical.result');
    Route::get('/nonstaff/medical/{application}/letter',     [NonStaffFlowController::class, 'medicalDownloadLetter'])->name('nonstaff.medical.letter');
    // Tahap 7: Offering & Kontrak
    Route::get('/nonstaff/contract',                              [NonStaffFlowController::class, 'contractIndex'])->name('nonstaff.contract');
    Route::post('/nonstaff/contract/offering/issue',              [NonStaffFlowController::class, 'offeringIssue'])->name('nonstaff.offering.issue');
    Route::post('/nonstaff/contract/offering/bulk-issue',         [NonStaffFlowController::class, 'offeringBulkIssue'])->name('nonstaff.offering.bulk-issue');
    Route::post('/nonstaff/contract/offering/bulk-send-email',    [NonStaffFlowController::class, 'offeringBulkSendEmail'])->name('nonstaff.offering.bulk-send-email');
    Route::post('/nonstaff/contract/offering/{hiring}/response',  [NonStaffFlowController::class, 'offeringResponse'])->name('nonstaff.offering.response');
    Route::get('/nonstaff/contract/offering/{application}/letter',[NonStaffFlowController::class, 'offeringLetter'])->name('nonstaff.offering.letter');
    Route::post('/nonstaff/contract/offering/{hiring}/send-email',[NonStaffFlowController::class, 'offeringSendEmail'])->name('nonstaff.offering.send-email');
    Route::post('/nonstaff/contract/issue',                       [NonStaffFlowController::class, 'contractIssue'])->name('nonstaff.contract.issue');

    // ── DEVICE WA (HRD bisa lihat status, Super Admin kelola di admin panel) ──
    Route::get('/devices', [\App\Http\Controllers\HRD\DeviceController::class, 'index'])->name('devices');

    // ── LAPORAN HRD ──
    Route::get('/reports',        [HRDReport::class, 'index'])->name('reports');
    Route::get('/reports/export', [HRDReport::class, 'export'])->name('reports.export');
    Route::post('/reports/candidate-progress', [HRDReport::class, 'candidateProgress'])->name('reports.candidate-progress');

    // ── WA BLAST OPERASIONAL (HRD) ──
    Route::prefix('wa')->name('wa.')->group(function () {
        Route::get('/',                                 [WaController::class, 'index'])            ->name('index');
        Route::get('/logs',                             [WaController::class, 'logs'])             ->name('logs');
        Route::get('/applicant/{application}/timeline', [WaController::class, 'applicantTimeline'])->name('applicant.timeline');
        Route::get('/send',                             [WaController::class, 'sendForm'])         ->name('send');
        Route::post('/send',                            [WaController::class, 'sendSubmit'])       ->name('send.submit');
        Route::post('/resend/{notification}',           [WaController::class, 'resend'])           ->name('resend');
        Route::post('/preview-template',                [WaController::class, 'previewTemplate'])  ->name('preview-template');
    });
});

// ============================================================
// ADMIN ROUTES
// ============================================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUser::class, 'index'])->name('users');
    Route::get('/users/create', [AdminUser::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUser::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUser::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUser::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUser::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-status', [AdminUser::class, 'toggleStatus'])->name('users.toggle');

    Route::resource('departments', DepartmentController::class);

    // Master Klinik / RS untuk MCU
    Route::get('/clinics',                      [\App\Http\Controllers\Admin\ClinicController::class, 'index'])->name('clinics.index');
    Route::post('/clinics',                     [\App\Http\Controllers\Admin\ClinicController::class, 'store'])->name('clinics.store');
    Route::put('/clinics/{clinic}',             [\App\Http\Controllers\Admin\ClinicController::class, 'update'])->name('clinics.update');
    Route::delete('/clinics/{clinic}',          [\App\Http\Controllers\Admin\ClinicController::class, 'destroy'])->name('clinics.destroy');
    Route::patch('/clinics/{clinic}/toggle',    [\App\Http\Controllers\Admin\ClinicController::class, 'toggleStatus'])->name('clinics.toggle');

    // Perusahaan — hanya Super Admin
    Route::resource('companies', \App\Http\Controllers\Admin\CompanyController::class)->except(['show']);
    Route::patch('/companies/{company}/toggle', [\App\Http\Controllers\Admin\CompanyController::class, 'toggleStatus'])->name('companies.toggle');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // ── Report Templates (Drag-and-Drop PDF Template Builder) ──
    Route::prefix('report-templates')->name('report-templates.')->group(function () {
        Route::get('/',                    [ReportTemplateController::class, 'index'])     ->name('index');
        Route::get('/create',              [ReportTemplateController::class, 'create'])    ->name('create');

        // Candidates Progress Report — generate dari data DB
        Route::get('/candidate-progress',  [ReportTemplateController::class, 'candidateProgressForm'])    ->name('candidate-progress');
        Route::post('/candidate-progress', [ReportTemplateController::class, 'candidateProgressGenerate'])->name('candidate-progress.generate');

        Route::post('/',                   [ReportTemplateController::class, 'store'])     ->name('store');
        Route::get('/{reportTemplate}/edit', [ReportTemplateController::class, 'edit'])   ->name('edit');
        Route::put('/{reportTemplate}',    [ReportTemplateController::class, 'update'])    ->name('update');
        Route::delete('/{reportTemplate}', [ReportTemplateController::class, 'destroy'])   ->name('destroy');
        Route::post('/{reportTemplate}/duplicate', [ReportTemplateController::class, 'duplicate'])->name('duplicate');
        Route::patch('/{reportTemplate}/toggle',   [ReportTemplateController::class, 'toggle'])  ->name('toggle');

        // Preview HTML (untuk iframe live preview di editor)
        Route::match(['get','post'], '/preview',                   [ReportTemplateController::class, 'preview'])    ->name('preview.live');
        Route::get('/{reportTemplate}/preview',                    [ReportTemplateController::class, 'preview'])    ->name('preview');
        // Preview PDF (cek hasil DomPDF asli)
        Route::match(['get','post'], '/preview-pdf',               [ReportTemplateController::class, 'previewPdf']) ->name('preview-pdf.live');
        Route::get('/{reportTemplate}/preview-pdf',                [ReportTemplateController::class, 'previewPdf']) ->name('preview-pdf');
    });

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/branding', [SettingsController::class, 'updateBranding'])->name('settings.branding');
    Route::post('/settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');
    Route::post('/settings/test-email', [SettingsController::class, 'testEmail'])->name('settings.test-email');

    // CMS
    Route::get('/cms', [CmsController::class, 'index'])->name('cms');
    Route::post('/cms', [CmsController::class, 'update'])->name('cms.update');

    // Psikotest CBT - Admin (kelola soal & paket)
    Route::get('/psikotest', [AdminPsikotest::class, 'index'])->name('psikotest');
    Route::post('/psikotest', [AdminPsikotest::class, 'store'])->name('psikotest.store');
    Route::put('/psikotest/{package}', [AdminPsikotest::class, 'update'])->name('psikotest.update');
    Route::delete('/psikotest/{package}', [AdminPsikotest::class, 'destroy'])->name('psikotest.destroy');
    Route::get('/psikotest/{package}/questions', [AdminPsikotest::class, 'questions'])->name('psikotest.questions');
    Route::post('/psikotest/{package}/questions', [AdminPsikotest::class, 'storeQuestion'])->name('psikotest.questions.store');
    Route::put('/psikotest/questions/{question}', [AdminPsikotest::class, 'updateQuestion'])->name('psikotest.questions.update');
    Route::delete('/psikotest/questions/{question}', [AdminPsikotest::class, 'destroyQuestion'])->name('psikotest.questions.destroy');

    // ── MCU Template ──
    Route::prefix('mcu-template')->name('mcu-template.')->group(function () {
        Route::get('/',                       [McuTemplateController::class, 'index'])       ->name('index');
        Route::post('/',                      [McuTemplateController::class, 'store'])       ->name('store');
        Route::put('/{mcuTemplate}',          [McuTemplateController::class, 'update'])      ->name('update');
        Route::delete('/{mcuTemplate}',       [McuTemplateController::class, 'destroy'])     ->name('destroy');
        Route::patch('/{mcuTemplate}/toggle', [McuTemplateController::class, 'toggleStatus'])->name('toggle');
        Route::get('/{mcuTemplate}/download', [McuTemplateController::class, 'download'])    ->name('download');
        Route::get('/{mcuTemplate}/preview',  [McuTemplateController::class, 'preview'])     ->name('preview');
    });

    // ============================================================
    // WA BLAST — hanya super_admin
    // Semua route di sini dilindungi oleh abort_if() di controller.
    // ============================================================
    Route::prefix('wa-blast')->name('wa-blast.')->group(function () {

        // ── Dashboard & Settings ──
        Route::get('/',               [WaBlastController::class, 'index'])        ->name('index');
        Route::post('/toggle-master', [WaBlastController::class, 'toggleMaster']) ->name('toggle-master');
        Route::post('/toggle-event',  [WaBlastController::class, 'toggleEvent'])  ->name('toggle-event');

        // ── Device WhatsApp ──
        Route::get('/devices',                    [WaBlastController::class, 'devices'])        ->name('devices');
        Route::post('/devices',                   [WaBlastController::class, 'deviceStore'])    ->name('devices.store');
        Route::post('/devices/{device}/set-active',[WaBlastController::class, 'setDevice'])    ->name('devices.set-active');
        Route::post('/devices/{device}/toggle',   [WaBlastController::class, 'deviceToggle'])  ->name('devices.toggle');
        Route::delete('/devices/{device}',        [WaBlastController::class, 'deviceDestroy']) ->name('devices.destroy');
        Route::get('/devices/{device}/qr',        [WaBlastController::class, 'deviceQr'])      ->name('devices.qr');

        // ── Template Pesan ──
        Route::get('/templates',              [WaBlastController::class, 'templates'])       ->name('templates');
        Route::get('/templates/{template}/edit', [WaBlastController::class, 'templateEdit'])->name('templates.edit');
        Route::put('/templates/{template}',   [WaBlastController::class, 'templateUpdate'])  ->name('templates.update');
        Route::post('/templates/{template}/toggle', [WaBlastController::class, 'templateToggle'])->name('templates.toggle');
        Route::post('/templates/{template}/preview', [WaBlastController::class, 'templatePreview'])->name('templates.preview');

        // ── Log Notifikasi ──
        Route::get('/logs',               [WaBlastController::class, 'logs'])         ->name('logs');
        Route::get('/logs/export',        [WaBlastController::class, 'logsExport'])   ->name('logs.export');
        Route::post('/logs/{log}/resend', [WaBlastController::class, 'logResend'])    ->name('logs.resend');

        // ── Test Kirim ──
        Route::post('/test-send', [WaBlastController::class, 'testSend'])->name('test-send');

        // ── Driver Settings ──
        Route::get('/driver',  [WaBlastController::class, 'driver'])     ->name('driver');
        Route::post('/driver', [WaBlastController::class, 'driverSave']) ->name('driver.save');
    });
});