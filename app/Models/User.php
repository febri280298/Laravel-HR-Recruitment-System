<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'nik', 'password', 'role_id', 'status',
        // ── OTP / 2FA ──
        'otp_code', 'otp_expires_at', 'otp_attempts',
        'two_factor_enabled', 'otp_channel',
    ];

    protected $hidden = ['password', 'remember_token', 'otp_code'];

    protected $casts = [
        'email_verified_at'  => 'datetime',
        'otp_expires_at'     => 'datetime',
        'two_factor_enabled' => 'boolean',
    ];

    public function role()                { return $this->belongsTo(Role::class); }
    public function profile()             { return $this->hasOne(ApplicantProfile::class); }
    public function addresses()           { return $this->hasMany(ApplicantAddress::class); }
    public function documents()           { return $this->hasMany(ApplicantDocument::class); }
    public function skills()              { return $this->hasMany(ApplicantSkill::class); }
    public function education()           { return $this->hasMany(ApplicantEducation::class); }
    public function experiences()         { return $this->hasMany(ApplicantExperience::class); }
    public function applications()        { return $this->hasMany(Application::class); }
    public function notifications()       { return $this->hasMany(Notification::class); }
    public function unreadNotifications() { return $this->notifications()->where('is_read', false); }
    public function activityLogs()        { return $this->hasMany(ActivityLog::class); }

    public function isAdmin(): bool     { return $this->role?->slug === 'admin'; }
    public function isHrd(): bool       { return $this->role?->slug === 'hrd'; }
    public function isApplicant(): bool { return $this->role?->slug === 'applicant'; }

    public function getAvatarUrlAttribute(): string
    {
        return $this->profile?->photo ? asset('storage/' . $this->profile->photo) : '';
    }

    /**
     * Hitung kelengkapan profil kandidat (0-100).
     * Bobot per kategori = 100 / 8 = 12.5 poin.
     * Dipakai sebagai gate: kandidat hanya boleh apply lowongan kalau ≥50%.
     */
    public function profileCompletion(): int
    {
        $score = 0;
        $weight = 100 / 8;
        $p = $this->profile;

        // 1. Data pribadi dasar (nama, email, phone)
        if ($this->name && $this->email && $p?->phone) $score += $weight;
        // 2. Tempat & tanggal lahir + gender
        if ($p?->birth_place && $p?->birth_date && $p?->gender) $score += $weight;
        // 3. Foto KTP terupload
        if ($p?->ktp_scan_path) $score += $weight;
        // 4. Min 1 alamat
        if ($this->addresses()->exists()) $score += $weight;
        // 5. Min 1 pendidikan
        if ($this->education()->exists()) $score += $weight;
        // 6. Min 1 pengalaman ATAU min 1 skill (fresh grad bisa skill saja)
        if ($this->experiences()->exists() || $this->skills()->exists()) $score += $weight;
        // 7. Min 2 skill
        if ($this->skills()->count() >= 2) $score += $weight;
        // 8. Min 1 dokumen (CV/portfolio/sertifikat)
        if ($this->documents()->exists()) $score += $weight;

        return (int) round($score);
    }
}
