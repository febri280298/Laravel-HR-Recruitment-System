<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use App\Models\JobPosition;
use App\Models\JobCategory;
use App\Models\Department;
use App\Models\Company;
use App\Models\Application;
use App\Models\ApplicantProfile;
use App\Models\ApplicantAddress;
use App\Models\ApplicantEducation;
use App\Models\ApplicantExperience;
use App\Models\ApplicantSkill;
use App\Models\ApplicantDocument;

/**
 *  php artisan db:seed --class=StaffFreshSeeder
 *
 * Seed:
 *   - 9 staff job positions tersebar di 3 perusahaan (BTI / BTP / RIM)
 *   - 20 kandidat staff dengan dokumen lengkap (CV, KTP, Ijazah, Foto Profil)
 *   - Status awal: applied (siap di tahap Pre Screening Staff)
 */
class StaffFreshSeeder extends Seeder
{
    private const SAMPLE_PDF_URL = 'https://www.orimi.com/pdf-test.pdf';
    private const SAMPLE_KTP_URL = 'https://placehold.co/856x540/EAEAEA/333333/png?text=KTP+SAMPLE';

    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        if (! $applicantRole) {
            $this->command->error('Role applicant tidak ada.');
            return;
        }

        // ── 1. Pastikan staff jobs tersedia di 3 perusahaan ──
        $this->command->warn('💼 Setup staff job positions...');
        $this->ensureStaffJobs();

        $jobs = JobPosition::where('position_type', 'staff')->where('status','active')->get();
        $this->command->info('✓ ' . $jobs->count() . ' staff jobs aktif');

        // ── 2. Download dokumen sample sekali ──
        $this->command->warn('📥 Download dokumen sample...');
        $cvBytes  = $this->fetch(self::SAMPLE_PDF_URL);
        $ktpBytes = $this->fetch(self::SAMPLE_KTP_URL);
        if (! $cvBytes || ! $ktpBytes) {
            $this->command->error('Gagal download dokumen sample.');
            return;
        }
        $this->command->info('✓ Dokumen sample siap');

        // ── 3. Definisi 20 kandidat staff (level senior/managerial) ──
        $candidates = [
            ['Aditya Wirawan',       'male',   'Jakarta',     '1986-05-12', 's2', 'Universitas Indonesia',         'MBA',                       2014, 3.85, 10],
            ['Sari Wulandari',       'female', 'Jakarta',     '1987-09-04', 's2', 'Universitas Gadjah Mada',       'Magister Manajemen',        2013, 3.78, 11],
            ['Rangga Permana',       'male',   'Bandung',     '1985-03-19', 's1', 'Institut Teknologi Bandung',    'Teknik Informatika',        2008, 3.65, 13],
            ['Ratna Kurnia',         'female', 'Surabaya',    '1988-11-23', 's1', 'Universitas Airlangga',         'Manajemen',                 2011, 3.72, 12],
            ['Bayu Wicaksono',       'male',   'Yogyakarta',  '1984-07-30', 's2', 'Universitas Padjadjaran',       'Magister Akuntansi',        2010, 3.80, 14],
            ['Dewi Anggraini',       'female', 'Semarang',    '1989-02-14', 's1', 'Universitas Diponegoro',        'Akuntansi',                 2012, 3.68, 11],
            ['Hendra Setiawan',      'male',   'Medan',       '1986-12-08', 's1', 'Universitas Sumatera Utara',    'Teknik Mesin',              2010, 3.55, 13],
            ['Lina Maharani',        'female', 'Bekasi',      '1987-04-17', 's2', 'Universitas Indonesia',         'Magister Hukum',            2013, 3.82, 12],
            ['Yudha Pratama',        'male',   'Tangerang',   '1985-08-25', 's1', 'Institut Teknologi Sepuluh Nopember','Teknik Industri',      2009, 3.60, 14],
            ['Astri Pertiwi',        'female', 'Solo',        '1988-06-11', 's1', 'Universitas Sebelas Maret',     'Psikologi',                 2011, 3.75, 12],
            ['Doni Kurniawan',       'male',   'Malang',      '1986-10-29', 's2', 'Universitas Brawijaya',         'Magister Teknik',           2013, 3.70, 13],
            ['Indri Sulistyowati',   'female', 'Denpasar',    '1989-01-15', 's1', 'Universitas Udayana',           'Akuntansi',                 2012, 3.66, 11],
            ['Fadli Rahman',         'male',   'Makassar',    '1985-09-22', 's1', 'Universitas Hasanuddin',        'Manajemen',                 2009, 3.58, 14],
            ['Kartika Sari',         'female', 'Palembang',   '1987-03-08', 's1', 'Universitas Sriwijaya',         'Hukum',                     2010, 3.62, 13],
            ['Reza Pahlevi',         'male',   'Bogor',       '1986-07-16', 's2', 'Institut Pertanian Bogor',      'Magister Manajemen',        2014, 3.88, 11],
            ['Vanya Larasati',       'female', 'Depok',       '1988-12-03', 's1', 'Universitas Indonesia',         'Marketing',                 2011, 3.74, 12],
            ['Galih Saputra',        'male',   'Cirebon',     '1985-05-27', 's1', 'Universitas Padjadjaran',       'Teknik Sipil',              2009, 3.50, 14],
            ['Tania Rahmadhani',     'female', 'Pekanbaru',   '1989-08-18', 's1', 'Universitas Riau',              'Akuntansi',                 2012, 3.70, 11],
            ['Rangga Maulana',       'male',   'Pontianak',   '1986-11-09', 's1', 'Universitas Tanjungpura',       'Teknik Elektro',            2010, 3.55, 13],
            ['Nadia Permata Sari',   'female', 'Banjarmasin', '1987-04-30', 's2', 'Universitas Lambung Mangkurat', 'Magister SDM',              2013, 3.78, 12],
        ];

