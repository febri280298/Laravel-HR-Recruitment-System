<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\JobPosition;
use App\Models\Application;
use App\Models\ApplicantEducation;
use App\Models\ApplicantExperience;
use App\Models\ApplicantSkill;
use App\Models\ApplicantProfile;
use App\Models\ApplicantDocument;

class NonStaffDemoSeeder extends Seeder
{
    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        $adminUser     = User::whereHas('role', fn($q) => $q->where('slug','admin'))->first();

        // ══════════════════════════════════════════════════════
        // 1. LOWONGAN NON-STAFF
        // ══════════════════════════════════════════════════════
        $opsDept  = Department::firstOrCreate(['code'=>'OPS'],  ['name'=>'Operasional',          'status'=>'active']);
        $itDept   = Department::firstOrCreate(['code'=>'IT'],   ['name'=>'Teknologi Informasi',   'status'=>'active']);
        $mktDept  = Department::firstOrCreate(['code'=>'MKT'],  ['name'=>'Marketing & Sales',     'status'=>'active']);
        $finDept  = Department::firstOrCreate(['code'=>'FIN'],  ['name'=>'Keuangan & Akuntansi',  'status'=>'active']);

        $opsCat = JobCategory::firstOrCreate(['slug'=>'operations-logistics'], ['name'=>'Operations & Logistics']);
        $itCat  = JobCategory::firstOrCreate(['slug'=>'engineering-it'],       ['name'=>'Engineering & IT']);
        $mktCat = JobCategory::firstOrCreate(['slug'=>'marketing-creative'],   ['name'=>'Marketing & Creative']);
        $finCat = JobCategory::firstOrCreate(['slug'=>'finance-accounting'],   ['name'=>'Finance & Accounting']);

        $nonStaffJobs = [
            [
                'code'            => 'OPS-NS-001',
                'title'           => 'Operator Produksi',
                'position_type'   => 'non_staff',
                'department_id'   => $opsDept->id,
                'category_id'     => $opsCat->id,
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Bekasi',
                'salary_min'      => 4500000,
                'salary_max'      => 6000000,
                'quota'           => 5,
                'description'     => 'Bertanggung jawab menjalankan mesin produksi, menjaga kualitas output, dan memastikan target harian tercapai. Tidak dibutuhkan pengalaman, siap dilatih.',
            ],
            [
                'code'            => 'OPS-NS-002',
                'title'           => 'Teknisi Lapangan',
                'position_type'   => 'non_staff',
                'department_id'   => $opsDept->id,
                'category_id'     => $opsCat->id,
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Jakarta Timur',
                'salary_min'      => 5000000,
                'salary_max'      => 7500000,
                'quota'           => 3,
                'description'     => 'Melakukan instalasi, perawatan, dan perbaikan peralatan teknis di lapangan. Diutamakan lulusan SMK Teknik.',
            ],
            [
                'code'            => 'MKT-NS-001',
                'title'           => 'Sales Representative',
                'position_type'   => 'non_staff',
                'department_id'   => $mktDept->id,
                'category_id'     => $mktCat->id,
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Jakarta Selatan',
                'salary_min'      => 4000000,
                'salary_max'      => 8000000,
                'quota'           => 4,
                'description'     => 'Mencari dan melayani pelanggan baru, mencapai target penjualan bulanan, dan membangun hubungan jangka panjang dengan klien.',
            ],
            [
                'code'            => 'IT-NS-001',
                'title'           => 'IT Support Technician',
                'position_type'   => 'non_staff',
                'department_id'   => $itDept->id,
                'category_id'     => $itCat->id,
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Jakarta Pusat',
                'salary_min'      => 5000000,
                'salary_max'      => 7000000,
                'quota'           => 2,
                'description'     => 'Memberikan dukungan teknis kepada pengguna, troubleshooting hardware/software, dan menjaga infrastruktur IT harian.',
            ],
            [
                'code'            => 'FIN-NS-001',
                'title'           => 'Admin Keuangan',
                'position_type'   => 'non_staff',
                'department_id'   => $finDept->id,
                'category_id'     => $finCat->id,
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Tangerang',
                'salary_min'      => 4500000,
                'salary_max'      => 6500000,
                'quota'           => 2,
                'description'     => 'Input transaksi keuangan, rekonsiliasi bank harian, pengelolaan dokumen keuangan, dan pelaporan rutin ke supervisor.',
            ],
        ];

        $createdJobs = [];
        foreach ($nonStaffJobs as $job) {
            $createdJobs[$job['code']] = JobPosition::firstOrCreate(
                ['code' => $job['code']],
                array_merge($job, [
                    'status'     => 'active',
                    'open_date'  => now()->subDays(rand(5, 20)),
                    'close_date' => now()->addDays(rand(14, 45)),
                    'created_by' => $adminUser->id,
                ])
            );
        }

