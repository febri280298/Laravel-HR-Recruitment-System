<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name','short_name','code','logo',
        'address','city','phone','email','website','npwp','about','is_active',
        'hrd_name','hrd_title','hrd_signature','surat_prefix',
        'mcu_clinic_name','mcu_clinic_address','mcu_clinic_phone'
    ];

    public function jobPositions() { return $this->hasMany(JobPosition::class); }

    // Helper: ambil data company dari job lewat application
    public static function fromApplication(Application $app): ?self
    {
        return $app->job?->company ?? null;
    }

    // Array untuk kop surat
    public function forLetter(): array
    {
        return [
            'name'              => $this->name,
            'short_name'        => $this->short_name ?? $this->name,
            'address'           => $this->address ?? '-',
            'city'              => $this->city ?? '',
            'phone'             => $this->phone ?? '-',
            'email'             => $this->email ?? '-',
            'website'           => $this->website ?? '',
            'logo'              => $this->logo,
            'code'              => $this->code,
            'hrd_name'          => $this->hrd_name ?? 'HRD',
            'hrd_title'         => $this->hrd_title ?? 'Human Resources Development',
            'hrd_signature'     => $this->hrd_signature,
            'surat_prefix'      => $this->surat_prefix ?? $this->code,
            'mcu_clinic_name'   => $this->mcu_clinic_name,
            'mcu_clinic_address'=> $this->mcu_clinic_address,
            'mcu_clinic_phone'  => $this->mcu_clinic_phone,
        ];
    }

}
