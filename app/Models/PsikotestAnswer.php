<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PsikotestAnswer extends Model {
    protected $fillable = ['session_id','question_id','answer','is_correct','points_earned'];
    protected $casts = ['is_correct'=>'boolean'];

    public function session()  { return $this->belongsTo(PsikotestSession::class,'session_id'); }
    public function question() { return $this->belongsTo(PsikotestQuestion::class,'question_id'); }
}
