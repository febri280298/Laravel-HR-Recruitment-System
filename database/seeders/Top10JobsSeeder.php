<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Department;
use App\Models\JobCategory;
use App\Models\JobPosition;
use App\Models\User;

/**
 * Top up jobs: pastikan total minimal 10 staff & 10 non-staff jobs.
 * Idempotent — pakai firstOrCreate berdasarkan code.
 *
 *  php artisan db:seed --class=Top10JobsSeeder
 */
class Top10JobsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('role', fn($q) => $q->where('slug', 'admin'))->first();
        if (!$admin) {
            $this->command->error('Admin user belum ada. Jalankan DatabaseSeeder dulu.');
            return;
        }

        // Ensure dependency master data
        foreach (['IT' => 'Teknologi Informasi', 'FIN' => 'Keuangan & Akuntansi', 'OPS' => 'Operasional', 'MKT' => 'Marketing & Sales'] as $code => $name) {
            Department::firstOrCreate(['code' => $code], ['name' => $name, 'status' => 'active']);
        }
        $depts = Department::pluck('id', 'code');

        foreach ([
            'engineering-it'        => 'Engineering & IT',
            'finance-accounting'    => 'Finance & Accounting',
            'operations-logistics'  => 'Operations & Logistics',
            'marketing-creative'    => 'Marketing & Creative',
        ] as $slug => $name) {
            JobCategory::firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
        $cats = JobCategory::pluck('id', 'slug');

        $companies = Company::pluck('id', 'code');
        if ($companies->isEmpty()) {
            $this->command->error('Belum ada Company. Jalankan CompanySeeder dulu.');
            return;
        }

        // ─────────────────────────────────────────────
        // STAFF — top-up
        // ─────────────────────────────────────────────
        $extraStaff = [
            ['BTI-MGR-OPS', 'Operations Manager', 'BTI', 'OPS', 'operations-logistics', 22000000, 30000000, 'Jakarta', 'Mengelola operasional kantor pusat, koordinasi lintas departemen, & pencapaian KPI operasional bulanan.'],
        ];

        $createdStaff = 0;
        foreach ($extraStaff as [$code, $title, $coCode, $deptCode, $catSlug, $sMin, $sMax, $loc, $desc]) {
            if (JobPosition::where('code', $code)->exists()) continue;
            JobPosition::create([
                'title'           => $title,
                'code'            => $code,
                'company_id'      => $companies[$coCode] ?? $companies->first(),
                'department_id'   => $depts[$deptCode] ?? $depts->first(),
                'category_id'     => $cats[$catSlug] ?? $cats->first(),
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
                'description'     => $desc,
                'created_by'      => $admin->id,
            ]);
            $createdStaff++;
        }

        // ─────────────────────────────────────────────
        // NON-STAFF — top-up
        // ─────────────────────────────────────────────
        $extraNonStaff = [
            ['OPS-NS-003', 'Helper Gudang',         'OPS', 'operations-logistics', 4000000, 5500000, 'Cikarang',         'Membantu pemindahan, pengepakan, dan stok barang di area gudang. Diutamakan kuat fisik & disiplin.'],
            ['OPS-NS-004', 'Driver Operasional',    'OPS', 'operations-logistics', 4500000, 6500000, 'Jakarta Utara',    'Mengantar barang/personel sesuai jadwal, perawatan ringan kendaraan, & koordinasi dengan tim logistik.'],
            ['MKT-NS-002', 'SPG / Sales Counter',   'MKT', 'marketing-creative',   4000000, 6000000, 'Bandung',          'Melayani pelanggan di outlet, menjelaskan produk, mencatat transaksi, dan menjaga display.'],
            ['OPS-NS-005', 'Cleaning Service',      'OPS', 'operations-logistics', 3800000, 5000000, 'Jakarta Selatan',  'Menjaga kebersihan area kantor/pabrik, perawatan ringan, dan pelaporan ke supervisor harian.'],
            ['IT-NS-002',  'Helpdesk Support',      'IT',  'engineering-it',       4500000, 6500000, 'Tangerang',        'Menerima tiket pengguna via telepon/email, troubleshooting tahap awal, eskalasi ke tim teknis.'],
        ];

        $createdNonStaff = 0;
        foreach ($extraNonStaff as [$code, $title, $deptCode, $catSlug, $sMin, $sMax, $loc, $desc]) {
            if (JobPosition::where('code', $code)->exists()) continue;
            JobPosition::create([
                'title'           => $title,
                'code'            => $code,
                'company_id'      => $companies->first(), // pakai company default; non-staff tidak strict per company
                'department_id'   => $depts[$deptCode] ?? $depts->first(),
                'category_id'     => $cats[$catSlug] ?? $cats->first(),
                'position_type'   => 'non_staff',
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => $loc,
                'quota'           => mt_rand(2, 5),
                'salary_min'      => $sMin,
                'salary_max'      => $sMax,
                'open_date'       => now()->subDays(rand(5, 20)),
                'close_date'      => now()->addDays(rand(14, 45)),
                'status'          => 'active',
                'description'     => $desc,
                'created_by'      => $admin->id,
            ]);
            $createdNonStaff++;
        }

        $totalStaff    = JobPosition::where('position_type', 'staff')->where('status', 'active')->count();
        $totalNonStaff = JobPosition::where('position_type', 'non_staff')->where('status', 'active')->count();

        $this->command->info('');
        $this->command->info("✅ Top10JobsSeeder selesai");
        $this->command->info("   + {$createdStaff} staff job baru, total active: {$totalStaff}");
        $this->command->info("   + {$createdNonStaff} non-staff job baru, total active: {$totalNonStaff}");
    }
}