        $skills = [
            'Leadership','Strategic Planning','Microsoft Office','Bahasa Inggris','Manajemen Tim',
            'Analytical Thinking','Communication','Project Management','Problem Solving','Negosiasi',
            'Public Speaking','Decision Making','Coaching','Risk Management','Budgeting',
            'Data Analysis','SAP','Power BI','Stakeholder Management','Change Management',
        ];
        $companyNames = ['PT Mitra Sukses','PT Globalindo','PT Karya Mandiri','PT Andalan Prima','PT Sentosa Jaya','PT Cipta Mandala','PT Maju Berkembang','PT Bina Persada'];
        $positions    = ['Senior Manager','Senior Supervisor','Department Head','Section Head','Lead Specialist','Senior Analyst'];

        // ── 4. Bersihkan kandidat staff lama (kalau ada) ──
        $this->command->warn('🧹 Bersihkan staff applications lama...');
        $oldStaffApps = Application::whereHas('job', fn($q) => $q->where('position_type','staff'))->pluck('id');
        Application::whereIn('id', $oldStaffApps)->delete();
        $this->command->info('✓ ' . $oldStaffApps->count() . ' staff applications lama dihapus');

        $count = 0;
        foreach ($candidates as $i => [$name, $gender, $city, $birth, $eduLevel, $eduSchool, $eduMajor, $eduYear, $eduGpa, $expYears]) {
            $email = strtolower(str_replace(' ', '.', $name)) . '.staff@example.com';
            $nik   = '34' . str_pad((string)mt_rand(0, 99999999999999), 14, '0', STR_PAD_LEFT);

            // Cek duplicate by email
            if (User::where('email', $email)->exists()) {
                $this->command->warn("  ! {$name} sudah ada — skip");
                continue;
            }

            $user = User::create([
                'name'              => $name,
                'email'             => $email,
                'nik'               => $nik,
                'password'          => Hash::make('password123'),
                'role_id'           => $applicantRole->id,
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            // ── Foto profil (gender-aware)
            $folder = $gender === 'female' ? 'women' : 'men';
            $photoIdx = ($user->id % 99) + 1;
            $photoBytes = $this->fetch("https://randomuser.me/api/portraits/{$folder}/{$photoIdx}.jpg");
            $photoPath = null;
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
                'address'      => "Jl. Kebon Jeruk No. " . (20 + $i) . ", {$city}",
                'city'         => $city,
                'province'     => $this->cityToProvince($city),
                'postal_code'  => str_pad((string)mt_rand(10000, 99999), 5, '0'),
                'is_primary'   => true,
            ]);

            // Pendidikan utama
            ApplicantEducation::create([
                'user_id'         => $user->id,
                'education_level' => $eduLevel,
                'institution_name'=> $eduSchool,
                'field_of_study'  => $eduMajor,
                'graduation_year' => $eduYear,
                'gpa'             => $eduGpa,
            ]);
            // Optional: S1 prerequisite kalau S2
            if ($eduLevel === 's2') {
                ApplicantEducation::create([
                    'user_id'         => $user->id,
                    'education_level' => 's1',
                    'institution_name'=> $eduSchool,
                    'field_of_study'  => $eduMajor,
                    'graduation_year' => $eduYear - 4,
                    'gpa'             => round($eduGpa - 0.05, 2),
                ]);
            }

            // Pengalaman: 2-4 record sesuai expYears
            $expCount = mt_rand(2, 4);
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
                    'description'    => 'Memimpin tim, menetapkan strategi departemen, & berkoordinasi lintas fungsi.',
                    'location'       => $city,
                ]);
                $start = $end ? $end->copy()->addDay() : $start;
            }

            // Skills 5-7
            $skillCount = mt_rand(5, 7);
            $picked = (array) array_rand($skills, $skillCount);
            foreach ($picked as $idx) {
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
            Storage::disk('public')->put($cvPath,  $cvBytes);
            Storage::disk('public')->put($ktpPath, $ktpBytes);
            Storage::disk('public')->put($ijaPath, $cvBytes);

            ApplicantDocument::create(['user_id'=>$user->id,'document_type'=>'cv',    'document_name'=>'CV - '.$name,    'file_path'=>$cvPath, 'file_size'=>strlen($cvBytes)]);
            ApplicantDocument::create(['user_id'=>$user->id,'document_type'=>'ktp',   'document_name'=>'KTP - '.$name,   'file_path'=>$ktpPath,'file_size'=>strlen($ktpBytes)]);
            ApplicantDocument::create(['user_id'=>$user->id,'document_type'=>'ijazah','document_name'=>'Ijazah - '.$name,'file_path'=>$ijaPath,'file_size'=>strlen($cvBytes)]);

            // Apply ke staff job (round-robin) status: applied
            $job = $jobs[$i % $jobs->count()];
            Application::create([
                'user_id'         => $user->id,
                'job_position_id' => $job->id,
                'status'          => 'applied',
                'cover_letter'    => "Dengan {$expYears}+ tahun pengalaman di posisi senior, saya percaya dapat membawa kontribusi nyata pada {$job->title} di {$job->company->name}.",
                'applied_at'      => now()->subHours(mt_rand(1, 48)),
            ]);

            $count++;
            $this->command->info(sprintf("  ✓ [%2d/20] %-22s → %s @ %s", $count, $name, $job->title, $job->company->name));
        }

        $this->command->info('');
        $this->command->info("✅ Selesai — {$count} kandidat staff siap di-Pre Screening.");
        $this->command->info('   Login: <nama.lengkap>.staff@example.com / password123');
    }

    private function ensureStaffJobs(): void
    {
        $companies = Company::pluck('id','code'); // BTI, BTP, RIM
        $cats = JobCategory::pluck('id','slug');

        $defaults = [
            // [code, title, company_code, dept_code, category_slug, salary_min, salary_max, location]
            ['BTI-MGR-IT',  'IT Manager',                 'BTI', 'IT',  'engineering-it',     22000000, 32000000, 'Jakarta'],
            ['BTI-MGR-FIN', 'Finance Manager',            'BTI', 'FIN', 'finance-accounting', 25000000, 35000000, 'Jakarta'],
            ['BTI-MGR-HR',  'HR Manager',                 'BTI', 'OPS', 'finance-accounting', 20000000, 28000000, 'Jakarta'],
            ['BTP-MGR-PROD','Production Manager',         'BTP', 'OPS', 'operations-logistics', 24000000, 34000000, 'Bekasi'],
            ['BTP-MGR-MKT', 'Marketing Manager',          'BTP', 'MKT', 'marketing-creative', 23000000, 32000000, 'Tangerang'],
            ['BTP-SPV-QC',  'QC Senior Supervisor',       'BTP', 'OPS', 'operations-logistics', 16000000, 22000000, 'Bekasi'],
            ['RIM-MGR-SLS', 'Sales Manager',              'RIM', 'MKT', 'marketing-creative', 25000000, 35000000, 'Jakarta'],
            ['RIM-MGR-FIN', 'Senior Finance Controller',  'RIM', 'FIN', 'finance-accounting', 28000000, 38000000, 'Jakarta'],
            ['RIM-SPV-OPS', 'Operations Senior Supervisor','RIM','OPS', 'operations-logistics', 18000000, 25000000, 'Jakarta'],
        ];

        // Pastikan dept yg dipakai
        foreach (['IT','FIN','OPS','MKT'] as $deptCode) {
            Department::firstOrCreate(['code'=>$deptCode], [
                'name'   => match($deptCode) { 'IT'=>'Teknologi Informasi','FIN'=>'Keuangan & Akuntansi','OPS'=>'Operasional','MKT'=>'Marketing & Sales', default=>$deptCode },
                'status' => 'active',
            ]);
        }
        $depts = Department::pluck('id','code');

        $created = 0;
        foreach ($defaults as [$code, $title, $coCode, $deptCode, $catSlug, $sMin, $sMax, $loc]) {
            $existing = JobPosition::where('code', $code)->first();
            if ($existing) continue;
            JobPosition::create([
                'title'           => $title,
                'code'            => $code,
                'company_id'      => $companies[$coCode] ?? $companies->first(),
                'department_id'   => $depts[$deptCode] ?? $depts->first(),
                'category_id'     => $cats[$catSlug] ?? 1,
                'position_type'   => 'staff',
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => $loc,
                'quota'           => 1,
                'salary_min'      => $sMin,
                'salary_max'      => $sMax,
                'open_date'       => now()->subDays(7),
                'close_date'      => now()->addDays(30),
                'status'          => 'active',
                'description'     => "Memimpin & mengelola fungsi {$title} di perusahaan, bertanggung jawab terhadap KPI departemen.",
            ]);
            $created++;
        }
        if ($created) $this->command->info("  ✓ {$created} staff job baru dibuat");
    }

    private function fetch(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 RecruitSys',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body === false || $code >= 400 || strlen((string)$body) < 100) return null;
        return $body;
    }

    private function cityToProvince(string $city): string
    {
        return [
            'Jakarta'=>'DKI Jakarta','Bandung'=>'Jawa Barat','Surabaya'=>'Jawa Timur',
            'Yogyakarta'=>'DI Yogyakarta','Medan'=>'Sumatera Utara','Semarang'=>'Jawa Tengah',
            'Bekasi'=>'Jawa Barat','Tangerang'=>'Banten','Solo'=>'Jawa Tengah',
            'Malang'=>'Jawa Timur','Denpasar'=>'Bali','Makassar'=>'Sulawesi Selatan',
            'Palembang'=>'Sumatera Selatan','Bogor'=>'Jawa Barat','Depok'=>'Jawa Barat',
            'Cirebon'=>'Jawa Barat','Pekanbaru'=>'Riau','Pontianak'=>'Kalimantan Barat',
            'Banjarmasin'=>'Kalimantan Selatan','Manado'=>'Sulawesi Utara',
        ][$city] ?? '-';
    }
}
