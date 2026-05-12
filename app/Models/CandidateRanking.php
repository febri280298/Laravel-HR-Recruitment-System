<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CandidateRanking extends Model {
    protected $fillable = ['application_id','job_position_id','total_score','education_score','experience_score','assessment_score','interview_score','skill_match_score','rank_position'];
    public function application() { return $this->belongsTo(Application::class); }
    public function job() { return $this->belongsTo(JobPosition::class,'job_position_id'); }
}
