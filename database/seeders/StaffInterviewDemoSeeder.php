<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use App\Models\JobPosition;
use App\Models\Application;
use App\Models\ApplicantProfile;
use App\Models\ApplicantAddress;
use App\Models\ApplicantEducation;
use App\Models\ApplicantExperience;
use App\Models\ApplicantSkill;
use App\Models\ApplicantDocument;
use App\Models\ApplicationStatusLog;
use App\Models\Screening;
use App\Models\Interview;
use App\Models\InterviewResult;

/**
 *  php artisan db:seed --class=StaffInterviewDemoSeeder --force
 *
 * Seed dummy data untuk Staff Flow Tahap 2 (Interview HR & User):
 *   - 3 kandidat siap dijadwalkan HR Interview   (status=screening_passed)
 *   - 2 kandidat HR Interview sudah terjadwal    (status=interview_hr)
 *   - 2 kandidat siap dijadwalkan User Interview (status=interview_hr_passed)
 *   - 2 kandidat User Interview sudah terjadwal  (status=interview_user, HR sudah lulus)
 *
 * Tiap kandidat dilengkapi: foto profil, dokumen (CV/KTP/Ijazah), pendidikan,
 * pengalaman, skill, dan riwayat tahap (screening + interview HR utk yg sudah
 * lewat tahap itu) supaya konsisten kalau dilihat dari halaman lain.
 */
class StaffInterviewDemoSeeder extends Seeder
{
    private const SAMPLE_PDF_URL = 'https://www.orimi.com/pdf-test.pdf';
    private const SAMPLE_KTP_URL = 'https://placehold.co/856x540/EAEAEA/333333/png?text=KTP+SAMPLE';

    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        if (! $applicantRole) {
            $this->command->error('Role applicant tidak ada. Jalankan seeder utama dulu.');
            return;
        }

        $jobs = JobPosition::where('position_type', 'staff')->where('status', 'active')->get();
        if ($jobs->isEmpty()) {
            $this->command->error('Tidak ada staff job aktif. Jalankan StaffFreshSeeder dulu.');
            return;
        }

        $hrdUserId = User::whereHas('role', fn($q) => $q->whereIn('slug', ['hrd', 'admin', 'super-admin']))
            ->value('id') ?? 1;

        // ── Download dokumen sample ──
        $this->command->warn('📥 Download dokumen sample...');
        $cvBytes  = $this->fetch(self::SAMPLE_PDF_URL);
        $ktpBytes = $this->fetch(self::SAMPLE_KTP_URL);
        if (! $cvBytes || ! $ktpBytes) {
            $this->command->error('Gagal download dokumen sample. Cek koneksi internet.');
            return;
        }
        $this->command->info('✓ Dokumen sample siap (' . round(strlen($cvBytes) / 1024) . ' KB CV, ' . round(strlen($ktpBytes) / 1024) . ' KB KTP)');

