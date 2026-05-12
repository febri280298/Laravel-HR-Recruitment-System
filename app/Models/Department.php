<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Department extends Model {
    use SoftDeletes;
    protected $fillable = ['name','code','description','head_user_id','status'];
    public function jobPositions() { return $this->hasMany(JobPosition::class); }
    public function head() { return $this->belongsTo(User::class,'head_user_id'); }
    public function scopeActive($q) { return $q->where('status','active'); }
}
