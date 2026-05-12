<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssessmentResult extends Model {
    protected $fillable = ['assessment_id','score','percentage','result','notes'];
    public function assessment() { return $this->belongsTo(Assessment::class); }
}
