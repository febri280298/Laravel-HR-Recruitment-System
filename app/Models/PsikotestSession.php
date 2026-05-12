<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PsikotestSession extends Model {
    protected $fillable = ['application_id','package_id','assigned_by','status','started_at','completed_at','expires_at','score','total_correct','total_questions','result','notes','proctor_enabled','violation_count','camera_consent','camera_consent_at','invitation_sent_at','invitation_sent_to'];
    protected $casts = ['started_at'=>'datetime','completed_at'=>'datetime','expires_at'=>'datetime','camera_consent_at'=>'datetime','proctor_enabled'=>'boolean','camera_consent'=>'boolean','invitation_sent_at'=>'datetime'];

    public function application()   { return $this->belongsTo(Application::class); }
    public function package()       { return $this->belongsTo(PsikotestPackage::class,'package_id'); }
    public function assignedBy()    { return $this->belongsTo(User::class,'assigned_by'); }
    public function answers()       { return $this->hasMany(PsikotestAnswer::class,'session_id'); }
    public function snapshots()     { return $this->hasMany(ProctorSnapshot::class,'session_id'); }
    public function activityLogs()  { return $this->hasMany(ProctorActivityLog::class,'session_id'); }

    public function getIsExpiredAttribute() {
        return $this->expires_at && now()->isAfter($this->expires_at) && $this->status !== 'completed';
    }
    public function getStatusLabelAttribute() {
        return ['pending'=>'Menunggu','in_progress'=>'Sedang Dikerjakan','completed'=>'Selesai','expired'=>'Kadaluarsa'][$this->status] ?? $this->status;
    }
}