        // ══════════════════════════════════════════════════════
        // 2. PELAMAR NON-STAFF (10 kandidat realistis)
        // ══════════════════════════════════════════════════════
        $candidates = [
            [
                'name'    => 'Agus Supriadi',
                'nik'     => '3273010101900001',
                'email'   => 'agus.supriadi@gmail.com',
                'profile' => ['phone'=>'085211111001','birth_place'=>'Bekasi','birth_date'=>'1990-01-15','gender'=>'male'],
                'edu'     => [['level'=>'smk','school'=>'SMK N 1 Bekasi','major'=>'Teknik Mesin','year'=>2008,'gpa'=>null]],
                'exp'     => [['company'=>'PT Sinar Jaya','position'=>'Operator Mesin','start'=>'2009-01','end'=>'2022-06','current'=>false,'desc'=>'Mengoperasikan mesin produksi garmen']],
                'skills'  => ['Operasional Mesin','Perawatan Alat','K3','Kerja Tim'],
                'job'     => 'OPS-NS-001',
                'cover'   => 'Saya memiliki pengalaman lebih dari 13 tahun sebagai operator mesin dan sangat ingin berkontribusi untuk perusahaan Bapak/Ibu.',
            ],
            [
                'name'    => 'Rina Marlina',
                'nik'     => '3273010202950002',
                'email'   => 'rina.marlina@yahoo.com',
                'profile' => ['phone'=>'085211111002','birth_place'=>'Jakarta','birth_date'=>'1995-02-20','gender'=>'female'],
                'edu'     => [['level'=>'sma','school'=>'SMA N 5 Jakarta','major'=>'IPS','year'=>2013,'gpa'=>null]],
                'exp'     => [['company'=>'Minimarket Segar','position'=>'Kasir','start'=>'2014-03','end'=>'2020-12','current'=>false,'desc'=>'Melayani transaksi dan administrasi toko']],
                'skills'  => ['Microsoft Excel','Administrasi','Customer Service','Komunikasi'],
                'job'     => 'FIN-NS-001',
                'cover'   => 'Saya berpengalaman di bidang administrasi dan keuangan skala kecil, dan ingin berkembang di perusahaan yang lebih besar.',
            ],
            [
                'name'    => 'Deni Firmansyah',
                'nik'     => '3273010303920003',
                'email'   => 'deni.firma@gmail.com',
                'profile' => ['phone'=>'085211111003','birth_place'=>'Bandung','birth_date'=>'1992-03-10','gender'=>'male'],
                'edu'     => [['level'=>'smk','school'=>'SMK Telkom Bandung','major'=>'Teknik Komputer Jaringan','year'=>2010,'gpa'=>null],['level'=>'d3','school'=>'Politeknik Pos Indonesia','major'=>'Teknik Informatika','year'=>2013,'gpa'=>3.1]],
                'exp'     => [['company'=>'CV Infotech Solusi','position'=>'IT Support','start'=>'2013-08','end'=>'2023-01','current'=>false,'desc'=>'Handling helpdesk, maintenance PC, jaringan LAN/WAN']],
                'skills'  => ['Windows Server','Networking','Hardware Troubleshooting','Active Directory','CCTV'],
                'job'     => 'IT-NS-001',
                'cover'   => 'Pengalaman 10 tahun di IT Support membuat saya yakin dapat memberikan kontribusi terbaik untuk tim IT perusahaan.',
            ],
            [
                'name'    => 'Susi Wahyuni',
                'nik'     => '3273010404980004',
                'email'   => 'susi.wahyuni@gmail.com',
                'profile' => ['phone'=>'085211111004','birth_place'=>'Surabaya','birth_date'=>'1998-04-05','gender'=>'female'],
                'edu'     => [['level'=>'sma','school'=>'SMA N 3 Surabaya','major'=>'IPA','year'=>2016,'gpa'=>null]],
                'exp'     => [],
                'skills'  => ['Komunikasi','Negosiasi','Media Sosial','Canva','Ms. Office'],
                'job'     => 'MKT-NS-001',
                'cover'   => 'Meskipun fresh graduate, saya aktif berjualan online dan memiliki kemampuan komunikasi yang baik untuk posisi Sales Representative.',
            ],
            [
                'name'    => 'Hendra Gunawan',
                'nik'     => '3273010505880005',
                'email'   => 'hendra.g@gmail.com',
                'profile' => ['phone'=>'085211111005','birth_place'=>'Medan','birth_date'=>'1988-05-22','gender'=>'male'],
                'edu'     => [['level'=>'smk','school'=>'SMK N 2 Medan','major'=>'Teknik Instalasi Tenaga Listrik','year'=>2006,'gpa'=>null]],
                'exp'     => [['company'=>'PT PLN (Persero)','position'=>'Teknisi Listrik','start'=>'2007-06','end'=>'2019-12','current'=>false,'desc'=>'Instalasi dan pemeliharaan jaringan listrik distribusi'],['company'=>'CV Karya Teknik','position'=>'Teknisi Senior','start'=>'2020-01','end'=>'2024-01','current'=>false,'desc'=>'Mengerjakan proyek instalasi listrik gedung komersial']],
                'skills'  => ['Instalasi Listrik','Wiring','K3 Listrik','AutoCAD Electrical','Troubleshooting'],
                'job'     => 'OPS-NS-002',
                'cover'   => 'Saya memiliki sertifikat K3 Listrik dan pengalaman lebih dari 17 tahun di bidang teknik, siap berkontribusi penuh.',
            ],
            [
                'name'    => 'Fitri Handayani',
                'nik'     => '3273010606960006',
                'email'   => 'fitri.handa@gmail.com',
                'profile' => ['phone'=>'085211111006','birth_place'=>'Yogyakarta','birth_date'=>'1996-06-18','gender'=>'female'],
                'edu'     => [['level'=>'d3','school'=>'Politeknik Negeri Semarang','major'=>'Akuntansi','year'=>2017,'gpa'=>3.4]],
                'exp'     => [['company'=>'KAP Hartono & Rekan','position'=>'Junior Auditor','start'=>'2017-09','end'=>'2021-08','current'=>false,'desc'=>'Audit laporan keuangan klien UMKM dan menengah']],
                'skills'  => ['Akuntansi','Jurnal Umum','Rekonsiliasi Bank','Accurate','Excel Advanced'],
                'job'     => 'FIN-NS-001',
                'cover'   => 'Dengan latar belakang D3 Akuntansi dan pengalaman audit, saya siap mengelola administrasi keuangan dengan teliti dan bertanggung jawab.',
            ],
            [
                'name'    => 'Wahyu Saputra',
                'nik'     => '3273010707940007',
                'email'   => 'wahyu.sp@gmail.com',
                'profile' => ['phone'=>'085211111007','birth_place'=>'Solo','birth_date'=>'1994-07-30','gender'=>'male'],
                'edu'     => [['level'=>'smk','school'=>'SMK N 5 Solo','major'=>'Teknik Pemesinan','year'=>2012,'gpa'=>null]],
                'exp'     => [['company'=>'PT Toyota Manufacturing','position'=>'Operator Line Assembly','start'=>'2012-09','end'=>'2024-02','current'=>false,'desc'=>'Merakit komponen kendaraan di jalur produksi dengan standar Toyota Production System']],
                'skills'  => ['Toyota Production System','5S','Kaizen','Mesin CNC','Quality Control'],
                'job'     => 'OPS-NS-001',
                'cover'   => 'Pengalaman 12 tahun di industri otomotif dengan standar Jepang membuat saya terbiasa bekerja cepat, tepat, dan disiplin.',
            ],
            [
                'name'    => 'Lilis Suryani',
                'nik'     => '3273010808970008',
                'email'   => 'lilis.suryani@gmail.com',
                'profile' => ['phone'=>'085211111008','birth_place'=>'Cirebon','birth_date'=>'1997-08-12','gender'=>'female'],
                'edu'     => [['level'=>'sma','school'=>'SMA N 1 Cirebon','major'=>'IPS','year'=>2015,'gpa'=>null]],
                'exp'     => [['company'=>'PT Indofood','position'=>'Sales Promotor','start'=>'2016-01','end'=>'2022-12','current'=>false,'desc'=>'Promosi dan penjualan produk FMCG di modern trade']],
                'skills'  => ['Sales','Presentasi','Negosiasi','FMCG','CRM'],
                'job'     => 'MKT-NS-001',
                'cover'   => 'Saya berpengalaman di bidang sales FMCG dan terbiasa mencapai target. Antusias untuk bergabung dan berkontribusi dalam tim penjualan.',
            ],
            [
                'name'    => 'Bayu Eko Prasetyo',
                'nik'     => '3273010909910009',
                'email'   => 'bayu.eko@gmail.com',
                'profile' => ['phone'=>'085211111009','birth_place'=>'Malang','birth_date'=>'1991-09-03','gender'=>'male'],
                'edu'     => [['level'=>'smk','school'=>'SMK N 4 Malang','major'=>'Teknik Komputer Jaringan','year'=>2009,'gpa'=>null],['level'=>'s1','school'=>'Universitas Brawijaya','major'=>'Sistem Informasi','year'=>2014,'gpa'=>3.2]],
                'exp'     => [['company'=>'CV Net Solution','position'=>'Network Engineer','start'=>'2014-07','end'=>'2020-06','current'=>false,'desc'=>'Konfigurasi router, switch, firewall untuk klien korporat'],['company'=>'PT Telkom Indonesia','position'=>'IT Field Technician','start'=>'2020-07','end'=>null,'current'=>true,'desc'=>'Instalasi dan pemeliharaan infrastruktur jaringan fiber optik']],
                'skills'  => ['Cisco Networking','Mikrotik','Fiber Optik','VPN','Linux Server','VLAN'],
                'job'     => 'IT-NS-001',
                'cover'   => 'Dengan sertifikasi Cisco dan pengalaman 10 tahun di bidang jaringan, saya siap memberikan dukungan IT terbaik untuk tim.',
            ],
            [
                'name'    => 'Mega Putri Rahayu',
                'nik'     => '3273011010000010',
                'email'   => 'mega.putri@gmail.com',
                'profile' => ['phone'=>'085211111010','birth_place'=>'Jakarta','birth_date'=>'2000-10-25','gender'=>'female'],
                'edu'     => [['level'=>'smk','school'=>'SMK N 57 Jakarta','major'=>'Akuntansi','year'=>2018,'gpa'=>null]],
                'exp'     => [['company'=>'Toko Bangunan Maju','position'=>'Admin Kasir','start'=>'2019-03','end'=>'2023-12','current'=>false,'desc'=>'Input data transaksi, laporan harian, dan rekonsiliasi kas']],
                'skills'  => ['Kasir','Input Data','Ms. Excel','Teliti','Laporan Keuangan Sederhana'],
                'job'     => 'FIN-NS-001',
                'cover'   => 'Saya adalah lulusan SMK Akuntansi yang teliti dan rajin, ingin mengembangkan karir di bidang keuangan perusahaan yang lebih profesional.',
            ],
        ];

