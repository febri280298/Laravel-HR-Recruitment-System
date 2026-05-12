<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Screening extends Model {
    protected $fillable = ['application_id','screened_by','result','notes','score','pass_email_sent_at','pass_email_sent_to'];
    protected $casts    = ['pass_email_sent_at' => 'datetime'];
    public function application() { return $this->belongsTo(Application::class); }
    public function screener() { return $this->belongsTo(User::class,'screened_by'); }
    public function notes() { return $this->hasMany(ScreeningNote::class); }
}
