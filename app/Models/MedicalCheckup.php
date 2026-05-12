<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalCheckup extends Model
{
    protected $table = 'medical_checkups';

    protected $fillable = [
        'application_id','scheduled_by','clinic_id','scheduled_date',
        'clinic_name','clinic_address','clinic_phone',
        'status','result','result_notes','result_document',
        'email_sent','email_sent_at','email_sent_to','candidate_notes',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'email_sent'     => 'boolean',
        'email_sent_at'  => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function scheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class, 'clinic_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'scheduled'   => 'Terjadwal',
            'in_progress' => 'Sedang Proses',
            'completed'   => 'Selesai',
            'cancelled'   => 'Dibatalkan',
            default       => ucfirst($this->status),
        };
    }

    public function getResultLabelAttribute(): string
    {
        return match($this->result) {
            'fit'            => 'Fit / Sehat',
            'fit_with_notes' => 'Fit dengan Catatan',
            'unfit'          => 'Tidak Fit',
            'pending'        => 'Menunggu Hasil',
            default          => ucfirst($this->result),
        };
    }
}
