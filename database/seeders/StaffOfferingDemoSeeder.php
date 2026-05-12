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
use App\Models\PsikotestSession;
use App\Models\PsikotestPackage;
use App\Models\MedicalCheckup;
use App\Models\Clinic;
use App\Models\Hiring;

/**
 *  php artisan db:seed --class=StaffOfferingDemoSeeder
 *
 * Seed dummy data untuk Staff Flow 5 (Offering Letter):
 *   - 4 kandidat siap ditawari (status=staff_medical_passed, belum ada hiring)
 *   - 3 kandidat menunggu respon (status=offering, hiring.status=pending)
 *   - 1 kandidat sudah accept (status=offering_accepted, hiring.status=accepted)
 *
 * Setiap kandidat punya: foto profil, dokumen lengkap (CV/KTP/Ijazah),
 * pendidikan, pengalaman, skill, dan riwayat tahap (screening/interview HR/User/
 * assessment/MCU) yg konsisten supaya filter & history page lain tetap koheren.
 */
class StaffOfferingDemoSeeder extends Seeder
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
        $clinic    = Clinic::first();
        $package   = PsikotestPackage::where('is_active', true)->first();

        // ── Download dokumen sample ──
        $this->command->warn('📥 Download dokumen sample...');
        $cvBytes  = $this->fetch(self::SAMPLE_PDF_URL);
        $ktpBytes = $this->fetch(self::SAMPLE_KTP_URL);
        if (! $cvBytes || ! $ktpBytes) {
            $this->command->error('Gagal download dokumen sample. Cek koneksi internet.');
            return;
        }
        $this->command->info('✓ Dokumen sample siap (' . round(strlen($cvBytes) / 1024) . ' KB CV, ' . round(strlen($ktpBytes) / 1024) . ' KB KTP)');

        // ── Definisi 8 kandidat untuk offering ──
        $candidates = [
            // [nama, gender, kota, tgl_lahir, level_edu, kampus, jurusan, thn_lulus, ipk, exp_th, target_state]
            //   target_state: 'ready' | 'offering' | 'accepted'
            ['Arif Budi Santoso',     'male',   'Jakarta',     '1985-04-12', 's2', 'Universitas Indonesia',         'MBA Finance',         2012, 3.85, 13, 'ready'],
            ['Mira Anjani',           'female', 'Bandung',     '1987-08-23', 's2', 'Institut Teknologi Bandung',    'Magister Manajemen',  2013, 3.78, 12, 'ready'],
            ['Rendi Hartono',         'male',   'Surabaya',    '1986-11-05', 's1', 'Universitas Airlangga',         'Akuntansi',           2010, 3.66, 14, 'ready'],
            ['Nadia Safitri',         'female', 'Yogyakarta',  '1988-02-19', 's1', 'Universitas Gadjah Mada',       'Manajemen SDM',       2011, 3.72, 13, 'ready'],

            ['Bagus Wicaksana',       'male',   'Tangerang',   '1985-07-09', 's2', 'Universitas Padjadjaran',       'Magister Akuntansi',  2012, 3.80, 14, 'offering'],
            ['Tirta Maharani',        'female', 'Bekasi',      '1987-03-27', 's1', 'Universitas Diponegoro',        'Marketing',           2011, 3.74, 13, 'offering'],
            ['Yusuf Maulana',         'male',   'Semarang',    '1986-10-16', 's1', 'Institut Teknologi Sepuluh Nopember', 'Teknik Industri', 2010, 3.62, 13, 'offering'],

            ['Renata Puspita',        'female', 'Denpasar',    '1988-05-31', 's2', 'Universitas Udayana',           'Magister Hukum',      2014, 3.83, 11, 'accepted'],
        ];

        $skills = [
            'Leadership','Strategic Planning','Financial Reporting','Microsoft Office','Bahasa Inggris',
            'Stakeholder Management','Project Management','Negotiation','Data Analysis','Public Speaking',
            'Risk Management','Budgeting','Coaching','SAP','Power BI','Decision Making',
        ];
        $companyNames = ['PT Sinar Abadi','PT Karya Mandala','PT Globalindo Nusantara','PT Mitra Persada','PT Cipta Sentosa','PT Andalan Prima'];
        $positions    = ['Senior Manager','Department Head','Lead Specialist','Senior Supervisor','Senior Analyst'];

        // ── Bersihkan data offering demo lama (kalau ada) ──
        // User pakai SoftDeletes — wajib withTrashed() + forceDelete() supaya
        // baris benar-benar hilang dari DB (unique email constraint tidak nyangkut).
        $this->command->warn('🧹 Bersihkan demo offering lama...');
        $oldEmails  = collect($candidates)->map(fn($c) => $this->makeEmail($c[0]))->all();
        $oldUserIds = User::withTrashed()->whereIn('email', $oldEmails)->pluck('id');
        if ($oldUserIds->count()) {
            $oldAppIds = Application::whereIn('user_id', $oldUserIds)->pluck('id');
            Hiring::whereIn('application_id', $oldAppIds)->delete();
            MedicalCheckup::whereIn('application_id', $oldAppIds)->delete();
            PsikotestSession::whereIn('application_id', $oldAppIds)->delete();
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

        $count = ['ready' => 0, 'offering' => 0, 'accepted' => 0];

        DB::transaction(function () use ($candidates, $jobs, $applicantRole, $cvBytes, $ktpBytes, $skills, $companyNames, $positions, $hrdUserId, $clinic, $package, &$count) {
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

                // Foto profil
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
                    'bio'         => "Profesional senior dengan {$expYears}+ tahun pengalaman, lulusan {$eduSchool}.",
                ]);

                ApplicantAddress::create([
                    'user_id'      => $user->id,
                    'address_type' => 'domicile',
                    'address'      => "Jl. Mawar No. " . (15 + $i) . ", {$city}",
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

                // Pengalaman 2-4 record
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
                        'description'    => 'Memimpin tim, menyusun strategi, dan koordinasi lintas departemen.',
                        'location'       => $city,
                    ]);
                    $start = $end ? $end->copy()->addDay() : $start;
                }

                // Skills (5-7)
                $picked = array_rand($skills, mt_rand(5, 7));
                foreach ((array) $picked as $idx) {
                    ApplicantSkill::firstOrCreate(
                        ['user_id' => $user->id, 'skill_name' => $skills[$idx]],
                        ['skill_level' => $idx < 3 ? 'advanced' : ($idx < 5 ? 'intermediate' : 'basic')]
                    );
                }

                // Documents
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

                // Application + walkthrough flow staff sampai stage offering
                $job = $jobs[$i % $jobs->count()];
                $appliedAt = now()->subDays(mt_rand(20, 40));
                $app = Application::create([
                    'user_id'         => $user->id,
                    'job_position_id' => $job->id,
                    'status'          => 'applied',
                    'cover_letter'    => "Dengan {$expYears}+ tahun pengalaman senior, saya percaya dapat berkontribusi nyata pada {$job->title} di {$job->company->name}.",
                    'applied_at'      => $appliedAt,
                ]);

                $this->walkthroughToOffering($app, $target, $hrdUserId, $clinic, $package, $job, $appliedAt);
                $count[$target]++;

                $tag = match($target) {
                    'ready'    => '📋 Siap Tawar',
                    'offering' => '✉️  Pending Respon',
                    'accepted' => '✅ Sudah Accept',
                };
                $this->command->info(sprintf("  ✓ %s %-22s → %s @ %s", $tag, $name, $job->title, $job->company->name));
            }
        });

        $this->command->info('');
        $this->command->info("✅ Selesai. Kunjungi /hrd/staff/offering untuk lihat hasilnya:");
        $this->command->info("   • {$count['ready']} kandidat di tab 'Siap Terbit Offering'");
        $this->command->info("   • {$count['offering']} kandidat di tab 'Pending Respon'");
        $this->command->info("   • {$count['accepted']} kandidat sudah accept (akan tampil di tab 'Siap Kontrak' / Stage 6)");
        $this->command->info("   Login kandidat: <nama>.offering@example.com / password123");
    }

    /**
     * Walkthrough application dari status='applied' sampai status target tahap 5.
     * Mengisi semua intermediate records (screening, interview HR/User, assessment, MCU)
     * agar history di stage lain tetap konsisten.
     */
    private function walkthroughToOffering(Application $app, string $target, int $hrdUserId, ?Clinic $clinic, ?PsikotestPackage $package, JobPosition $job, Carbon $appliedAt): void
    {
        $t = $appliedAt->copy();

        // Stage 1: Screening (passed)
        $t->addDays(mt_rand(1, 2));
        Screening::create([
            'application_id' => $app->id,
            'screened_by'    => $hrdUserId,
            'result'         => 'passed',
            'notes'          => 'Dokumen lengkap, profil sesuai kriteria senior position.',
            'score'          => mt_rand(80, 95),
            'created_at'     => $t,
            'updated_at'     => $t,
        ]);
        $this->logStatus($app, 'applied', 'screening_passed', 'Lulus Pre Screening Staff', $t);

        // Stage 2: Interview HR (passed)
        $t->addDays(mt_rand(2, 4));
        $ivHr = Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'hr',
            'scheduled_at'   => $t,
            'location'       => 'Ruang Meeting Lt.5, Kantor Pusat',
            'notes'          => 'Interview HR - culture fit & kompensasi',
            'status'         => 'completed',
            'created_at'     => $t->copy()->subDays(2),
            'updated_at'     => $t,
        ]);
        InterviewResult::create([
            'interview_id'        => $ivHr->id,
            'interviewer_id'      => $hrdUserId,
            'total_score'         => mt_rand(80, 92),
            'communication_score' => mt_rand(80, 95),
            'technical_score'     => mt_rand(78, 90),
            'attitude_score'      => mt_rand(85, 95),
            'recommendation'      => 'pass',
            'notes'               => 'Komunikasi baik, alignment dengan culture perusahaan.',
            'created_at'          => $t,
            'updated_at'          => $t,
        ]);
        $this->logStatus($app, 'screening_passed', 'interview_hr', 'Interview HR dijadwalkan', $t->copy()->subDays(2));
        $this->logStatus($app, 'interview_hr', 'interview_hr_passed', 'Lulus Interview HR Staff', $t);

        // Stage 2: Interview User (passed)
        $t->addDays(mt_rand(2, 4));
        $ivUser = Interview::create([
            'application_id' => $app->id,
            'interview_type' => 'user',
            'scheduled_at'   => $t,
            'location'       => 'https://meet.google.com/staff-interview-' . $app->id,
            'notes'          => 'Interview User dengan calon atasan langsung',
            'status'         => 'completed',
            'created_at'     => $t->copy()->subDays(2),
            'updated_at'     => $t,
        ]);
        InterviewResult::create([
            'interview_id'        => $ivUser->id,
            'interviewer_id'      => $hrdUserId,
            'total_score'         => mt_rand(82, 94),
            'communication_score' => mt_rand(80, 92),
            'technical_score'     => mt_rand(85, 95),
            'attitude_score'      => mt_rand(82, 92),
            'recommendation'      => 'pass',
            'notes'               => 'Technical & domain knowledge sangat memadai. Recommended.',
            'created_at'          => $t,
            'updated_at'          => $t,
        ]);
        $this->logStatus($app, 'interview_hr_passed', 'interview_user', 'Interview User dijadwalkan', $t->copy()->subDays(2));
        $this->logStatus($app, 'interview_user', 'assessment', 'Lulus Interview User Staff — siap Assessment', $t);

        // Stage 3: Assessment (passed)
        $t->addDays(mt_rand(2, 3));
        if ($package) {
            PsikotestSession::create([
                'application_id'      => $app->id,
                'package_id'          => $package->id,
                'assigned_by'         => $hrdUserId,
                'status'              => 'completed',
                'started_at'          => $t->copy()->subHours(2),
                'completed_at'        => $t,
                'expires_at'          => $t->copy()->addDay(),
                'score'               => mt_rand(75, 92),
                'total_correct'       => mt_rand(35, 48),
                'total_questions'     => 50,
                'result'              => 'pass',
                'result_released_at'  => $t->copy()->addHours(2),
                'released_by'         => $hrdUserId,
                'notes'               => 'Assessment passed dengan skor di atas threshold.',
                'created_at'          => $t->copy()->subDay(),
                'updated_at'          => $t,
            ]);
        }
        $this->logStatus($app, 'assessment', 'assessment_passed', 'Lulus Assessment Staff', $t);

        // Stage 4: MCU (fit)
        $t->addDays(mt_rand(3, 5));
        MedicalCheckup::create([
            'application_id' => $app->id,
            'scheduled_by'   => $hrdUserId,
            'clinic_id'      => $clinic?->id,
            'scheduled_date' => $t,
            'clinic_name'    => $clinic?->name ?? 'Klinik Mitra Sehat',
            'clinic_address' => $clinic?->address ?? 'Jl. Sudirman No. 1, Jakarta',
            'clinic_phone'   => $clinic?->phone ?? '021-5550100',
            'status'         => 'completed',
            'result'         => 'fit',
            'result_notes'   => 'Hasil pemeriksaan: FIT untuk bekerja. Tidak ada kondisi medis yang membatasi.',
            'created_at'     => $t->copy()->subDays(3),
            'updated_at'     => $t,
        ]);
        $this->logStatus($app, 'assessment_passed', 'staff_medical', 'MCU Staff dijadwalkan', $t->copy()->subDays(3));
        $this->logStatus($app, 'staff_medical', 'staff_medical_passed', 'Lulus MCU Staff', $t);
        $app->update(['status' => 'staff_medical_passed']);

        if ($target === 'ready') {
            return; // Stop di sini — kandidat siap di-issue offering
        }

        // Stage 5: Offering issued
        $t->addDays(mt_rand(1, 3));
        $offered = mt_rand($job->salary_min ?? 15000000, $job->salary_max ?? 30000000);
        $hiring = Hiring::create([
            'application_id'   => $app->id,
            'hired_by'         => $hrdUserId,
            'position'         => $job->title,
            'offered_salary'   => $offered,
            'salary'           => $offered,
            'start_date'       => $t->copy()->addDays(14)->toDateString(),
            'offering_date'    => $t,
            'offering_expires' => $t->copy()->addDays(7),
            'offering_notes'   => "Offering Letter untuk posisi {$job->title} di {$job->company->name}. Mohon konfirmasi paling lambat 7 hari sejak tanggal terbit.",
            'position_type'    => 'staff',
            'status'           => $target === 'accepted' ? 'accepted' : 'pending',
            'email_sent'       => true,
            'invitation_sent_at' => $t,
            'invitation_sent_to' => $app->user->email,
            'created_at'       => $t,
            'updated_at'       => $t,
        ]);
        $this->logStatus($app, 'staff_medical_passed', 'offering', 'Offering Letter dikirim', $t);

        if ($target === 'offering') {
            $app->update(['status' => 'offering']);
            return;
        }

        // target = 'accepted' — kandidat sudah respon accept
        $t->addDays(mt_rand(1, 4));
        $hiring->update([
            'status'     => 'accepted',
            'updated_at' => $t,
        ]);
        $this->logStatus($app, 'offering', 'offering_accepted', 'Kandidat menerima offering letter', $t);
        $app->update(['status' => 'offering_accepted']);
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
        return strtolower(str_replace([' ', '.'], ['.', ''], $name)) . '.offering@example.com';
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
            'Denpasar'    => 'Bali',
            'Tangerang'   => 'Banten',
            'Bekasi'      => 'Jawa Barat',
        ][$city] ?? 'Indonesia';
    }
}
