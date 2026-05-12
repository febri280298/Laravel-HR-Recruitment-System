<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobRequirement extends Model {
    protected $fillable = ['job_position_id','requirement_type','description','is_mandatory'];
    public function job() { return $this->belongsTo(JobPosition::class,'job_position_id'); }
}
