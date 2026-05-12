<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WaSetting extends Model
{
    protected $fillable = ['key', 'value', 'label', 'group', 'type'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("wa_setting_{$key}", 300, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("wa_setting_{$key}");
    }

    public static function isEnabled(): bool
    {
        return static::get('wa_enabled', '0') === '1';
    }

    public static function eventEnabled(string $event): bool
    {
        return static::get("event_{$event}", '1') === '1';
    }
}