<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PsikotestQuestion extends Model {
    protected $fillable = ['package_id','question','type','options','correct_answer','points','order','image'];
    protected $casts = ['options'=>'array'];

    public function package() { return $this->belongsTo(PsikotestPackage::class,'package_id'); }
    public function answers() { return $this->hasMany(PsikotestAnswer::class,'question_id'); }
}
