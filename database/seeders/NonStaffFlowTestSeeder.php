<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use App\Models\JobPosition;
use App\Models\Application;
use App\Models\ApplicantProfile;
use App\Models\ApplicantEducation;
use App\Models\ApplicantSkill;
use App\Models\Screening;
use App\Models\Interview;
use App\Models\PsikotestSession;
use App\Models\PsikotestPackage;
use App\Models\MedicalCheckup;
use App\Models\Hiring;

/**
 * Bikin 1 kandidat di setiap tahap flow non-staff — supaya HRD bisa test
 * setiap halaman (tahap 1 s/d tahap 7 offering & kontrak) dengan data real.
 *
 * NIK prefix: 9999xxxxxx (mudah dibedakan dari data asli).
 * Idempotent: kalau sudah ada, skip (tidak duplikat).
 *
 * Run:  php artisan db:seed --class=NonStaffFlowTestSeeder
 */
class NonStaffFlowTestSeeder extends Seeder
{
    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        if (! $applicantRole) {
            $this->command->error('Role applicant tidak ada. Jalankan seeder role dulu.');
            return;
        }

        $hrd = User::whereHas('role', fn($q) => $q->whereIn('slug', ['hrd','admin','super_admin']))->first();
        if (! $hrd) {
            $this->command->error('User HRD/admin tidak ditemukan.');
            return;
        }

        // Ambil 1 lowongan non-staff aktif mana pun
        $job = JobPosition::where('position_type', 'non_staff')
            ->where('status', 'active')
            ->inRandomOrder()->first();
        if (! $job) {
            $this->command->error('Tidak ada lowongan non-staff aktif. Jalankan NonStaffDemoSeeder dulu.');
            return;
        }

        $psikotestPkg = PsikotestPackage::where('status', 'active')->first();

        // ── Definisi 14 kandidat test (1 per tahap) ──────────────────
        $candidates = [
            // Tahap 1 — Screening Dokumen
            ['code'=>'STG1','name'=>'[Test] Stage 1 Applied','status'=>'applied'],

            // Tahap 2 — Pre Interview HR
            ['code'=>'STG2A','name'=>'[Test] Stage 2 Siap Jadwal','status'=>'doc_screening_passed'],
            ['code'=>'STG2B','name'=>'[Test] Stage 2 Sudah Jadwal','status'=>'pre_interview'],

            // Tahap 3 — Interview User
            ['code'=>'STG3A','name'=>'[Test] Stage 3 Siap Jadwal','status'=>'pre_interview_passed'],
            ['code'=>'STG3B','name'=>'[Test] Stage 3 Sudah Jadwal','status'=>'interview_user'],

            // Tahap 4 — Psikotest
            ['code'=>'STG4A','name'=>'[Test] Stage 4 Siap Psikotest','status'=>'interview_user_passed'],
            ['code'=>'STG4B','name'=>'[Test] Stage 4 Psikotest Aktif','status'=>'psikotest'],

            // Tahap 5 — Interview HR
            ['code'=>'STG5A','name'=>'[Test] Stage 5 Siap Jadwal','status'=>'psikotest_passed'],
            ['code'=>'STG5B','name'=>'[Test] Stage 5 Sudah Jadwal','status'=>'interview_hr'],

            // Tahap 6 — Medical
            ['code'=>'STG6A','name'=>'[Test] Stage 6 Siap MCU','status'=>'interview_passed'],
            ['code'=>'STG6B','name'=>'[Test] Stage 6 Sudah Jadwal MCU','status'=>'medical'],

            // Tahap 7 — Offering & Kontrak
            ['code'=>'STG7A','name'=>'[Test] Stage 7 Siap Ditawari','status'=>'medical_passed'],
            ['code'=>'STG7B','name'=>'[Test] Stage 7 Menunggu Respon','status'=>'offering'],
            ['code'=>'STG7C','name'=>'[Test] Stage 7 Siap Terbit Kontrak','status'=>'offering_accepted'],
        ];