        // ── Definisi 9 kandidat untuk tahap interview ──
        // Format: [nama, gender, kota, tgl_lahir, level_edu, kampus, jurusan, thn_lulus, ipk, exp_th, target_state]
        //   target_state: 'ready_hr' | 'scheduled_hr' | 'ready_user' | 'scheduled_user'
        $candidates = [
            ['Pradipta Setiawan',    'male',   'Jakarta',     '1985-03-08', 's2', 'Universitas Indonesia',         'MBA Strategic Management', 2012, 3.82, 13, 'ready_hr'],
            ['Cintya Permata',       'female', 'Bandung',     '1987-09-15', 's1', 'Institut Teknologi Bandung',    'Teknik Industri',          2010, 3.74, 12, 'ready_hr'],
            ['Hasan Maulana',        'male',   'Surabaya',    '1986-12-21', 's2', 'Universitas Airlangga',         'Magister Akuntansi',       2013, 3.78, 12, 'ready_hr'],

            ['Rizki Pratama',        'male',   'Yogyakarta',  '1985-06-04', 's1', 'Universitas Gadjah Mada',       'Manajemen',                2010, 3.68, 14, 'scheduled_hr'],
            ['Sintia Dewi',          'female', 'Semarang',    '1988-04-17', 's1', 'Universitas Diponegoro',        'Akuntansi',                2011, 3.72, 13, 'scheduled_hr'],

            ['Bramantya Wijaya',     'male',   'Tangerang',   '1986-01-29', 's2', 'Universitas Padjadjaran',       'Magister Manajemen',       2014, 3.85, 12, 'ready_user'],
            ['Olivia Hartanti',      'female', 'Bekasi',      '1987-07-12', 's1', 'Institut Teknologi Sepuluh Nopember', 'Teknik Informatika', 2010, 3.65, 13, 'ready_user'],

            ['Wahyu Nugraha',        'male',   'Solo',        '1985-11-26', 's1', 'Universitas Sebelas Maret',     'Hukum',                    2009, 3.58, 14, 'scheduled_user'],
            ['Mega Lestari',         'female', 'Malang',      '1988-08-09', 's2', 'Universitas Brawijaya',         'Magister SDM',             2014, 3.80, 11, 'scheduled_user'],
        ];

        $skills = [
            'Leadership','Strategic Planning','Microsoft Office','Bahasa Inggris','Manajemen Tim',
            'Analytical Thinking','Communication','Project Management','Problem Solving','Negotiation',
            'Decision Making','Coaching','Risk Management','Budgeting','Data Analysis',
            'Public Speaking','Stakeholder Management','SAP','Power BI','Change Management',
        ];
        $companyNames = ['PT Mitra Sukses','PT Globalindo','PT Karya Mandiri','PT Andalan Prima','PT Sentosa Jaya','PT Cipta Mandala'];
        $positions    = ['Senior Manager','Senior Supervisor','Department Head','Lead Specialist','Senior Analyst'];

        // ── Bersihkan demo interview lama ──
        // User pakai SoftDeletes — wajib withTrashed() + forceDelete() supaya
        // unique constraint email tidak nyangkut saat re-seed.
        $this->command->warn('🧹 Bersihkan demo interview lama...');
        $oldEmails  = collect($candidates)->map(fn($c) => $this->makeEmail($c[0]))->all();
        $oldUserIds = User::withTrashed()->whereIn('email', $oldEmails)->pluck('id');
        if ($oldUserIds->count()) {
            $oldAppIds = Application::whereIn('user_id', $oldUserIds)->pluck('id');
            InterviewResult::whereIn('interview_id', Interview::whereIn('application_id', $oldAppIds)->pluck('id'))->delete();
            Interview::whereIn('application_id', $oldAppIds)->delete();
            Screening::whereIn('application_id', $oldAppIds)->delete();
            ApplicationStatusLog::whereIn('application_id', $oldAppIds)->delete();
            Application::whereIn('id', $oldAppIds)->delete();
            ApplicantDocument::whereIn('user_id', $oldUserIds)->delete();
            ApplicantSkill::whereIn('user_id', $oldUserIds)->delete();
            ApplicantExperience::whereIn('user_id', $oldUserIds)->delete();
            ApplicantEducation::whereIn('user_id', $oldUserIds)->delete();
            ApplicantAddress::whereIn('user_id', $oldUserIds)->delete();
            ApplicantProfile::whereIn('user_id', $oldUserIds)->delete();
            User::withTrashed()->whereIn('id', $oldUserIds)->forceDelete();
            $this->command->info("✓ {$oldUserIds->count()} kandidat lama dihapus");
        }

        $count = ['ready_hr' => 0, 'scheduled_hr' => 0, 'ready_user' => 0, 'scheduled_user' => 0];

