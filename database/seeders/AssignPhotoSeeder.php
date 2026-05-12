<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Role;
use App\Models\ApplicantProfile;

/**
 *  php artisan db:seed --class=AssignPhotoSeeder
 *
 * Download foto profil random untuk SEMUA kandidat (atau hanya yg belum punya).
 * Pakai randomuser.me — foto bebas-pakai, gender-aware (male/female folder).
 */
class AssignPhotoSeeder extends Seeder
{
    public function run(): void
    {
        $applicantRole = Role::where('slug', 'applicant')->first();
        $users = User::where('role_id', $applicantRole->id)
            ->with('profile')
            ->get();

        if ($users->isEmpty()) {
            $this->command->warn('Tidak ada applicant.');
            return;
        }

        $this->command->info("📸 Memproses {$users->count()} kandidat...");
        $count = 0;
        $skipped = 0;

        foreach ($users as $user) {
            $profile = $user->profile;
            if (! $profile) {
                $skipped++;
                continue;
            }
            // Skip kalau sudah ada foto + file masih ada
            if ($profile->photo && Storage::disk('public')->exists($profile->photo)) {
                $skipped++;
                continue;
            }

            $gender = $profile->gender === 'female' ? 'women' : 'men';
            $idx    = ($user->id % 99) + 1;  // 1-99
            $url    = "https://randomuser.me/api/portraits/{$gender}/{$idx}.jpg";

            $bytes = $this->fetchViaCurl($url);
            if (! $bytes) {
                $this->command->warn("  ! gagal download {$user->name}");
                continue;
            }

            $path = "documents/{$user->id}/photo.jpg";
            Storage::disk('public')->put($path, $bytes);
            $profile->update(['photo' => $path]);

            $count++;
            $this->command->line("  ✓ {$user->name} ({$gender})");
        }

        $this->command->info('');
        $this->command->info("✅ Selesai — {$count} foto baru di-set, {$skipped} di-skip (sudah ada).");
    }

    private function fetchViaCurl(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 RecruitSys',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body === false || $code >= 400 || strlen((string)$body) < 500) return null;
        return $body;
    }
}
