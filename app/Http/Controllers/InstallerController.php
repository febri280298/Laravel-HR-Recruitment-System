<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rules\Password;

class InstallerController extends Controller
{
    public function index() {
        if ($this->isInstalled()) return redirect()->route('login');
        return redirect()->route('install.step', 1);
    }

    public function step(int $step) {
        if ($this->isInstalled() && $step < 6) return redirect()->route('login');
        return view('installer.index', ['currentStep' => $step]);
    }

    public function checkRequirements(Request $request) {
        return redirect()->route('install.step', 2);
    }

    public function testDatabase(Request $request) {
        $request->validate(['db_host'=>'required','db_name'=>'required','db_user'=>'required']);
        try {
            $pdo = new \PDO("mysql:host={$request->db_host};port={$request->db_port};dbname={$request->db_name}", $request->db_user, $request->db_pass);
            return response()->json(['success' => true, 'message' => 'Koneksi berhasil!']);
        } catch (\PDOException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function saveDatabase(Request $request) {
        $request->validate(['db_host'=>'required','db_name'=>'required','db_user'=>'required']);
        try {
            $pdo = new \PDO("mysql:host={$request->db_host};port={$dbPort};dbname={$request->db_name}", $request->db_user, $request->db_pass ?? '');
        } catch (\PDOException $e) {
            return back()->with('db_error', 'Koneksi gagal: ' . $e->getMessage())->withInput();
        }
        $envPath = base_path('.env');
        $env = File::exists($envPath) ? File::get($envPath) : File::get(base_path('.env.example'));
        $replacements = [
            'DB_HOST' => $request->db_host,
            'DB_PORT' => $request->db_port ?? '3306',
            'DB_DATABASE' => $request->db_name,
            'DB_USERNAME' => $request->db_user,
            'DB_PASSWORD' => $request->db_pass ?? '',
        ];
        foreach ($replacements as $key => $value) {
            $env = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $env);
        }
        File::put($envPath, $env);
        return redirect()->route('install.step', 4);
    }

    public function runMigrations(Request $request) {
        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
            return response()->json(['success' => true, 'message' => 'Migrasi berhasil!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function createAdmin(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
        $role = Role::where('slug', 'admin')->first();
        if (!$role) return back()->withErrors(['name' => 'Role admin tidak ditemukan. Jalankan instalasi database terlebih dahulu.']);
        User::create(['name'=>$request->name,'email'=>$request->email,'password'=>Hash::make($request->password),'role_id'=>$role->id,'status'=>'active']);
        File::put(storage_path('installed'), date('Y-m-d H:i:s'));
        return redirect()->route('install.step', 6)->with('admin_email', $request->email);
    }

    protected function isInstalled(): bool {
        return File::exists(storage_path('installed'));
    }
}
