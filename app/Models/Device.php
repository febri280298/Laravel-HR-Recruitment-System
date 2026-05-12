<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Device extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'phone_number', 'session_id',
        'status', 'qr_code', 'connected_at',
    ];

    protected $casts = [
        'connected_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function isConnected(): bool
    {
        return $this->status === 'connected';
    }
}