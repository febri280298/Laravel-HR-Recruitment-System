<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds 3 fictional companies for the multi-company recruitment flow.
 * Replace these placeholder names with real company data before production use.
 */
class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name'       => 'PT Acme Technology',
                'short_name' => 'Acme Tech',
                'code'       => 'ATC',
                'address'    => 'Jl. Sudirman No. 1, Jakarta Pusat',
                'city'       => 'Jakarta',
                'phone'      => '021-0000001',
                'email'      => 'hr@example-acme.test',
                'website'    => 'www.example-acme.test',
                'about'      => 'Fictional technology & communications company — demo data for portfolio.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'PT Beta Paint Industries',
                'short_name' => 'Beta Paint',
                'code'       => 'BPI',
                'address'    => 'Jl. Industri Raya No. 12, Tangerang',
                'city'       => 'Tangerang',
                'phone'      => '021-0000002',
                'email'      => 'hr@example-beta.test',
                'website'    => 'www.example-beta.test',
                'about'      => 'Fictional paint & coating manufacturer — demo data for portfolio.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'PT Gamma Distribusi',
                'short_name' => 'Gamma Distribusi',
                'code'       => 'GMD',
                'address'    => 'Jl. TB Simatupang No. 88, Jakarta Selatan',
                'city'       => 'Jakarta Selatan',
                'phone'      => '021-0000003',
                'email'      => 'hr@example-gamma.test',
                'website'    => 'www.example-gamma.test',
                'about'      => 'Fictional manufacturing & distribution company — demo data for portfolio.',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($companies as $company) {
            DB::table('companies')->updateOrInsert(['code' => $company['code']], $company);
        }

        // Backfill any orphan jobs to the first company as a default.
        $atcId = DB::table('companies')->where('code','ATC')->value('id');
        if ($atcId) {
            DB::table('job_positions')->whereNull('company_id')->update(['company_id' => $atcId]);
        }

        $this->command->info('3 demo companies seeded.');
    }
}
