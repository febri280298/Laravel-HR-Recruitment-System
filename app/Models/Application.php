<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// MedicalCheckup model used via relationship

class Application extends Model
{
    protected $fillable = ['user_id','job_position_id','status','cover_letter','ranking_score','ranking_position','applied_at'];
    protected $casts = ['applied_at'=>'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function job() { return $this->belongsTo(JobPosition::class,'job_position_id'); }
    public function documents() { return $this->hasMany(ApplicationDocument::class); }
    public function statusLogs() { return $this->hasMany(ApplicationStatusLog::class); }
    public function screenings() { return $this->hasMany(Screening::class); }
    public function interviews() { return $this->hasMany(Interview::class); }
    public function medicalCheckup() { return $this->hasOne(MedicalCheckup::class); }
    public function psikotestSessions() { return $this->hasMany(\App\Models\PsikotestSession::class); }
    public function assessments() { return $this->hasMany(Assessment::class); }
    public function offer() { return $this->hasOne(Offer::class); }
    public function hiring() { return $this->hasOne(Hiring::class); }
    public function waNotifications() { return $this->hasMany(\App\Models\WaNotification::class); }

    public function updateStatus(string $status, ?string $notes = null): void {
        $old = $this->status;
        $this->update(['status'=>$status]);
        $this->statusLogs()->create(['from_status'=>$old,'to_status'=>$status,'notes'=>$notes,'changed_by'=>auth()->id()]);
        \App\Services\RecruitStageCounter::flush();
    }
}
