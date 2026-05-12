<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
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

/**
 * Reset data pelamar lalu seed 20 kandidat baru
 * dengan dokumen (CV, KTP, Ijazah) yang DIDOWNLOAD dari URL publik.
 *
 *  php artisan db:seed --class=NonStaffFreshSeeder
 */
class NonStaffFreshSeeder extends Seeder
{
    private const SAMPLE_PDF_URL = 'https://www.orimi.com/pdf-test.pdf';
    private const SAMPLE_KTP_URL = 'https://placehold.co/856x540/EAEAEA/333333/png?text=KTP+SAMPLE';

    public function run(): void
    {
        // ── 1. CLEAN DATA — hapus seluruh data flow & pelamar ────────────
        $this->command->warn('🧹 Membersihkan data pelamar & flow...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $tables = [
            'proctor_activity_logs','proctor_snapshots',
            'psikotest_answers','psikotest_sessions',
            'wa_notifications',
            'candidate_rankings',
            'hiring','offers',
            'assessment_results','assessments',
            'interview_results','interview_panels','interviews',
            'screening_notes','screenings',
            'medical_checkups',
            'application_status_logs','application_documents','applications',
            'applicant_documents','applicant_skills','applicant_experience',
            'applicant_education','applicant_addresses','applicant_profiles',
            'activity_logs','notifications','otp_verifications',
        ];
        foreach ($tables as $t) {
            if (\Schema::hasTable($t)) {
                DB::table($t)->truncate();
            }
        }

        // Hapus user dengan role applicant saja
        $applicantRole = Role::where('slug', 'applicant')->first();
        if ($applicantRole) {
            User::where('role_id', $applicantRole->id)->forceDelete();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Bersihkan file dokumen fisik
        $docDir = storage_path('app/public/documents');
        if (is_dir($docDir)) {
            foreach (glob($docDir . '/*') as $sub) {
                if (is_dir($sub)) {
                    array_map('unlink', glob($sub . '/*'));
                    rmdir($sub);
                }
            }
        }

        $this->command->info('✓ Data & file dokumen berhasil dibersihkan');

        // ── 2. AMBIL JOB NON-STAFF AKTIF ────────────────────────────────
        $jobs = JobPosition::where('position_type', 'non_staff')
            ->where('status', 'active')->get();

        if ($jobs->isEmpty()) {
            $this->command->error('Tidak ada lowongan non-staff aktif. Jalankan NonStaffDemoSeeder dulu.');
            return;
        }
        $this->command->info('✓ Ditemukan ' . $jobs->count() . ' lowongan non-staff aktif');

        // ── 3. SIAPKAN DOKUMEN — DOWNLOAD SEKALI ────────────────────────
        $this->command->warn('📥 Download dokumen sample dari URL...');
        $cvBytes  = $this->fetch(self::SAMPLE_PDF_URL);
        $ktpBytes = $this->fetch(self::SAMPLE_KTP_URL);

        if (!$cvBytes || !$ktpBytes) {
            $this->command->error('Gagal download dokumen sample. Cek koneksi internet.');
            return;
        }
        $this->command->info('✓ Dokumen sample berhasil didownload — CV: ' . strlen($cvBytes) . ' B, KTP: ' . strlen($ktpBytes) . ' B');

        // ── 4. DEFINISI 20 KANDIDAT (Indonesia) ────────────────────────
        $names = [
            ['Budi Santoso',          'male',   'Jakarta',     '1995-04-12'],
            ['Siti Nurhaliza',        'female', 'Bandung',     '1997-08-23'],
            ['Ahmad Rizki Pratama',   'male',   'Surabaya',    '1994-11-05'],
            ['Dewi Lestari',          'female', 'Yogyakarta',  '1996-02-18'],
            ['Andi Wijaya',           'male',   'Medan',       '1993-07-30'],
            ['Maya Sari',             'female', 'Semarang',    '1998-01-14'],
            ['Rudi Hermawan',         'male',   'Bekasi',      '1992-09-09'],
            ['Linda Permata',         'female', 'Tangerang',   '1996-06-21'],
            ['Joko Susilo',           'male',   'Solo',        '1991-12-03'],
            ['Rina Anggraini',        'female', 'Malang',      '1997-03-27'],
            ['Bayu Saputra',          'male',   'Denpasar',    '1995-10-15'],
            ['Putri Ramadhani',       'female', 'Makassar',    '1999-05-08'],
            ['Hendra Kurniawan',      'male',   'Palembang',   '1990-08-11'],
            ['Indah Cahyani',         'female', 'Bogor',       '1996-04-19'],
            ['Eko Prasetyo',          'male',   'Depok',       '1994-02-26'],
            ['Yulia Handayani',       'female', 'Cirebon',     '1998-09-17'],
            ['Fajar Nugroho',         'male',   'Pekanbaru',   '1993-11-22'],
            ['Anita Wulandari',       'female', 'Pontianak',   '1997-07-04'],
            ['Surya Darmawan',        'male',   'Banjarmasin', '1995-12-30'],
            ['Mega Sintia',           'female', 'Manado',      '1998-06-13'],
        ];

        $educationLevels = ['sma','smk','d3','s1','s1','s1'];
        $institutions    = ['Universitas Indonesia','ITB','UGM','Universitas Airlangga','Universitas Brawijaya','UNDIP','SMK Negeri 1 Jakarta','SMA Negeri 3 Bandung','Politeknik Negeri Bandung','Universitas Padjadjaran'];
        $majors          = ['Teknik Informatika','Manajemen','Akuntansi','Sistem Informasi','Teknik Industri','Administrasi Bisnis','Desain Komunikasi Visual','Ilmu Komunikasi','Teknik Mesin','Pemasaran'];
        $skills          = ['Microsoft Office','Komunikasi','Bahasa Inggris','Kepemimpinan','Manajemen Waktu','Problem Solving','Adobe Photoshop','SQL','Customer Service','Negosiasi'];

        $count = 0;
        foreach ($names as $i => [$name, $gender, $city, $birthDate]) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';
            $nik   = '32' . str_pad((string)mt_rand(0, 99999999999999), 14, '0', STR_PAD_LEFT);

            // ── User
            $user = User::create([
                'name'              => $name,
                'email'             => $email,
                'nik'               => $nik,
                'password'          => Hash::make('password123'),
                'role_id'           => $applicantRole->id,
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            // ── Foto profil dari randomuser.me (gender-aware)
            $photoPath = null;
            $folder = $gender === 'female' ? 'women' : 'men';
            $photoIdx = ($user->id % 99) + 1;
            $photoBytes = $this->fetch("https://randomuser.me/api/portraits/{$folder}/{$photoIdx}.jpg");
            if ($photoBytes && strlen($photoBytes) > 500) {
                $photoPath = "documents/{$user->id}/photo.jpg";
                Storage::disk('public')->put($photoPath, $photoBytes);
            }

            // ── Profile
            ApplicantProfile::create([
                'user_id'     => $user->id,
                'phone'       => '0812' . mt_rand(10000000, 99999999),
                'birth_place' => $city,
                'birth_date'  => $birthDate,
                'gender'      => $gender,
                'photo'       => $photoPath,
                'bio'         => "Saya {$name} dari {$city}, lulusan dengan etos kerja tinggi dan siap berkontribusi.",
            ]);

            // ── Address
            ApplicantAddress::create([
                'user_id'      => $user->id,
                'address_type' => 'domicile',
                'address'      => "Jl. Contoh No. " . ($i + 1) . ", " . $city,
                'city'         => $city,
                'province'     => $this->cityToProvince($city),
                'postal_code'  => str_pad((string)mt_rand(10000, 99999), 5, '0'),
                'is_primary'   => true,
            ]);

            // ── Education (1-2 record)
            $eduCount = mt_rand(1, 2);
            for ($e = 0; $e < $eduCount; $e++) {
                ApplicantEducation::create([
                    'user_id'         => $user->id,
                    'education_level' => $educationLevels[array_rand($educationLevels)],
                    'institution_name'=> $institutions[array_rand($institutions)],
                    'field_of_study'  => $majors[array_rand($majors)],
                    'graduation_year' => mt_rand(2014, 2022),
                    'gpa'             => round(mt_rand(280, 380) / 100, 2),
                ]);
            }

            // ── Experience (0-2 record)
            $expCount = mt_rand(0, 2);
            for ($x = 0; $x < $expCount; $x++) {
                $start = Carbon::now()->subYears(mt_rand(1, 5))->subMonths(mt_rand(0, 11));
                $end   = $start->copy()->addMonths(mt_rand(6, 30));
                ApplicantExperience::create([
                    'user_id'        => $user->id,
                    'company_name'   => 'PT ' . ['Maju Jaya','Sumber Makmur','Karya Mandiri','Berkah Abadi','Sentosa Sejahtera'][array_rand(['a','b','c','d','e'])],
                    'position_title' => ['Staff Operasional','Admin','Customer Service','Sales Executive','Operator'][mt_rand(0, 4)],
                    'start_date'     => $start->toDateString(),
                    'end_date'       => $end->toDateString(),
                    'is_current'     => false,
                    'description'    => 'Bertanggung jawab terhadap pekerjaan harian sesuai SOP perusahaan.',
                    'location'       => $city,
                ]);
            }

            // ── Skills (3-5)
            $picked = array_rand($skills, mt_rand(3, 5));
            foreach ((array)$picked as $idx) {
                ApplicantSkill::firstOrCreate(
                    ['user_id' => $user->id, 'skill_name' => $skills[$idx]],
                    ['skill_level' => ['basic','intermediate','advanced'][mt_rand(0, 2)]]
                );
            }

            // ── Documents — simpan file fisik dari bytes yg sudah didownload
            $userDir = "documents/{$user->id}";
            $cvPath  = "{$userDir}/cv.pdf";
            $ktpPath = "{$userDir}/ktp.png";
            $ijaPath = "{$userDir}/ijazah.pdf";

            Storage::disk('public')->put($cvPath,  $cvBytes);
            Storage::disk('public')->put($ktpPath, $ktpBytes);
            Storage::disk('public')->put($ijaPath, $cvBytes); // pakai pdf yg sama

            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'cv',
                'document_name' => 'CV - ' . $name,
                'file_path'     => $cvPath,
                'file_size'     => strlen($cvBytes),
            ]);
            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'ktp',
                'document_name' => 'KTP - ' . $name,
                'file_path'     => $ktpPath,
                'file_size'     => strlen($ktpBytes),
            ]);
            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'ijazah',
                'document_name' => 'Ijazah - ' . $name,
                'file_path'     => $ijaPath,
                'file_size'     => strlen($cvBytes),
            ]);

            // ── Apply ke job non-staff (round-robin)
            $job = $jobs[$i % $jobs->count()];
            Application::create([
                'user_id'         => $user->id,
                'job_position_id' => $job->id,
                'status'          => 'applied',
                'cover_letter'    => "Dengan hormat, saya {$name} tertarik pada posisi {$job->title}. Saya percaya pengalaman dan keahlian saya sesuai dengan kebutuhan perusahaan.",
                'applied_at'      => now()->subDays(mt_rand(0, 7)),
            ]);

            $count++;
            $this->command->info("  [{$count}/20] ✓ {$name} → {$job->title}");
        }

        $this->command->info('');
        $this->command->info("✅ Selesai — {$count} kandidat non-staff berhasil di-seed.");
        $this->command->info("   Login default: password = password123");
    }

    /**
     * Download file dari URL — return bytes atau null.
     */
    private function fetch(string $url): ?string
    {
        try {
            $r = Http::withOptions([
                'verify'          => false,
                'allow_redirects' => true,
            ])->withHeaders(['User-Agent' => 'Mozilla/5.0 RecruitSys-Seeder'])
              ->timeout(30)->get($url);

            if (!$r->successful() || strlen($r->body()) < 100) {
                $this->command->warn("  ! HTTP {$r->status()} dari {$url} — fallback ke cURL");
                return $this->fetchViaCurl($url);
            }
            return $r->body();
        } catch (\Throwable $e) {
            $this->command->warn("  ! Gagal fetch {$url} via Http: " . $e->getMessage() . " — fallback ke cURL");
            return $this->fetchViaCurl($url);
        }
    }

    private function fetchViaCurl(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 RecruitSys-Seeder',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($body === false || $code >= 400 || strlen((string)$body) < 100) {
            $this->command->error("  ✗ cURL gagal {$url} (code {$code}): {$err}");
            return null;
        }
        return $body;
    }

    private function cityToProvince(string $city): string
    {
        $map = [
            'Jakarta'=>'DKI Jakarta','Bandung'=>'Jawa Barat','Surabaya'=>'Jawa Timur',
            'Yogyakarta'=>'DI Yogyakarta','Medan'=>'Sumatera Utara','Semarang'=>'Jawa Tengah',
            'Bekasi'=>'Jawa Barat','Tangerang'=>'Banten','Solo'=>'Jawa Tengah',
            'Malang'=>'Jawa Timur','Denpasar'=>'Bali','Makassar'=>'Sulawesi Selatan',
            'Palembang'=>'Sumatera Selatan','Bogor'=>'Jawa Barat','Depok'=>'Jawa Barat',
            'Cirebon'=>'Jawa Barat','Pekanbaru'=>'Riau','Pontianak'=>'Kalimantan Barat',
            'Banjarmasin'=>'Kalimantan Selatan','Manado'=>'Sulawesi Utara',
        ];
        return $map[$city] ?? '-';
    }
}
