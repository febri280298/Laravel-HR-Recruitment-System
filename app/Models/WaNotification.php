<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaNotification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'application_id', 'event', 'recipient_phone',
        'message_body', 'device_id', 'wa_message_id',
        'message_log_id', 'status', 'error_message',
        'triggered_by', 'sent_at', 'delivered_at',
        'read_at', 'created_at',
    ];

    protected $casts = [
        'sent_at'      => 'datetime',
        'delivered_at' => 'datetime',
        'read_at'      => 'datetime',
        'created_at'   => 'datetime',
    ];

    public function application() { return $this->belongsTo(Application::class); }
    public function device()      { return $this->belongsTo(Device::class); }
}