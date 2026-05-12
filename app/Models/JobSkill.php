<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobSkill extends Model {
    protected $fillable = ['job_position_id','skill_name','level','is_mandatory','weight'];
    public function job() { return $this->belongsTo(JobPosition::class,'job_position_id'); }
}
