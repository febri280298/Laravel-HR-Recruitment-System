<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Assessment extends Model {
    protected $fillable = ['application_id','title','assessment_type','scheduled_at','location','notes','status','invitation_sent_at','invitation_sent_to'];
    protected $casts = ['scheduled_at'=>'datetime'];
    public function application() { return $this->belongsTo(Application::class); }
    public function result() { return $this->hasOne(AssessmentResult::class); }
}