        DB::transaction(function () use ($candidates, $jobs, $applicantRole, $cvBytes, $ktpBytes, $skills, $companyNames, $positions, $hrdUserId, &$count) {
            foreach ($candidates as $i => [$name, $gender, $city, $birth, $eduLevel, $eduSchool, $eduMajor, $eduYear, $eduGpa, $expYears, $target]) {
                $email = $this->makeEmail($name);
                $nik   = '34' . str_pad((string) mt_rand(0, 99999999999999), 14, '0', STR_PAD_LEFT);

                $user = User::create([
                    'name'              => $name,
                    'email'             => $email,
                    'nik'               => $nik,
                    'password'          => Hash::make('password123'),
                    'role_id'           => $applicantRole->id,
                    'status'            => 'active',
                    'email_verified_at' => now(),
                ]);

                $folder    = $gender === 'female' ? 'women' : 'men';
                $photoIdx  = ($user->id % 99) + 1;
                $photoBytes = $this->fetch("https://randomuser.me/api/portraits/{$folder}/{$photoIdx}.jpg");
                $photoPath  = null;
                if ($photoBytes && strlen($photoBytes) > 500) {
                    $photoPath = "documents/{$user->id}/photo.jpg";
                    Storage::disk('public')->put($photoPath, $photoBytes);
                }

                ApplicantProfile::create([
                    'user_id'     => $user->id,
                    'phone'       => '0813' . mt_rand(10000000, 99999999),
                    'birth_place' => $city,
                    'birth_date'  => $birth,
                    'gender'      => $gender,
                    'photo'       => $photoPath,
                    'bio'         => "Profesional dengan {$expYears}+ tahun pengalaman senior di bidang {$eduMajor}, lulusan {$eduSchool}.",
                ]);

                ApplicantAddress::create([
                    'user_id'      => $user->id,
                    'address_type' => 'domicile',
                    'address'      => "Jl. Anggrek No. " . (10 + $i) . ", {$city}",
                    'city'         => $city,
                    'province'     => $this->cityToProvince($city),
                    'postal_code'  => str_pad((string) mt_rand(10000, 99999), 5, '0'),
                    'is_primary'   => true,
                ]);

                ApplicantEducation::create([
                    'user_id'         => $user->id,
                    'education_level' => $eduLevel,
                    'institution_name' => $eduSchool,
                    'field_of_study'  => $eduMajor,
                    'graduation_year' => $eduYear,
                    'gpa'             => $eduGpa,
                ]);
                if ($eduLevel === 's2') {
                    ApplicantEducation::create([
                        'user_id'         => $user->id,
                        'education_level' => 's1',
                        'institution_name' => $eduSchool,
                        'field_of_study'  => $eduMajor,
                        'graduation_year' => $eduYear - 4,
                        'gpa'             => round($eduGpa - 0.05, 2),
                    ]);
                }

                $expCount = mt_rand(2, 3);
                $start    = Carbon::create($eduYear, 9, 1);
                for ($x = 0; $x < $expCount; $x++) {
                    $duration = (int) round($expYears / $expCount);
                    $end = $x === $expCount - 1 ? null : $start->copy()->addYears($duration)->subDay();
                    ApplicantExperience::create([
                        'user_id'        => $user->id,
                        'company_name'   => $companyNames[array_rand($companyNames)],
                        'position_title' => $positions[array_rand($positions)],
                        'start_date'     => $start->toDateString(),
                        'end_date'       => $end?->toDateString(),
                        'is_current'     => $end === null,
                        'description'    => 'Memimpin tim dan menyusun roadmap fungsional, koordinasi lintas departemen.',
                        'location'       => $city,
                    ]);
                    $start = $end ? $end->copy()->addDay() : $start;
                }

                $picked = array_rand($skills, mt_rand(5, 7));
                foreach ((array) $picked as $idx) {
                    ApplicantSkill::firstOrCreate(
                        ['user_id' => $user->id, 'skill_name' => $skills[$idx]],
                        ['skill_level' => $idx < 3 ? 'advanced' : ($idx < 5 ? 'intermediate' : 'basic')]
                    );
                }

                $userDir = "documents/{$user->id}";
                $cvPath  = "{$userDir}/cv.pdf";
                $ktpPath = "{$userDir}/ktp.png";
                $ijaPath = "{$userDir}/ijazah.pdf";
                Storage::disk('public')->put($cvPath, $cvBytes);
                Storage::disk('public')->put($ktpPath, $ktpBytes);
                Storage::disk('public')->put($ijaPath, $cvBytes);

                ApplicantDocument::create(['user_id' => $user->id, 'document_type' => 'cv',     'document_name' => 'CV - ' . $name,     'file_path' => $cvPath,  'file_size' => strlen($cvBytes)]);
                ApplicantDocument::create(['user_id' => $user->id, 'document_type' => 'ktp',    'document_name' => 'KTP - ' . $name,    'file_path' => $ktpPath, 'file_size' => strlen($ktpBytes)]);
                ApplicantDocument::create(['user_id' => $user->id, 'document_type' => 'ijazah', 'document_name' => 'Ijazah - ' . $name, 'file_path' => $ijaPath, 'file_size' => strlen($cvBytes)]);

                $job = $jobs[$i % $jobs->count()];
                $appliedAt = now()->subDays(mt_rand(8, 18));
                $app = Application::create([
                    'user_id'         => $user->id,
                    'job_position_id' => $job->id,
                    'status'          => 'applied',
                    'cover_letter'    => "Dengan {$expYears}+ tahun pengalaman senior, saya tertarik pada posisi {$job->title} di {$job->company->name}.",
                    'applied_at'      => $appliedAt,
                ]);

                $this->walkthroughToInterview($app, $target, $hrdUserId, $appliedAt);
                $count[$target]++;

                $tag = match($target) {
                    'ready_hr'       => '📋 Siap HR     ',
                    'scheduled_hr'   => '📅 HR Terjadwal',
                    'ready_user'     => '📋 Siap User   ',
                    'scheduled_user' => '📅 User Terjdwl',
                };
                $this->command->info(sprintf("  ✓ %s %-22s → %s @ %s", $tag, $name, $job->title, $job->company->name));
            }
        });

