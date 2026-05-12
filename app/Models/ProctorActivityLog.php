<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProctorActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['session_id', 'event_type', 'metadata'];

    protected $casts = ['metadata' => 'array', 'created_at' => 'datetime'];

    public function session() { return $this->belongsTo(PsikotestSession::class, 'session_id'); }

    public function isViolation(): bool
    {
        return in_array($this->event_type, [
            'tab_hidden', 'window_blur', 'copy_attempt',
            'paste_attempt', 'devtools_open', 'screenshot_attempt',
        ]);
    }
}
