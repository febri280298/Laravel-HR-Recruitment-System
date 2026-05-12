<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApplicantProfile extends Model {
    protected $fillable = ['user_id','phone','birth_place','birth_date','gender','photo','ktp_scan_path','linkedin_url','website_url','bio','religion','marital_status','blood_type','height_cm','weight_kg','nationality'];
    protected $casts = ['birth_date'=>'date'];
    public function user() { return $this->belongsTo(User::class); }
}
