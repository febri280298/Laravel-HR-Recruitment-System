<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PsikotestPackage extends Model {
    protected $fillable = ['title','description','category','position_type','duration_minutes','passing_score','randomize_questions','is_active'];
    protected $casts = ['randomize_questions'=>'boolean','is_active'=>'boolean'];

    public function questions() { return $this->hasMany(PsikotestQuestion::class,'package_id'); }
    public function sessions()  { return $this->hasMany(PsikotestSession::class,'package_id'); }

    public function getCategoryLabelAttribute() {
        return ['intelligence'=>'Inteligensi','personality'=>'Kepribadian','logic'=>'Logika',
                'verbal'=>'Verbal','numerical'=>'Numerik','spatial'=>'Spasial'][$this->category] ?? $this->category;
    }

    public function getPositionTypeLabelAttribute() {
        return ['staff'=>'Staff','non_staff'=>'Non-Staff','both'=>'Semua'][$this->position_type] ?? $this->position_type;
    }

    /** Scope: paket yang relevant utk position type tertentu (selalu include 'both') */
    public function scopeForPosition($q, string $type) {
        return $q->whereIn('position_type', [$type, 'both']);
    }
}
