<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class McuTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'uploaded_by',
        'name',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* ── Relasi ── */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /* ── Accessor ── */

    /** URL publik file */
    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    /** Ukuran file dalam format manusiawi (KB / MB) */
    public function getFileSizeHumanAttribute(): string
    {
        if (!$this->file_size) return '-';
        if ($this->file_size >= 1_048_576) {
            return number_format($this->file_size / 1_048_576, 2) . ' MB';
        }
        return number_format($this->file_size / 1_024, 1) . ' KB';
    }

    /** Apakah file ini adalah PDF */
    public function getIsPdfAttribute(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /** Ikon FontAwesome sesuai tipe file */
    public function getFileIconAttribute(): string
    {
        return match ($this->mime_type) {
            'application/pdf'                                                              => 'fa-file-pdf text-danger',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'     => 'fa-file-word text-primary',
            default                                                                        => 'fa-file text-secondary',
        };
    }
}
