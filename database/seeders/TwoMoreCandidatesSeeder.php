<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicantAddress;
use App\Models\ApplicantDocument;
use App\Models\ApplicantEducation;
use App\Models\ApplicantExperience;
use App\Models\ApplicantProfile;
use App\Models\ApplicantSkill;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Tambah 2 kandidat dummy ke pipeline dengan dokumen + foto profile.
 * Self-contained: file PDF + JPG digenerate langsung di PHP (tanpa URL
 * eksternal) supaya bisa jalan di VPS tanpa internet.
 *
 * Lokasi file:
 *   - Foto profil: storage/app/public/profiles/{user_id}/photo.jpg   (disk 'public')
 *   - Dokumen:     storage/app/documents/{user_id}/{hash}.pdf|jpg    (disk 'local')
 *
 * Pattern path sesuai ProfileController::uploadDocument() — supaya HRD
 * bisa "Lihat" dokumen dengan controller logic yang sama.
 *
 * Run: php artisan db:seed --class=TwoMoreCandidatesSeeder --force
 */
class TwoMoreCandidatesSeeder extends Seeder
{
    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        if (! $applicantRole) {
            $this->command->error('Role applicant tidak ditemukan.');
            return;
        }

        $jobs = JobPosition::where('status', 'active')->with('company')->get();
        if ($jobs->isEmpty()) {
            $this->command->error('Tidak ada lowongan aktif. Buat lowongan dulu di Admin → Lowongan.');
            return;
        }

        $candidates = [
            [
                'name'        => 'Budi Setiawan',
                'gender'      => 'male',
                'city'        => 'Bekasi',
                'province'    => 'Jawa Barat',
                'birth'       => '1995-04-12',
                'position'    => 'non_staff', // pilih job non-staff
                'edu_school'  => 'SMK Negeri 1 Cikarang',
                'edu_major'   => 'Teknik Mesin',
                'edu_level'   => 'smk',
                'edu_year'    => 2014,
                'edu_gpa'     => 8.20,
                'experiences' => [
                    ['PT Astra Honda Motor', 'Operator Produksi', '2014-08-01', '2018-12-31'],
                    ['PT Yamaha Indonesia',  'Senior Operator',   '2019-01-15', '2024-03-30'],
                ],
                'skills' => ['Operasi Mesin CNC', 'Quality Inspection', 'Maintenance Dasar', 'K3 (Keselamatan Kerja)'],
                'cover'  => 'Saya berpengalaman 10 tahun sebagai operator produksi di industri otomotif. Memiliki sertifikasi K3 dan terbiasa kerja shift.',
            ],
            [
                'name'        => 'Siti Nurhaliza Putri',
                'gender'      => 'female',
                'city'        => 'Bandung',
                'province'    => 'Jawa Barat',
                'birth'       => '1997-09-25',
                'position'    => 'staff', // pilih job staff
                'edu_school'  => 'Universitas Padjadjaran',
                'edu_major'   => 'Teknik Industri',
                'edu_level'   => 's1',
                'edu_year'    => 2020,
                'edu_gpa'     => 3.68,
                'experiences' => [
                    ['PT Unilever Indonesia', 'Quality Assurance Staff',  '2020-09-01', '2023-06-30'],
                    ['PT Indofood CBP',       'Senior QA Analyst',        '2023-07-15', null],
                ],
                'skills' => ['ISO 9001', 'Six Sigma Green Belt', 'Statistical Process Control', 'MS Excel Advanced', 'Internal Audit'],
                'cover'  => 'Lulusan Teknik Industri Unpad dengan 4+ tahun di QA manufactur consumer goods. Sertifikasi Six Sigma & internal auditor ISO 9001.',
            ],
        ];

        // Generate sample bytes sekali pakai untuk semua kandidat
        // (boleh sama PDF-nya karena cuma placeholder)
        $samplePdf = $this->generateMinimalPdf();
        $this->command->info('✓ Sample PDF generated (' . strlen($samplePdf) . ' bytes)');

