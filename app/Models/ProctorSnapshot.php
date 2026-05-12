<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProctorSnapshot extends Model
{
    public $timestamps = false;

    protected $fillable = ['session_id', 'image_path', 'face_detected'];

    protected $casts = ['face_detected' => 'boolean', 'created_at' => 'datetime'];

    public function session() { return $this->belongsTo(PsikotestSession::class, 'session_id'); }
}
