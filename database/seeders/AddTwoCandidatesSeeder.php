<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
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
 *  php artisan db:seed --class=AddTwoCandidatesSeeder
 *
 * Tambah 2 kandidat baru ke pipeline (status: applied) dengan dokumen
 * di-download dari URL publik. TIDAK menghapus data yang sudah ada.
 */
class AddTwoCandidatesSeeder extends Seeder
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

        $jobs = JobPosition::where('position_type', 'non_staff')->where('status', 'active')->get();
        if ($jobs->isEmpty()) {
            $this->command->error('Tidak ada lowongan non-staff aktif.');
            return;
        }

        $this->command->warn('📥 Download dokumen sample dari URL...');
        $cvBytes  = $this->fetchViaCurl(self::SAMPLE_PDF_URL);
        $ktpBytes = $this->fetchViaCurl(self::SAMPLE_KTP_URL);

        if (! $cvBytes || ! $ktpBytes) {
            $this->command->error('Gagal download dokumen sample. Cek koneksi internet.');
            return;
        }
        $this->command->info('✓ Dokumen sample berhasil didownload');

        // Helper closure ambil foto profil dari randomuser.me
        $fetchPhoto = function (string $gender, int $userId) {
            $folder = $gender === 'female' ? 'women' : 'men';
            $idx    = ($userId % 99) + 1;
            return $this->fetchViaCurl("https://randomuser.me/api/portraits/{$folder}/{$idx}.jpg");
        };

        $newCandidates = [
            [
                'name'        => 'Ratna Sari Dewi',
                'gender'      => 'female',
                'city'        => 'Surakarta',
                'province'    => 'Jawa Tengah',
                'birth'       => '1996-03-22',
                'job_code'    => 'OPS-NS-001',          // Operator Produksi
                'edu_level'   => 's1',
                'edu_school'  => 'Universitas Sebelas Maret',
                'edu_major'   => 'Teknik Industri',
                'edu_year'    => 2019,
                'edu_gpa'     => 3.45,
                'experiences' => [
                    ['PT Sukses Mandiri',  'Quality Control',     '2019-08-01', '2022-03-15'],
                    ['PT Karya Berkembang','Production Operator', '2022-04-01', null],
                ],
                'skills'      => ['Quality Control','Microsoft Office','Komunikasi','Manajemen Waktu'],
                'cover'       => 'Saya tertarik berkontribusi sebagai Operator Produksi, dengan pengalaman 5 tahun di bidang manufaktur dan QC.',
            ],
            [
                'name'        => 'Bagus Pramudya',
                'gender'      => 'male',
                'city'        => 'Bandung',
                'province'    => 'Jawa Barat',
                'birth'       => '1994-07-09',
                'job_code'    => 'IT-002',              // UI/UX Designer
                'edu_level'   => 's1',
                'edu_school'  => 'Institut Teknologi Bandung',
                'edu_major'   => 'Desain Komunikasi Visual',
                'edu_year'    => 2017,
                'edu_gpa'     => 3.72,
                'experiences' => [
                    ['Tokopedia',     'Junior UI Designer',  '2017-09-01', '2020-08-31'],
                    ['Gojek',         'UI/UX Designer',      '2020-09-01', '2023-12-31'],
                    ['Freelance',     'Senior UI Designer',  '2024-01-01', null],
                ],
                'skills'      => ['Figma','Adobe Photoshop','Illustrator','Wireframing','Design System','Komunikasi'],
                'cover'       => 'Dengan 7+ tahun pengalaman desain UI/UX di startup unicorn, saya yakin bisa berkontribusi membangun produk yang user-centric.',
            ],
        ];

        $count = 0;
        foreach ($newCandidates as $i => $c) {
            // Cek duplicate by name
            if (User::where('name', $c['name'])->exists()) {
                $this->command->warn("  ! {$c['name']} sudah ada — skip");
                continue;
            }

            $job = $jobs->firstWhere('code', $c['job_code']) ?? $jobs->random();

            // Email
            $email = strtolower(str_replace(' ', '.', $c['name'])) . '@example.com';
            $nik   = '33' . str_pad((string)mt_rand(0, 99999999999999), 14, '0', STR_PAD_LEFT);

            $user = User::create([
                'name'              => $c['name'],
                'email'             => $email,
                'nik'               => $nik,
                'password'          => Hash::make('password123'),
                'role_id'           => $applicantRole->id,
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            // Download foto profil
            $photoPath = null;
            $photoBytes = $fetchPhoto($c['gender'], $user->id);
            if ($photoBytes) {
                $photoPath = "documents/{$user->id}/photo.jpg";
                Storage::disk('public')->put($photoPath, $photoBytes);
            }

            ApplicantProfile::create([
                'user_id'     => $user->id,
                'phone'       => '0815' . mt_rand(10000000, 99999999),
                'birth_place' => $c['city'],
                'birth_date'  => $c['birth'],
                'gender'      => $c['gender'],
                'photo'       => $photoPath,
                'bio'         => "Profesional di bidangnya, lulusan {$c['edu_school']}, fokus pada hasil & integritas tinggi.",
            ]);

            ApplicantAddress::create([
                'user_id'      => $user->id,
                'address_type' => 'domicile',
                'address'      => "Jl. Mawar No. " . (10 + $i) . ", {$c['city']}",
                'city'         => $c['city'],
                'province'     => $c['province'],
                'postal_code'  => str_pad((string)mt_rand(10000, 99999), 5, '0'),
                'is_primary'   => true,
            ]);

            ApplicantEducation::create([
                'user_id'         => $user->id,
                'education_level' => $c['edu_level'],
                'institution_name'=> $c['edu_school'],
                'field_of_study'  => $c['edu_major'],
                'graduation_year' => $c['edu_year'],
                'gpa'             => $c['edu_gpa'],
            ]);

            foreach ($c['experiences'] as [$company, $position, $start, $end]) {
                ApplicantExperience::create([
                    'user_id'        => $user->id,
                    'company_name'   => $company,
                    'position_title' => $position,
                    'start_date'     => $start,
                    'end_date'       => $end,
                    'is_current'     => $end === null,
                    'description'    => 'Bertanggung jawab sesuai jobdesc & SOP perusahaan.',
                    'location'       => $c['city'],
                ]);
            }

            foreach ($c['skills'] as $idx => $skillName) {
                ApplicantSkill::firstOrCreate(
                    ['user_id' => $user->id, 'skill_name' => $skillName],
                    ['skill_level' => $idx < 2 ? 'advanced' : ($idx < 4 ? 'intermediate' : 'basic')]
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

            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'cv',
                'document_name' => 'CV - ' . $c['name'],
                'file_path'     => $cvPath,
                'file_size'     => strlen($cvBytes),
            ]);
            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'ktp',
                'document_name' => 'KTP - ' . $c['name'],
                'file_path'     => $ktpPath,
                'file_size'     => strlen($ktpBytes),
            ]);
            ApplicantDocument::create([
                'user_id'       => $user->id,
                'document_type' => 'ijazah',
                'document_name' => 'Ijazah - ' . $c['name'],
                'file_path'     => $ijaPath,
                'file_size'     => strlen($cvBytes),
            ]);

            // Apply
            Application::create([
                'user_id'         => $user->id,
                'job_position_id' => $job->id,
                'status'          => 'applied',
                'cover_letter'    => $c['cover'],
                'applied_at'      => now()->subHours(mt_rand(1, 12)),
            ]);

            $count++;
            $this->command->info("  ✓ {$c['name']} → {$job->title} ({$job->company->name})");
        }

        $this->command->info('');
        $this->command->info("✅ Selesai — {$count} kandidat baru ditambahkan.");
        $this->command->info("   Login default: password = password123");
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
        curl_close($ch);
        if ($body === false || $code >= 400 || strlen((string)$body) < 100) return null;
        return $body;
    }
}
