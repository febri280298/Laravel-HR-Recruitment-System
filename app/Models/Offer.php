<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Offer extends Model {
    protected $fillable = ['application_id','offered_salary','start_date','notes','status','expires_at'];
    protected $casts = ['start_date'=>'date','expires_at'=>'datetime'];
    public function application() { return $this->belongsTo(Application::class); }
}