        $this->command->info('');
        $this->command->info('✅ Selesai. Kunjungi /hrd/staff/interview-new untuk lihat hasilnya:');
        $this->command->info("   • {$count['ready_hr']} kandidat di tab 'Siap Jadwal HR Interview'");
        $this->command->info("   • {$count['scheduled_hr']} kandidat HR Interview terjadwal (siap input hasil)");
        $this->command->info("   • {$count['ready_user']} kandidat di tab 'Siap Jadwal User Interview'");
        $this->command->info("   • {$count['scheduled_user']} kandidat User Interview terjadwal (siap input hasil)");
        $this->command->info('   Login kandidat: <nama>.interview@example.com / password123');
    }

    /**
     * Walkthrough application dari status='applied' sampai target tahap interview.
     */
    private function walkthroughToInterview(Application $app, string $target, int $hrdUserId, Carbon $appliedAt): void
    {
        $t = $appliedAt->copy();

        // Stage 1: Screening (passed) — selalu dilakukan untuk semua target
        $t->addDays(mt_rand(1, 2));
        Screening::create([
            'application_id' => $app->id,
            'screened_by'    => $hrdUserId,
            'result'         => 'passed',
            'notes'          => 'Dokumen lengkap, profil sesuai kualifikasi senior position.',
            'score'          => mt_rand(80, 95),
            'created_at'     => $t,
            'updated_at'     => $t,
        ]);
        $this->logStatus($app, 'applied', 'screening_passed', 'Lulus Pre Screening Staff', $t);
        $app->update(['status' => 'screening_passed']);

        if ($target === 'ready_hr') {
            return; // Berhenti di sini — kandidat siap dijadwalkan HR Interview
        }

        // Stage 2a: HR Interview scheduled
        $t->addDays(mt_rand(1, 3));
        $hrScheduledAt = $t->copy()->addDays(mt_rand(2, 5));
        $ivHr = Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'hr',
            'scheduled_at'   => $hrScheduledAt,
            'location'       => 'Ruang Meeting Lt.5, Kantor Pusat',
            'notes'          => 'Interview HR — culture fit & kompensasi',
            'status'         => 'scheduled',
            'created_at'     => $t,
            'updated_at'     => $t,
        ]);
        $this->logStatus($app, 'screening_passed', 'interview_hr', 'HR Interview dijadwalkan', $t);
        $app->update(['status' => 'interview_hr']);

        if ($target === 'scheduled_hr') {
            return; // HR Interview terjadwal, belum diinput hasil
        }

        // Selesaikan HR Interview dengan hasil pass
        $t = $hrScheduledAt->copy()->addHours(2);
        InterviewResult::create([
            'interview_id'        => $ivHr->id,
            'interviewer_id'      => $hrdUserId,
            'total_score'         => mt_rand(80, 92),
            'communication_score' => mt_rand(80, 95),
            'technical_score'     => mt_rand(78, 90),
            'attitude_score'      => mt_rand(85, 95),
            'recommendation'      => 'pass',
            'notes'               => 'Komunikasi baik, value-fit dengan culture perusahaan.',
            'created_at'          => $t,
            'updated_at'          => $t,
        ]);
        $ivHr->update(['status' => 'completed', 'updated_at' => $t]);
        $this->logStatus($app, 'interview_hr', 'interview_hr_passed', 'Lulus HR Interview Staff', $t);
        $app->update(['status' => 'interview_hr_passed']);

        if ($target === 'ready_user') {
            return; // Lulus HR, siap dijadwalkan User Interview
        }

        // Stage 2b: User Interview scheduled
        $t->addDays(mt_rand(1, 3));
        $userScheduledAt = $t->copy()->addDays(mt_rand(2, 5));
        Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'user',
            'scheduled_at'   => $userScheduledAt,
            'location'       => 'https://meet.google.com/staff-iv-' . $app->id,
            'notes'          => 'Interview User dengan calon atasan langsung',
            'status'         => 'scheduled',
            'created_at'     => $t,
            'updated_at'     => $t,
        ]);
        $this->logStatus($app, 'interview_hr_passed', 'interview_user', 'User Interview dijadwalkan', $t);
        $app->update(['status' => 'interview_user']);

        // target = 'scheduled_user' — selesai di sini
    }

    private function logStatus(Application $app, string $from, string $to, string $note, Carbon $at): void
    {
        ApplicationStatusLog::create([
            'application_id' => $app->id,
            'from_status'    => $from,
            'to_status'      => $to,
            'notes'          => $note,
            'changed_by'     => null,
            'created_at'     => $at,
            'updated_at'     => $at,
        ]);
    }

    private function makeEmail(string $name): string
    {
        return strtolower(str_replace([' ', '.'], ['.', ''], $name)) . '.interview@example.com';
    }

    private function fetch(string $url, int $timeout = 15): ?string
    {
        try {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0',
            ]);
            $bytes = curl_exec($ch);
            $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return ($code === 200 && $bytes) ? $bytes : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cityToProvince(string $city): string
    {
        return [
            'Jakarta'     => 'DKI Jakarta',
            'Bandung'     => 'Jawa Barat',
            'Surabaya'    => 'Jawa Timur',
            'Yogyakarta'  => 'DI Yogyakarta',
            'Semarang'    => 'Jawa Tengah',
            'Tangerang'   => 'Banten',
            'Bekasi'      => 'Jawa Barat',
            'Solo'        => 'Jawa Tengah',
            'Malang'      => 'Jawa Timur',
        ][$city] ?? 'Indonesia';
    }
}
