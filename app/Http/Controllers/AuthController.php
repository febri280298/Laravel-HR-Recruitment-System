<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\ApplicantProfile;
use App\Services\OCRService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use App\Models\OtpVerification;
use App\Models\SystemSetting;
use App\Mail\OtpVerificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class AuthController extends Controller
{
    protected OCRService $ocrService;

    public function __construct(OCRService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $request->validate(['login' => 'required', 'password' => 'required']);
        $login = $request->input('login');
        $field = strlen($login) >= 16 && ctype_digit($login) ? 'nik' : 'email';
        $credentials = [$field => $login, 'password' => $request->password];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['login' => 'Akun Anda tidak aktif.']);
            }
            // License checkpoint — block login kalau trial sudah expired.
            // Login flow adalah bottleneck terpenting; hapus baris ini = customer
            // bisa pakai semua fitur. Tapi banyak checkpoint lain di codebase
            // (lihat app/Support/LicenseGuard.php docblock).
            if (\App\Support\LicenseGuard::isExpired()) {
                Auth::logout();
                return redirect()->route('license.expired');
            }
            $role = $user->role->slug ?? 'applicant';
            $redirects = ['admin' => route('admin.dashboard'), 'hrd' => route('hrd.dashboard'), 'applicant' => route('applicant.dashboard')];
            return redirect($redirects[$role] ?? route('applicant.dashboard'));
        }
        return back()->withErrors(['login' => 'NIK/Email atau password salah.'])->withInput();
    }

    public function showRegister() { return view('auth.register'); }

    // ── Validasi NIK (format + simulasi Dukcapil) ──────────────────
    public function validateNik(Request $request)
    {
        $nik = $request->nik;

        // Cek format 16 digit
        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return response()->json(['valid' => false, 'message' => 'NIK harus 16 digit angka.']);
        }

        // Cek apakah NIK sudah terdaftar
        if (\App\Models\User::where('nik', $nik)->exists()) {
            return response()->json(['valid' => false, 'message' => 'NIK sudah terdaftar di sistem.']);
        }

        // Validasi kode wilayah (2 digit pertama: 11-96 kode provinsi Indonesia)
        $prov = (int) substr($nik, 0, 2);
        if ($prov < 11 || $prov > 96) {
            return response()->json(['valid' => false, 'message' => 'Kode wilayah NIK tidak valid.']);
        }

        // Validasi tanggal lahir dari NIK (digit 7-12)
        $tglRaw = (int) substr($nik, 6, 2);
        $tgl = $tglRaw > 40 ? $tglRaw - 40 : $tglRaw; // perempuan +40
        $bln = (int) substr($nik, 8, 2);
        if ($tgl < 1 || $tgl > 31 || $bln < 1 || $bln > 12) {
            return response()->json(['valid' => false, 'message' => 'Tanggal lahir pada NIK tidak valid.']);
        }

        return response()->json(['valid' => true, 'message' => 'NIK valid dan terdaftar.']);
    }

    // ── Kirim OTP ─────────────────────────────────────────────────
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = mb_strtolower(trim($request->email));

        if (\App\Models\User::where('email', $email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Email sudah terdaftar.']);
        }
        if (OtpVerification::isLocked($email)) {
            return response()->json(['success' => false, 'message' => 'Email ini sedang dikunci karena terlalu banyak percobaan salah. Coba lagi 15 menit.'], 429);
        }

        try {
            $otp = OtpVerification::generate($email, $request->ip());
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 429);
        }

        // Mail di-queue (Mailable implements ShouldQueue) — non-blocking, kembali instant
        try {
            Mail::to($email)->send(new OtpVerificationMail($otp, $request->name ?? ''));
        } catch (\Throwable $e) {
            \Log::warning('OTP queue error: ' . $e->getMessage());
        }
        return response()->json(['success' => true, 'message' => 'Kode OTP sedang dikirim ke ' . $email . '. Cek inbox/spam dalam beberapa detik.']);
    }

    // ── Verifikasi OTP ────────────────────────────────────────────
    public function verifyOtp(Request $request)
    {
        $request->validate(['email' => 'required|email', 'otp' => 'required|digits:6']);
        $email = mb_strtolower(trim($request->email));

        if (OtpVerification::isLocked($email)) {
            return response()->json(['success' => false, 'message' => 'Email ini sedang dikunci. Coba lagi nanti.'], 429);
        }

        if (OtpVerification::verify($email, $request->otp)) {
            session(['otp_verified_email' => $email]);
            return response()->json(['success' => true, 'message' => 'Email berhasil diverifikasi!']);
        }

        return response()->json(['success' => false, 'message' => 'Kode OTP tidak valid atau sudah kadaluarsa.']);
    }

    public function register(Request $request)
    {
        // Cek OTP sudah diverifikasi
        if (session('otp_verified_email') !== $request->email) {
            return back()->withErrors(['email' => 'Email belum diverifikasi dengan OTP.'])->withInput();
        }

        $request->validate([
            'nik' => 'required|digits:16|unique:users,nik',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'ktp_image' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $role = Role::where('slug', 'applicant')->firstOrFail();

        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'status' => 'active',
        ]);

        // Upload KTP
        $ktpPath = null;
        if ($request->hasFile('ktp_image')) {
            $ktpPath = $request->file('ktp_image')->store('ktp', 'public');
        }

        // Create profile
        ApplicantProfile::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'ktp_scan_path' => $ktpPath,
        ]);

        // Create address
        if ($request->address) {
            $user->addresses()->create(['address' => $request->address, 'address_type' => 'ktp', 'is_primary' => true]);
        }

        session()->forget('otp_verified_email');
        Auth::login($user);
        return redirect()->route('applicant.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di RecruitSys.');
    }

    // ============================================================
    // FORGOT / RESET PASSWORD
    // ============================================================

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendForgotOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = mb_strtolower(trim($request->email));

        // Generic response — jangan bocorkan apakah email terdaftar atau tidak (anti enumeration)
        $genericOk = response()->json(['success' => true, 'message' => 'Kalau email terdaftar, kode OTP sudah dikirim ke ' . $email . '. Cek inbox/spam dalam beberapa detik.']);

        $user = User::where('email', $email)->where('status', 'active')->first();
        if (!$user) {
            // Tetap response sukses (timing-safe behaviour optional, sederhananya: kirim "sudah dikirim")
            return $genericOk;
        }

        if (OtpVerification::isLocked($email)) {
            return response()->json(['success' => false, 'message' => 'Terlalu banyak percobaan salah. Coba lagi dalam 15 menit.'], 429);
        }

        try {
            $otp = OtpVerification::generate($email, $request->ip());
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 429);
        }

        try {
            Mail::to($email)->send(new OtpVerificationMail($otp, $user->name ?? ''));
        } catch (\Throwable $e) {
            \Log::warning('Forgot password OTP queue error: ' . $e->getMessage());
        }

        // Simpan email di session — supaya halaman /reset-password tahu untuk siapa
        session(['forgot_password_email' => $email]);

        return $genericOk;
    }

    public function showResetPassword()
    {
        if (!session('forgot_password_email')) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Sesi reset password tidak ditemukan. Silakan minta OTP baru.']);
        }
        return view('auth.reset-password', ['email' => session('forgot_password_email')]);
    }

    public function resetPassword(Request $request)
    {
        $email = session('forgot_password_email');
        if (!$email) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Sesi reset password tidak ditemukan.']);
        }

        $request->validate([
            'otp'      => 'required|digits:6',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        if (OtpVerification::isLocked($email)) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan salah. Coba lagi dalam 15 menit.']);
        }

        if (!OtpVerification::verify($email, $request->otp)) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kadaluarsa.']);
        }

        $user = User::where('email', $email)->where('status', 'active')->first();
        if (!$user) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        session()->forget('forgot_password_email');

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    }

    private function applyEmailConfig()
    {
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }

    public function processOCR(Request $request)
    {
        $request->validate(['ktp_image' => 'required|image|mimes:jpg,jpeg,png|max:1024']);
        $path = $request->file('ktp_image')->store('temp/ocr', 'public');
        $result = $this->ocrService->processKTP($path);
        Storage::disk('public')->delete($path);
        return response()->json($result);
    }
}