<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name'       => 'PT Bonecom Tricom',
                'short_name' => 'Bonecom Tricom',
                'code'       => 'BTC',
                'address'    => 'Jl. Sudirman No. 1, Jakarta Pusat',
                'city'       => 'Jakarta',
                'phone'      => '021-5550001',
                'email'      => 'hr@bonecomtricom.co.id',
                'website'    => 'www.bonecomtricom.co.id',
                'about'      => 'PT Bonecom Tricom adalah perusahaan yang bergerak di bidang teknologi dan komunikasi.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'PT Bonecom Tricom Paint Tech',
                'short_name' => 'Bonecom Paint Tech',
                'code'       => 'BTP',
                'address'    => 'Jl. Industri Raya No. 12, Tangerang',
                'city'       => 'Tangerang',
                'phone'      => '021-5550002',
                'email'      => 'hr@bonecompainttech.co.id',
                'website'    => 'www.bonecompainttech.co.id',
                'about'      => 'PT Bonecom Tricom Paint Tech bergerak di bidang industri cat dan material bangunan.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'PT Ravalia Inti Mandiri',
                'short_name' => 'Ravalia Inti Mandiri',
                'code'       => 'RIM',
                'address'    => 'Jl. TB Simatupang No. 88, Jakarta Selatan',
                'city'       => 'Jakarta Selatan',
                'phone'      => '021-5550003',
                'email'      => 'hr@ravaliaintimandiri.co.id',
                'website'    => 'www.ravaliaintimandiri.co.id',
                'about'      => 'PT Ravalia Inti Mandiri bergerak di bidang manufaktur dan distribusi.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($companies as $company) {
            DB::table('companies')->updateOrInsert(['code' => $company['code']], $company);
        }

        // Assign lowongan yang sudah ada ke perusahaan pertama sebagai default
        $btcId = DB::table('companies')->where('code','BTC')->value('id');
        if ($btcId) {
            DB::table('job_positions')->whereNull('company_id')->update(['company_id' => $btcId]);
        }

        $this->command->info('3 perusahaan berhasil di-seed.');
    }
}