        $created = 0;
        $skipped = 0;
        foreach ($candidates as $i => $c) {
            $nik = '9999' . str_pad((string)($i+1), 12, '0', STR_PAD_LEFT);

            if (User::where('nik', $nik)->exists()) {
                $skipped++;
                continue;
            }

            // 1. User + Profile
            $user = User::create([
                'name'     => $c['name'],
                'nik'      => $nik,
                'email'    => 'test.' . strtolower($c['code']) . '@example.test',
                'password' => Hash::make('password'),
                'role_id'  => $applicantRole->id,
                'status'   => 'active',
            ]);

            ApplicantProfile::create([
                'user_id'     => $user->id,
                'phone'       => '08521199' . str_pad((string)($i+1), 4, '0', STR_PAD_LEFT),
                'birth_place' => 'Jakarta',
                'birth_date'  => Carbon::parse('1995-01-' . str_pad((string)(($i%28)+1),2,'0',STR_PAD_LEFT)),
                'gender'      => $i % 2 === 0 ? 'male' : 'female',
            ]);

            ApplicantEducation::create([
                'user_id'          => $user->id,
                'education_level'  => 'sma',
                'institution_name' => 'SMA Test ' . ($i+1),
                'field_of_study'   => 'IPA',
                'graduation_year'  => 2015,
                'gpa'              => null,
            ]);

            foreach (['Kerja Tim','Komunikasi','Disiplin'] as $skill) {
                ApplicantSkill::create([
                    'user_id'     => $user->id,
                    'skill_name'  => $skill,
                    'skill_level' => 'intermediate',
                ]);
            }

            // 2. Application
            $application = Application::create([
                'user_id'         => $user->id,
                'job_position_id' => $job->id,
                'status'          => $c['status'],
                'cover_letter'    => 'Kandidat test otomatis untuk uji flow non-staff — tahap ' . $c['code'] . '.',
                'applied_at'      => now()->subDays(rand(1, 10)),
            ]);

            // 3. Supporting records (sesuai tahap)
            $this->seedSupporting($application, $c['status'], $hrd, $psikotestPkg);

            $created++;
        }

