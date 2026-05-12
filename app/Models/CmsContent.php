<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CmsContent extends Model {
    protected $fillable = ['key','section','type','label','value','order'];

    public static function get(string $key, string $default = ''): string {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function section(string $section): \Illuminate\Support\Collection {
        return static::where('section', $section)->orderBy('order')->get()->keyBy('key');
    }
}
