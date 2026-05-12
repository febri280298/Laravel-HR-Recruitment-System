<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InterviewResult extends Model {
    protected $fillable = ['interview_id','interviewer_id','total_score','communication_score','technical_score','attitude_score','recommendation','notes','pass_email_sent_at','pass_email_sent_to'];
    protected $casts    = ['pass_email_sent_at' => 'datetime'];
    public function interview() { return $this->belongsTo(Interview::class); }
    public function interviewer() { return $this->belongsTo(User::class,'interviewer_id'); }
}