        $this->command->info("✅ NonStaff Flow Test Seeder selesai!");
        $this->command->info("   Kandidat baru: {$created}");
        $this->command->info("   Sudah ada (skip): {$skipped}");
        $this->command->info("   Semua pakai lowongan: {$job->code} — {$job->title}");
        $this->command->warn("   Data test pakai NIK prefix '9999' — mudah di-cleanup.");
    }

    /**
     * Buat record pendukung (Screening, Interview, MCU, Hiring)
     * supaya kandidat muncul di query blade yang pakai whereHas.
     */
    private function seedSupporting(Application $app, string $status, User $hrd, ?PsikotestPackage $pkg): void
    {
        // Screening PASSED — dipakai oleh semua yang sudah lewat tahap 1
        $needScreening = in_array($status, [
            'doc_screening_passed','pre_interview','pre_interview_passed',
            'interview_user','interview_user_passed',
            'psikotest','psikotest_passed',
            'interview_hr','interview_passed',
            'medical','medical_passed',
            'offering','offering_accepted','hired',
        ]);
        if ($needScreening) {
            Screening::create([
                'application_id' => $app->id,
                'screened_by'    => $hrd->id,
                'result'         => 'passed',
                'notes'          => 'Lulus — kandidat test',
                'score'          => 85,
            ]);
        }

        // Interview PRE_SCREENING (stage 2 & sesudahnya)
        if (in_array($status, ['pre_interview','pre_interview_passed','interview_user','interview_user_passed','psikotest','psikotest_passed','interview_hr','interview_passed','medical','medical_passed','offering','offering_accepted'])) {
            $iv = Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'pre_screening',
                'scheduled_at'   => now()->addDays(2),
                'location'       => 'Kantor HR',
                'notes'          => 'Pre Interview otomatis',
                'status'         => $status === 'pre_interview' ? 'scheduled' : 'completed',
            ]);
            if ($status !== 'pre_interview') {
                $iv->results()->create([
                    'interviewer_id' => $hrd->id,
                    'recommendation' => 'pass',
                    'notes'          => 'Lulus — test',
                ]);
            }
        }

        // Interview USER (stage 3 & sesudahnya)
        if (in_array($status, ['interview_user','interview_user_passed','psikotest','psikotest_passed','interview_hr','interview_passed','medical','medical_passed','offering','offering_accepted'])) {
            $iv = Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'user',
                'scheduled_at'   => now()->addDays(3),
                'location'       => 'Ruang Meeting User',
                'notes'          => 'Interview User otomatis',
                'status'         => $status === 'interview_user' ? 'scheduled' : 'completed',
            ]);
            if ($status !== 'interview_user') {
                $iv->results()->create([
                    'interviewer_id' => $hrd->id,
                    'recommendation' => 'pass',
                    'notes'          => 'Lulus — test',
                ]);
            }
        }

        // PsikotestSession (stage 4 & sesudahnya)
        if ($pkg && in_array($status, ['psikotest','psikotest_passed','interview_hr','interview_passed','medical','medical_passed','offering','offering_accepted'])) {
            PsikotestSession::create([
                'application_id' => $app->id,
                'package_id'     => $pkg->id,
                'expires_at'     => now()->addDays(7),
                'status'         => $status === 'psikotest' ? 'pending' : 'completed',
                'score'          => $status === 'psikotest' ? null : 82,
                'result'         => $status === 'psikotest' ? 'pending' : 'pass',
                'assigned_by'    => $hrd->id,
            ]);
        }

        // Interview HR (stage 5 & sesudahnya)
        if (in_array($status, ['interview_hr','interview_passed','medical','medical_passed','offering','offering_accepted'])) {
            $iv = Interview::create([
                'application_id' => $app->id,
                'interview_type' => 'hr',
                'scheduled_at'   => now()->addDays(4),
                'location'       => 'Ruang HR',
                'notes'          => 'Interview HR otomatis',
                'status'         => $status === 'interview_hr' ? 'scheduled' : 'completed',
            ]);
            if ($status !== 'interview_hr') {
                $iv->results()->create([
                    'interviewer_id' => $hrd->id,
                    'recommendation' => 'pass',
                    'notes'          => 'Lulus — test',
                ]);
            }
        }

        // MedicalCheckup (stage 6 & sesudahnya)
        if (in_array($status, ['medical','medical_passed','offering','offering_accepted'])) {
            MedicalCheckup::create([
                'application_id' => $app->id,
                'scheduled_by'   => $hrd->id,
                'scheduled_date' => now()->addDays(5),
                'clinic_name'    => 'Klinik Test Sehat',
                'clinic_address' => 'Jl. Test No. 1',
                'clinic_phone'   => '021-1234567',
                'status'         => $status === 'medical' ? 'scheduled' : 'completed',
                'result'         => $status === 'medical' ? 'pending' : 'fit',
                'result_notes'   => $status === 'medical' ? null : 'Fit — layak bekerja',
            ]);
        }

        // Hiring (stage 7 offering & offering_accepted)
        if (in_array($status, ['offering','offering_accepted'])) {
            Hiring::create([
                'application_id'   => $app->id,
                'hired_by'         => $hrd->id,
                'position'         => $app->job->title,
                'offered_salary'   => $app->job->salary_min ?: 5000000,
                'salary'           => $app->job->salary_min ?: 5000000,
                'start_date'       => now()->addDays(14),
                'offering_date'    => now(),
                'offering_expires' => now()->addDays(7),
                'offering_notes'   => 'Tawaran test — benefit standar',
                'position_type'    => 'non_staff',
                'status'           => $status === 'offering_accepted' ? 'accepted' : 'pending',
            ]);
        }
    }
}
