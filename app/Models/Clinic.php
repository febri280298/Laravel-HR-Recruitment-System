<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clinic extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name','code','address','city','phone','email',
        'pic_name','pic_phone','mcu_packages','price_mcu',
        'notes','status',
    ];

    protected $casts = [
        'price_mcu' => 'decimal:2',
    ];

    public function medicalCheckups()
    {
        return $this->hasMany(MedicalCheckup::class);
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }
}
