<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ScreeningNote extends Model {
    protected $fillable = ['screening_id','note','added_by'];
    public function screening() { return $this->belongsTo(Screening::class); }
}