        $count = 0;
        foreach ($candidates as $i => $c) {
            if (User::where('name', $c['name'])->exists()) {
                $this->command->warn("  ! {$c['name']} sudah ada — skip");
                continue;
            }

            // Cari job sesuai position_type — fallback random kalau tidak ketemu
            $job = $jobs->where('position_type', $c['position'])->first() ?? $jobs->random();

            $email = strtolower(str_replace(' ', '.', $c['name'])) . '@example.com';
            $nik   = '32' . str_pad((string) mt_rand(0, 99_999_999_999_999), 14, '0', STR_PAD_LEFT);

            // 1) User account
            $user = User::create([
                'name'              => $c['name'],
                'email'             => $email,
                'nik'               => $nik,
                'password'          => Hash::make('password123'),
                'role_id'           => $applicantRole->id,
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            // 2) Foto profil — generate placeholder JPG dengan inisial nama
            $photoBytes = $this->generateAvatarJpg($c['name'], $c['gender']);
            $photoPath  = "profiles/{$user->id}/photo.jpg";
            Storage::disk('public')->put($photoPath, $photoBytes);

            ApplicantProfile::create([
                'user_id'     => $user->id,
                'phone'       => '0815' . mt_rand(10_000_000, 99_999_999),
                'birth_place' => $c['city'],
                'birth_date'  => $c['birth'],
                'gender'      => $c['gender'],
                'photo'       => $photoPath,
                'bio'         => "Lulusan {$c['edu_school']}, fokus pada hasil & integritas tinggi.",
            ]);

            ApplicantAddress::create([
                'user_id'      => $user->id,
                'address_type' => 'domicile',
                'address'      => 'Jl. Mawar No. ' . (10 + $i) . ', ' . $c['city'],
                'city'         => $c['city'],
                'province'     => $c['province'],
                'postal_code'  => str_pad((string) mt_rand(10_000, 99_999), 5, '0'),
                'is_primary'   => true,
            ]);

            ApplicantEducation::create([
                'user_id'          => $user->id,
                'education_level'  => $c['edu_level'],
                'institution_name' => $c['edu_school'],
                'field_of_study'   => $c['edu_major'],
                'graduation_year'  => $c['edu_year'],
                'gpa'              => $c['edu_gpa'],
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

            // 3) Dokumen — save ke disk 'local' (matching ProfileController behavior)
            // Path: documents/{user_id}/{random_hash}.{ext}
            $docs = [
                ['type' => 'cv',         'name' => 'CV - ' . $c['name'],         'ext' => 'pdf', 'bytes' => $samplePdf],
                ['type' => 'ktp',        'name' => 'KTP - ' . $c['name'],        'ext' => 'jpg', 'bytes' => $this->generateKtpJpg($c['name'], $nik, $c['city'], $c['birth'])],
                ['type' => 'ijazah',     'name' => 'Ijazah - ' . $c['edu_school'], 'ext' => 'pdf', 'bytes' => $samplePdf],
                ['type' => 'transkrip',  'name' => 'Transkrip Nilai - ' . $c['edu_school'], 'ext' => 'pdf', 'bytes' => $samplePdf],
            ];

            foreach ($docs as $d) {
                $hash     = Str::random(32);
                $filePath = "documents/{$user->id}/{$hash}.{$d['ext']}";
                Storage::disk('local')->put($filePath, $d['bytes']);

                ApplicantDocument::create([
                    'user_id'       => $user->id,
                    'document_type' => $d['type'],
                    'document_name' => $d['name'],
                    'file_path'     => $filePath,
                    'file_size'     => strlen($d['bytes']),
                ]);
            }

            // 4) Apply ke lowongan
            Application::create([
                'user_id'         => $user->id,
                'job_position_id' => $job->id,
                'status'          => 'applied',
                'cover_letter'    => $c['cover'],
                'applied_at'      => now()->subHours(mt_rand(1, 24)),
            ]);

            $count++;
            $this->command->info("  ✓ {$c['name']} → {$job->title} (" . ($job->company->name ?? '-') . ')');
        }

        $this->command->info('');
        $this->command->info("✅ Selesai — {$count} kandidat baru ditambahkan.");
        $this->command->info('   Login: <nama>.lower@example.com / password123');
    }

    /**
     * Generate minimal valid PDF bytes (1 halaman blank A4).
     * Cukup untuk lulus mime-type check + preview di browser.
     */
    private function generateMinimalPdf(): string
    {
        $pdf = "%PDF-1.4\n";
        $obj1 = "1 0 obj\n<</Type/Catalog/Pages 2 0 R>>\nendobj\n";
        $obj2 = "2 0 obj\n<</Type/Pages/Kids[3 0 R]/Count 1>>\nendobj\n";
        $obj3 = "3 0 obj\n<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Resources<</Font<</F1<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>>>>>/Contents 4 0 R>>\nendobj\n";
        $stream = "BT /F1 16 Tf 50 780 Td (Sample Document - Generated by RecruitSys Seeder) Tj ET\n";
        $obj4 = "4 0 obj\n<</Length " . strlen($stream) . ">>\nstream\n" . $stream . "endstream\nendobj\n";

        $offsets = [];
        $body    = '';
        $body   .= $obj1; $offsets[1] = strlen($pdf);
        $body   .= $obj2; $offsets[2] = strlen($pdf . $obj1);
        $body   .= $obj3; $offsets[3] = strlen($pdf . $obj1 . $obj2);
        $body   .= $obj4; $offsets[4] = strlen($pdf . $obj1 . $obj2 . $obj3);

        $pdf .= $body;
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 5\n0000000000 65535 f \n";
        for ($i = 1; $i <= 4; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<</Size 5/Root 1 0 R>>\nstartxref\n{$xrefOffset}\n%%EOF\n";
        return $pdf;
    }

    /**
     * Generate placeholder avatar JPG dengan inisial nama. Pakai GD.
     */
    private function generateAvatarJpg(string $name, string $gender): string
    {
        $w = $h = 200;
        $img = imagecreatetruecolor($w, $h);

        // Background warna gradient sederhana (pakai 2 fills)
        $bg = $gender === 'female'
            ? imagecolorallocate($img, 0xDB, 0x27, 0x77)  // pink
            : imagecolorallocate($img, 0x25, 0x63, 0xEB); // blue
        imagefilledrectangle($img, 0, 0, $w, $h, $bg);

        // Inisial nama (2 huruf pertama dari kata pertama+kedua kalau ada)
        $parts = explode(' ', trim($name));
        $initial = mb_substr($parts[0] ?? '?', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '');
        $initial = mb_strtoupper($initial);

        $white = imagecolorallocate($img, 255, 255, 255);
        // Pakai built-in font size 5 (largest) — diperbesar via imagestring scaling tidak ada di GD basic
        // jadi cukup tulis di tengah dengan font 5
        $fontSize = 5;
        $textW = imagefontwidth($fontSize) * strlen($initial);
        $textH = imagefontheight($fontSize);
        imagestring($img, $fontSize, ($w - $textW) / 2, ($h - $textH) / 2, $initial, $white);

        ob_start();
        imagejpeg($img, null, 85);
        $bytes = ob_get_clean();
        imagedestroy($img);
        return $bytes;
    }

    /**
     * Generate placeholder KTP-like JPG dengan info kandidat.
     */
    private function generateKtpJpg(string $name, string $nik, string $city, string $birth): string
    {
        $w = 856; $h = 540;
        $img = imagecreatetruecolor($w, $h);

        $bg     = imagecolorallocate($img, 0xEA, 0xEA, 0xEA);
        $border = imagecolorallocate($img, 0x88, 0x88, 0x88);
        $text   = imagecolorallocate($img, 0x33, 0x33, 0x33);
        $title  = imagecolorallocate($img, 0x88, 0x00, 0x00);

        imagefilledrectangle($img, 0, 0, $w, $h, $bg);
        imagerectangle($img, 4, 4, $w - 5, $h - 5, $border);

        imagestring($img, 5, 24, 20, 'PROVINSI JAWA BARAT', $title);
        imagestring($img, 5, 24, 42, 'KABUPATEN BEKASI - SAMPLE KTP', $title);
        imagestring($img, 3, 24, 90, 'NIK     : ' . $nik, $text);
        imagestring($img, 3, 24, 120, 'Nama    : ' . strtoupper($name), $text);
        imagestring($img, 3, 24, 150, 'Tmpt    : ' . strtoupper($city) . ', ' . $birth, $text);
        imagestring($img, 2, 24, 200, '(Generated placeholder for RecruitSys testing — not a real ID)', $text);

        ob_start();
        imagejpeg($img, null, 85);
        $bytes = ob_get_clean();
        imagedestroy($img);
        return $bytes;
    }
}