        $created = 0;
        foreach ($candidates as $c) {
            // Skip jika NIK sudah ada
            if (User::where('nik', $c['nik'])->exists()) continue;

            // Buat user
            $user = User::create([
                'name'     => $c['name'],
                'nik'      => $c['nik'],
                'email'    => $c['email'],
                'password' => Hash::make('password'),
                'role_id'  => $applicantRole->id,
                'status'   => 'active',
            ]);

            // Profil
            $user->profile()->create([
                'user_id'     => $user->id,
                'phone'       => $c['profile']['phone'],
                'birth_place' => $c['profile']['birth_place'],
                'birth_date'  => Carbon::parse($c['profile']['birth_date']),
                'gender'      => $c['profile']['gender'],
            ]);

            // Pendidikan
            foreach ($c['edu'] as $edu) {
                ApplicantEducation::create([
                    'user_id'          => $user->id,
                    'education_level'  => $edu['level'],
                    'institution_name' => $edu['school'],
                    'field_of_study'   => $edu['major'],
                    'graduation_year'  => $edu['year'],
                    'gpa'              => $edu['gpa'],
                ]);
            }

            // Pengalaman
            foreach ($c['exp'] as $exp) {
                ApplicantExperience::create([
                    'user_id'        => $user->id,
                    'company_name'   => $exp['company'],
                    'position_title' => $exp['position'],
                    'start_date'     => Carbon::parse($exp['start'] . '-01'),
                    'end_date'       => $exp['end'] ? Carbon::parse($exp['end'] . '-01') : null,
                    'is_current'     => $exp['current'],
                    'description'    => $exp['desc'],
                    'location'       => 'Indonesia',
                ]);
            }

            // Skills
            foreach ($c['skills'] as $skill) {
                ApplicantSkill::create([
                    'user_id'     => $user->id,
                    'skill_name'  => $skill,
                    'skill_level' => 'intermediate',
                ]);
            }

            // Lamaran ke lowongan non-staff
            $job = $createdJobs[$c['job']] ?? null;
            if ($job) {
                Application::create([
                    'user_id'          => $user->id,
                    'job_position_id'  => $job->id,
                    'status'           => 'applied',
                    'cover_letter'     => $c['cover'],
                    'applied_at'       => now()->subDays(rand(1, 14)),
                ]);
            }

            $created++;
        }

        $this->command->info("✅ NonStaff Demo Seeder selesai!");
        $this->command->info("📋 {$created} pelamar baru + 5 lowongan Non-Staff dibuat.");
        $this->command->table(
            ['Nama','NIK / Login','Posisi Dilamar'],
            collect($candidates)->map(fn($c) => [
                $c['name'],
                $c['nik'],
                $createdJobs[$c['job']]->title ?? '-'
            ])->toArray()
        );
    }
}
