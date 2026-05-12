<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    public function index() {
        $settings = SystemSetting::pluck('value','key');
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request) {
        // Pisahkan setting email dan setting umum
        $emailFields = ['mail_mailer','mail_host','mail_port','mail_username','mail_password','mail_encryption','mail_from_address','mail_from_name'];

        foreach ($request->except(['_token','_method']) as $key => $value) {
            // Skip file upload — handled by separate method
            if ($request->hasFile($key)) continue;
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Jika ada setting email, update file .env juga
        $hasEmailUpdate = false;
        foreach ($emailFields as $field) {
            if ($request->has($field)) {
                $hasEmailUpdate = true;
                $this->updateEnv(strtoupper($field), $request->input($field) ?? '');
            }
        }

        return back()->with('success', 'Pengaturan berhasil disimpan!' . ($hasEmailUpdate ? ' Konfigurasi email telah diperbarui.' : ''));
    }

    public function updateBranding(Request $request) {
        $request->validate([
            'branding_logo'         => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:1024',
            'branding_brand_text'   => 'nullable|string|max:50',
            'branding_show_text'    => 'nullable|in:0,1',
            'branding_primary_color'=> 'nullable|regex:/^#[A-Fa-f0-9]{6}$/',
            'branding_accent_color' => 'nullable|regex:/^#[A-Fa-f0-9]{6}$/',
            'branding_topnav_bg'    => 'nullable|regex:/^#[A-Fa-f0-9]{6}$/',
            'branding_topnav_text'  => 'nullable|regex:/^#[A-Fa-f0-9]{6}$/',
        ]);

        // Upload logo baru kalau ada
        if ($request->hasFile('branding_logo')) {
            $oldLogo = SystemSetting::where('key','branding_logo')->value('value');
            if ($oldLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldLogo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }
            $ext  = $request->file('branding_logo')->getClientOriginalExtension();
            $path = $request->file('branding_logo')->storeAs('branding', 'logo-' . time() . '.' . $ext, 'public');
            SystemSetting::updateOrCreate(['key' => 'branding_logo'], ['value' => $path]);
        }

        // Tombol "Hapus Logo"
        if ($request->boolean('remove_logo')) {
            $oldLogo = SystemSetting::where('key','branding_logo')->value('value');
            if ($oldLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldLogo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLogo);
            }
            SystemSetting::where('key','branding_logo')->delete();
        }

        // Save text & color settings
        foreach (['branding_brand_text','branding_show_text','branding_primary_color','branding_accent_color','branding_topnav_bg','branding_topnav_text'] as $key) {
            if ($request->has($key)) {
                SystemSetting::updateOrCreate(['key' => $key], ['value' => $request->input($key) ?? '']);
            }
        }

        return back()->with('success', '🎨 Branding tersimpan! Refresh halaman lain untuk melihat perubahan.');
    }

    public function testEmail(Request $request) {
        $request->validate(['test_email' => 'required|email']);

        // Apply email config dari database
        $this->applyEmailConfig();

        try {
            Mail::raw('Ini adalah email test dari RecruitSys. Konfigurasi email Anda berfungsi dengan baik! ✅', function($msg) use ($request) {
                $msg->to($request->test_email)
                    ->subject('✅ Test Email — RecruitSys');
            });
            return back()->with('success', '✅ Email test berhasil dikirim ke ' . $request->test_email);
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal kirim email: ' . $e->getMessage());
        }
    }

    public function backup() {
        try {
            $db       = config('database.connections.mysql');
            $filename = 'backup_' . date('Y-m-d_His') . '.sql';
            $file     = storage_path('app/' . $filename);

            // ── Cari path mysqldump (XAMPP Windows & Linux) ──
            $mysqldumpPaths = [
                'mysqldump',                                    // PATH default
                'C:\\xampp\\mysql\\bin\\mysqldump.exe',     // XAMPP Windows default
                'C:\\xampp7\\mysql\\bin\\mysqldump.exe',
                'C:\\wamp64\\bin\\mysql\\mysql8.0.31\\bin\\mysqldump.exe',
                '/usr/bin/mysqldump',
                '/usr/local/bin/mysqldump',
            ];

            $mysqldump = null;
            foreach ($mysqldumpPaths as $path) {
                $test = trim(shell_exec(escapeshellcmd($path) . ' --version 2>&1'));
                if ($test && str_contains(strtolower($test), 'mysqldump')) {
                    $mysqldump = $path;
                    break;
                }
            }

            if ($mysqldump) {
                // ── Gunakan mysqldump ──
                $password = $db['password'] !== '' ? '-p' . escapeshellarg($db['password']) : '';
                $host     = $db['host'] ?? '127.0.0.1';
                $port     = $db['port'] ?? 3306;
                $cmd = sprintf(
                    '%s -h%s -P%s -u%s %s %s > %s 2>&1',
                    escapeshellcmd($mysqldump),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($db['username']),
                    $password,
                    escapeshellarg($db['database']),
                    escapeshellarg($file)
                );
                exec($cmd, $output, $code);

                if ($code !== 0 || !file_exists($file) || filesize($file) < 10) {
                    // Fallback ke PHP native jika mysqldump gagal
                    $this->backupWithPHP($db, $file);
                }
            } else {
                // ── Fallback: PHP native backup ──
                $this->backupWithPHP($db, $file);
            }

            if (file_exists($file) && filesize($file) > 0) {
                return response()->download($file, $filename, [
                    'Content-Type'        => 'application/octet-stream',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ])->deleteFileAfterSend(true);
            }

            return back()->with('error', '❌ Backup gagal dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Backup gagal: ' . $e->getMessage());
        }
    }

    private function backupWithPHP(array $db, string $file): void
    {
        $pdo = new \PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $db['host'] ?? '127.0.0.1',
                $db['port'] ?? 3306,
                $db['database']
            ),
            $db['username'],
            $db['password'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
        );

        $sql  = "-- RecruitSys Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . $db['database'] . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $sql .= "SET SQL_MODE=\"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sql .= "SET NAMES utf8mb4;\n\n";

        // Ambil semua tabel
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            // DROP + CREATE TABLE
            $createRow = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
            $sql .= "\n-- Table: `$table`\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createRow['Create Table'] . ";\n\n";

            // INSERT data
            $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(\PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
                $sql .= "INSERT INTO `$table` ($cols) VALUES\n";
                $vals = [];
                foreach ($rows as $row) {
                    $escaped = array_map(fn($v) =>
                        is_null($v) ? 'NULL' : $pdo->quote((string)$v),
                        array_values($row)
                    );
                    $vals[] = '(' . implode(', ', $escaped) . ')';
                }
                $sql .= implode(",\n", $vals) . ";\n";
            }
        }

        $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($file, $sql);
    }

    private function applyEmailConfig() {
        $map = [
            'mail_mailer'       => 'mail.default',
            'mail_host'         => 'mail.mailers.smtp.host',
            'mail_port'         => 'mail.mailers.smtp.port',
            'mail_username'     => 'mail.mailers.smtp.username',
            'mail_password'     => 'mail.mailers.smtp.password',
            'mail_encryption'   => 'mail.mailers.smtp.encryption',
            'mail_from_address' => 'mail.from.address',
            'mail_from_name'    => 'mail.from.name',
        ];
        foreach ($map as $key => $configKey) {
            $val = SystemSetting::where('key', $key)->value('value');
            if ($val) Config::set($configKey, $val);
        }
    }

    private function updateEnv(string $key, string $value) {
        $path = base_path('.env');
        if (!file_exists($path)) return;
        $env = file_get_contents($path);
        $value = str_contains($value, ' ') ? '"' . $value . '"' : $value;
        if (preg_match('/^' . $key . '=/m', $env)) {
            $env = preg_replace('/^' . $key . '=.*/m', $key . '=' . $value, $env);
        } else {
            $env .= "\n" . $key . '=' . $value;
        }
        file_put_contents($path, $env);
    }
}
