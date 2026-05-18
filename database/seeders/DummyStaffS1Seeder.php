<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobPosition;
use App\Models\JobRequirement;
use App\Models\JobCategory;
use App\Models\Department;
use App\Models\Company;

/**
 * Dummy 1 lowongan staff S1 dengan jobdesk lengkap & kualifikasi.
 *
 *  php artisan db:seed --class=DummyStaffS1Seeder
 *
 * Aman dijalankan berulang — pakai firstOrCreate berdasar 'code' supaya tidak duplikat.
 */
class DummyStaffS1Seeder extends Seeder
{
    public function run(): void
    {
        $company = Company::where('code', 'BTI')->first() ?? Company::first();
        if (!$company) {
            $this->command->error('Tidak ada Company. Jalankan CompanySeeder dulu.');
            return;
        }

        $dept = Department::firstOrCreate(
            ['code' => 'FIN'],
            ['name' => 'Keuangan & Akuntansi', 'status' => 'active']
        );

        $category = JobCategory::where('slug', 'finance-accounting')->first()
            ?? JobCategory::first();
        if (!$category) {
            $this->command->error('Tidak ada JobCategory. Jalankan seeder kategori dulu.');
            return;
        }

        $code = 'BTI-STF-FIN-001';

        $jobdesk = <<<DESC
Sebagai Staff Finance Accounting, Anda bertanggung jawab atas pencatatan transaksi keuangan harian, rekonsiliasi bank, dan pelaporan keuangan bulanan perusahaan.

Tanggung Jawab Utama (Jobdesk):
1. Melakukan input transaksi harian (jurnal umum, kas, bank, AR/AP) ke sistem ERP perusahaan.
2. Membuat rekonsiliasi bank harian dan rekonsiliasi rekening akhir bulan.
3. Memverifikasi dokumen pendukung transaksi (invoice, kwitansi, PO, BAST) sebelum posting.
4. Menyiapkan voucher pembayaran, voucher penerimaan, serta dokumen pendukung pajak (PPh 21/23/4(2), PPN).
5. Mempersiapkan laporan keuangan bulanan (Neraca, Laba Rugi, Arus Kas) untuk review Supervisor.
6. Membantu proses closing bulanan dan tahunan, termasuk stock opname dan opname kas/bank.
7. Berkoordinasi dengan tim Tax untuk pelaporan SPT Masa PPh & PPN.
8. Menyimpan dan mengarsipkan dokumen keuangan sesuai standar internal & audit.
9. Mendukung proses audit internal maupun eksternal (memenuhi PBC list, menyiapkan working paper).
10. Menjalankan tugas lain yang diberikan oleh atasan terkait fungsi Finance & Accounting.
DESC;

        $job = JobPosition::firstOrCreate(
            ['code' => $code],
            [
                'title'           => 'Staff Finance Accounting',
                'company_id'      => $company->id,
                'department_id'   => $dept->id,
                'category_id'     => $category->id,
                'position_type'   => 'staff',
                'employment_type' => 'full_time',
                'work_type'       => 'onsite',
                'location'        => 'Jakarta',
                'quota'           => 2,
                'salary_min'      => 6000000,
                'salary_max'      => 9000000,
                'open_date'       => now()->subDays(3),
                'close_date'      => now()->addDays(30),
                'status'          => 'active',
                'description'     => $jobdesk,
            ]
        );

        $requirements = [
            'Pendidikan minimal S1 Akuntansi / Manajemen Keuangan dari universitas terakreditasi B.',
            'IPK minimal 3.00 dari skala 4.00.',
            'Usia maksimal 28 tahun (fresh graduate atau pengalaman ≤ 2 tahun dipersilakan melamar).',
            'Memahami prinsip dasar akuntansi (PSAK), siklus jurnal, dan laporan keuangan.',
            'Mahir mengoperasikan Microsoft Excel (VLOOKUP, Pivot Table, IF nested) dan familiar dengan sistem ERP (Accurate / SAP / Oracle menjadi nilai plus).',
            'Memiliki sertifikat Brevet A & B atau bersedia mengikuti pelatihan brevet pajak.',
            'Teliti, jujur, tahan tekanan deadline closing bulanan/tahunan, serta mampu bekerja secara individu maupun tim.',
            'Bersedia ditempatkan di Head Office Jakarta dengan jam kerja Senin–Jumat (08.00–17.00 WIB).',
        ];

        $job->requirements()->delete();
        foreach ($requirements as $line) {
            JobRequirement::create([
                'job_position_id'  => $job->id,
                'requirement_type' => 'general',
                'description'      => $line,
                'is_mandatory'     => true,
            ]);
        }

        $this->command->info("✓ Lowongan dummy dibuat: [{$job->code}] {$job->title}");
        $this->command->info("  Company: {$company->name} | Dept: {$dept->name} | Kategori: {$category->name}");
        $this->command->info("  Requirements: " . count($requirements) . " baris");
        $this->command->info("  URL preview: /applicant/jobs/{$job->id}");
    }
}
