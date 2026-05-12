<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Interview extends Model {
    protected $fillable = ['application_id','scheduled_at','interview_type','location','notes','status','invitation_sent_at','invitation_sent_to','interviewer_id'];
    protected $casts = ['scheduled_at'=>'datetime'];
    public function application() { return $this->belongsTo(Application::class); }
    public function panels() { return $this->hasMany(InterviewPanel::class); }
    public function results() { return $this->hasMany(InterviewResult::class); }
}
