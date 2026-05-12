<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JobCategory extends Model {
    protected $fillable = ['name','slug','description'];
    public function jobPositions() { return $this->hasMany(JobPosition::class,'category_id'); }
}
