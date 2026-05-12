<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaNotificationTemplate extends Model
{
    protected $fillable = [
        'event', 'name', 'position_type',
        'body', 'is_active', 'auto_send',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'auto_send'  => 'boolean',
    ];
}