<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TrialSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Ambil job IDs
        $staffJobIds    = DB::table('job_positions')->where('position_type','staff')->where('status','active')->pluck('id')->toArray();
        $nonStaffJobIds = DB::table('job_positions')->where('position_type','non_staff')->where('status','active')->pluck('id')->toArray();

        if (empty($staffJobIds))    { $this->command->error('Tidak ada job staff aktif!'); return; }
        if (empty($nonStaffJobIds)) { $this->command->error('Tidak ada job non_staff aktif!'); return; }

        // Ambil role_id applicant
        $roleId = DB::table('roles')->whereIn('name',['applicant','pelamar','Applicant','Pelamar'])->value('id') ?? null;

        // ── 6 Kandidat STAFF ─────────────────────────────────────
        $staffCandidates = [
            ['name'=>'Andi Prasetyo',   'email'=>'andi.prasetyo@trial.com',   'nik'=>'3201010101010001'],
            ['name'=>'Bela Kusuma',     'email'=>'bela.kusuma@trial.com',     'nik'=>'3201010101010002'],
            ['name'=>'Candra Wijaya',   'email'=>'candra.wijaya@trial.com',   'nik'=>'3201010101010003'],
            ['name'=>'Dewi Rahayu',     'email'=>'dewi.rahayu@trial.com',     'nik'=>'3201010101010004'],
            ['name'=>'Eko Santoso',     'email'=>'eko.santoso@trial.com',     'nik'=>'3201010101010005'],
            ['name'=>'Fitri Handayani', 'email'=>'fitri.handayani@trial.com', 'nik'=>'3201010101010006'],
        ];

        // ── 9 Kandidat NON-STAFF ─────────────────────────────────
        $nonStaffCandidates = [
            ['name'=>'Galih Permana',   'email'=>'galih.permana@trial.com',   'nik'=>'3201010101010007'],
            ['name'=>'Hana Pertiwi',    'email'=>'hana.pertiwi@trial.com',    'nik'=>'3201010101010008'],
            ['name'=>'Irwan Setiawan',  'email'=>'irwan.setiawan@trial.com',  'nik'=>'3201010101010009'],
            ['name'=>'Joko Susanto',    'email'=>'joko.susanto@trial.com',    'nik'=>'3201010101010010'],
            ['name'=>'Kartika Sari',    'email'=>'kartika.sari@trial.com',    'nik'=>'3201010101010011'],
            ['name'=>'Lutfi Hakim',     'email'=>'lutfi.hakim@trial.com',     'nik'=>'3201010101010012'],
            ['name'=>'Maya Indah',      'email'=>'maya.indah@trial.com',      'nik'=>'3201010101010013'],
            ['name'=>'Nanda Putra',     'email'=>'nanda.putra@trial.com',     'nik'=>'3201010101010014'],
            ['name'=>'Okta Firmansyah', 'email'=>'okta.firmansyah@trial.com', 'nik'=>'3201010101010015'],
        ];

        $inserted = 0;

        foreach ([
            ['candidates' => $staffCandidates,    'jobIds' => $staffJobIds],
            ['candidates' => $nonStaffCandidates, 'jobIds' => $nonStaffJobIds],
        ] as $group) {
            foreach ($group['candidates'] as $c) {
                // Skip jika email atau NIK sudah ada
                if (DB::table('users')->where('email',$c['email'])->exists()) {
                    $this->command->warn("Skip (sudah ada): {$c['email']}");
                    continue;
                }

                // Insert user
                $userId = DB::table('users')->insertGetId([
                    'name'              => $c['name'],
                    'email'             => $c['email'],
                    'nik'               => $c['nik'],
                    'role_id'           => $roleId,
                    'password'          => Hash::make('password123'),
                    'status'            => 'active',
                    'email_verified_at' => $now,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);

                // Insert profil
                DB::table('applicant_profiles')->insert([
                    'user_id'    => $userId,
                    'phone'      => '08' . rand(100000000, 999999999),
                    'birth_place'=> 'Jakarta',
                    'birth_date' => Carbon::now()->subYears(rand(22,35))->format('Y-m-d'),
                    'gender'     => rand(0,1) ? 'male' : 'female',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Insert application
                $jobId = $group['jobIds'][array_rand($group['jobIds'])];
                DB::table('applications')->insert([
                    'user_id'         => $userId,
                    'job_position_id' => $jobId,
                    'status'          => 'applied',
                    'applied_at'      => $now,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);

                $inserted++;
                $this->command->line("  ✓ {$c['name']} ({$c['email']})");
            }
        }

        $this->command->info("✅ {$inserted} kandidat berhasil dibuat (6 staff + 9 non-staff)");
        $this->command->info("   Password: password123");
    }
}