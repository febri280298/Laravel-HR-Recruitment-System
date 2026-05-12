<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApplicantDocument extends Model {
    protected $fillable = ['user_id','document_type','document_name','file_path','file_size'];
    public function user() { return $this->belongsTo(User::class); }
}
