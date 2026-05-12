<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\JobPosition;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // ROLES
        // ===========================
        $roles = [
            ['name'=>'Super Admin','slug'=>'admin','description'=>'Administrator sistem'],
            ['name'=>'HRD','slug'=>'hrd','description'=>'Human Resource Department'],
            ['name'=>'Pelamar','slug'=>'applicant','description'=>'Pelamar pekerjaan'],
        ];
        foreach ($roles as $r) { Role::firstOrCreate(['slug'=>$r['slug']], $r); }

        // ===========================
        // DEMO USERS
        // ===========================
        $adminRole = Role::where('slug','admin')->first();
        $hrdRole = Role::where('slug','hrd')->first();
        $applicantRole = Role::where('slug','applicant')->first();

        User::firstOrCreate(['email'=>'admin@recruitsys.com'], ['name'=>'Super Admin','email'=>'admin@recruitsys.com','password'=>Hash::make('password'),'role_id'=>$adminRole->id,'status'=>'active']);
        User::firstOrCreate(['email'=>'hrd@recruitsys.com'], ['name'=>'Tim HRD','email'=>'hrd@recruitsys.com','password'=>Hash::make('password'),'role_id'=>$hrdRole->id,'status'=>'active']);
        User::firstOrCreate(['email'=>'hrd2@recruitsys.com'], ['name'=>'Sari HRD Manager','email'=>'hrd2@recruitsys.com','password'=>Hash::make('password'),'role_id'=>$hrdRole->id,'status'=>'active']);

        // Demo applicants
        $applicants = [
            ['name'=>'Budi Santoso','nik'=>'3201234567890001','email'=>'budi@example.com'],
            ['name'=>'Siti Rahayu','nik'=>'3201234567890002','email'=>'siti@example.com'],
            ['name'=>'Ahmad Farhan','nik'=>'3201234567890003','email'=>'ahmad@example.com'],
            ['name'=>'Dewi Lestari','nik'=>'3201234567890004','email'=>'dewi@example.com'],
            ['name'=>'Reza Pratama','nik'=>'3201234567890005','email'=>'reza@example.com'],
        ];
        foreach ($applicants as $ap) {
            $user = User::firstOrCreate(['nik'=>$ap['nik']], array_merge($ap, ['password'=>Hash::make('password'),'role_id'=>$applicantRole->id,'status'=>'active']));
            $user->profile()->firstOrCreate(['user_id'=>$user->id],[
                'phone'=>'08'.rand(100000000,999999999),
                'birth_place'=>['Jakarta','Bandung','Surabaya','Medan'][rand(0,3)],
                'birth_date'=>Carbon::now()->subYears(rand(22,35))->subDays(rand(0,365)),
                'gender'=>['male','female'][rand(0,1)],
            ]);
        }

        // ===========================
        // DEPARTMENTS
        // ===========================
        $departments = [
            ['name'=>'Teknologi Informasi','code'=>'IT'],
            ['name'=>'Sumber Daya Manusia','code'=>'HRD'],
            ['name'=>'Keuangan & Akuntansi','code'=>'FIN'],
            ['name'=>'Marketing & Sales','code'=>'MKT'],
            ['name'=>'Operasional','code'=>'OPS'],
            ['name'=>'Legal & Compliance','code'=>'LGL'],
        ];
        foreach ($departments as $d) { Department::firstOrCreate(['code'=>$d['code']], array_merge($d,['status'=>'active'])); }

        // ===========================
        // JOB CATEGORIES
        // ===========================
        $categories = [
            ['name'=>'Engineering & IT','slug'=>'engineering-it'],
            ['name'=>'Finance & Accounting','slug'=>'finance-accounting'],
            ['name'=>'Marketing & Creative','slug'=>'marketing-creative'],
            ['name'=>'Operations & Logistics','slug'=>'operations-logistics'],
            ['name'=>'Human Resources','slug'=>'human-resources'],
            ['name'=>'Legal & Compliance','slug'=>'legal-compliance'],
        ];
        foreach ($categories as $c) { JobCategory::firstOrCreate(['slug'=>$c['slug']], $c); }

        // ===========================
        // JOB POSITIONS
        // ===========================
        $itDept = Department::where('code','IT')->first();
        $mktDept = Department::where('code','MKT')->first();
        $finDept = Department::where('code','FIN')->first();
        $itCat = JobCategory::where('slug','engineering-it')->first();
        $mktCat = JobCategory::where('slug','marketing-creative')->first();
        $finCat = JobCategory::where('slug','finance-accounting')->first();
        $adminUser = User::whereHas('role',fn($q)=>$q->where('slug','admin'))->first();

        $positions = [
            ['title'=>'Senior Laravel Developer','code'=>'IT-001','department_id'=>$itDept->id,'category_id'=>$itCat->id,'employment_type'=>'full_time','work_type'=>'hybrid','location'=>'Jakarta','salary_min'=>12000000,'salary_max'=>20000000,'quota'=>2,'description'=>'Kami mencari Senior Laravel Developer yang berpengalaman untuk bergabung dengan tim engineering kami.'],
            ['title'=>'UI/UX Designer','code'=>'IT-002','department_id'=>$itDept->id,'category_id'=>$itCat->id,'employment_type'=>'full_time','work_type'=>'remote','location'=>'Remote','salary_min'=>8000000,'salary_max'=>15000000,'quota'=>1,'description'=>'Bergabunglah sebagai UI/UX Designer dan ciptakan pengalaman pengguna yang luar biasa.'],
            ['title'=>'Digital Marketing Specialist','code'=>'MKT-001','department_id'=>$mktDept->id,'category_id'=>$mktCat->id,'employment_type'=>'full_time','work_type'=>'onsite','location'=>'Jakarta','salary_min'=>7000000,'salary_max'=>12000000,'quota'=>2,'description'=>'Kelola kampanye digital dan tingkatkan brand awareness perusahaan.'],
            ['title'=>'Financial Analyst','code'=>'FIN-001','department_id'=>$finDept->id,'category_id'=>$finCat->id,'employment_type'=>'full_time','work_type'=>'onsite','location'=>'Bandung','salary_min'=>9000000,'salary_max'=>15000000,'quota'=>1,'description'=>'Analisis laporan keuangan dan berikan rekomendasi strategis.'],
            ['title'=>'Data Scientist','code'=>'IT-003','department_id'=>$itDept->id,'category_id'=>$itCat->id,'employment_type'=>'full_time','work_type'=>'hybrid','location'=>'Jakarta','salary_min'=>15000000,'salary_max'=>25000000,'quota'=>1,'description'=>'Bangun model machine learning dan analisis big data.'],
        ];

        foreach ($positions as $pos) {
            JobPosition::firstOrCreate(['code'=>$pos['code']], array_merge($pos,[
                'status'=>'active',
                'open_date'=>now()->subDays(rand(1,30)),
                'close_date'=>now()->addDays(rand(7,60)),
                'created_by'=>$adminUser->id,
            ]));
        }

        // ===========================
        // SYSTEM SETTINGS
        // ===========================
        $settings = [
            ['key'=>'company_name','value'=>'PT Maju Bersama Indonesia'],
            ['key'=>'company_email','value'=>'hr@maju-bersama.com'],
            ['key'=>'ocr_engine','value'=>'tesseract'],
            ['key'=>'max_file_size','value'=>'5120'],
            ['key'=>'allowed_file_types','value'=>'pdf,doc,docx,jpg,jpeg,png'],
        ];
        foreach ($settings as $s) { SystemSetting::firstOrCreate(['key'=>$s['key']], $s); }

        $this->command->info('✅ Database seeding selesai!');
        $this->command->table(['Role','Email','Password'], [
            ['Admin','admin@recruitsys.com','password'],
            ['HRD','hrd@recruitsys.com','password'],
            ['Pelamar','3201234567890001 (NIK)','password'],
        ]);
    }
}
