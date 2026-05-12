<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Hiring extends Model {
    protected $table    = 'hiring';
    protected $fillable = ['application_id','hired_by','start_date','position','salary','offered_salary','offering_date','offering_expires','offering_notes','offering_file','offering_file_name','department_id','job_position_id','notes','status','position_type','contract_type','email_sent','invitation_sent_at','invitation_sent_to','welcome_email_sent_at','welcome_email_sent_to','candidate_signature','signed_at','sign_token','contract_sent','signature_method','signed_full_name','signed_ip','signed_user_agent','signature_hash','offering_token','offering_token_expires_at'];
    protected $casts    = ['start_date' => 'date', 'offering_date' => 'date', 'offering_expires' => 'date', 'invitation_sent_at' => 'datetime', 'welcome_email_sent_at' => 'datetime', 'signed_at' => 'datetime', 'contract_sent' => 'boolean', 'offering_token_expires_at' => 'datetime'];
    public function application() { return $this->belongsTo(Application::class); }
    public function hiredBy()     { return $this->belongsTo(User::class, 'hired_by'); }
}