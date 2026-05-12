<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApplicantEducation extends Model {
    protected $table = 'applicant_education';
    protected $fillable = ['user_id','education_level','institution_name','field_of_study','graduation_year','gpa','description'];
    public function user() { return $this->belongsTo(User::class); }
}
