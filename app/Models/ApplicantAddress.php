<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApplicantAddress extends Model {
    protected $fillable = ['user_id','address_type','address','city','province','postal_code','is_primary'];
    public function user() { return $this->belongsTo(User::class); }
}
