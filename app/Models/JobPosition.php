<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosition extends Model
{
    use SoftDeletes;
    protected $fillable = ['title','position_type','code','company_id','department_id','category_id','description','employment_type','work_type','location','salary_min','salary_max','quota','open_date','close_date','status','created_by'];
    protected $casts = ['open_date'=>'date','close_date'=>'date','salary_min'=>'decimal:2','salary_max'=>'decimal:2'];

    public function department() { return $this->belongsTo(Department::class); }
    public function company()    { return $this->belongsTo(Company::class); }
    public function category() { return $this->belongsTo(JobCategory::class); }
    public function requirements() { return $this->hasMany(JobRequirement::class); }
    public function skills() { return $this->hasMany(JobSkill::class); }
    public function applications() { return $this->hasMany(Application::class); }
    public function createdBy() { return $this->belongsTo(User::class,'created_by'); }

    public function scopeActive($q) { return $q->where('status','active')->where('close_date','>=',now()); }
    public function getIsActiveAttribute(): bool { return $this->status === 'active'; }
    public function getApplicationsCountAttribute(): int {
        // Saat controller pakai ->withCount('applications'), Eloquent set
        // 'applications_count' ke attributes array. Pakai itu (no query).
        // Fallback ke query hanya kalau caller tidak pakai withCount.
        if (array_key_exists('applications_count', $this->attributes)) {
            return (int) $this->attributes['applications_count'];
        }
        return $this->applications()->count();
    }
}
