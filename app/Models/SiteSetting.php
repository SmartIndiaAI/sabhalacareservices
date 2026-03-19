<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key with caching.
     */
    public static function get(string $key, $default = null)
    {
        return \Illuminate\Support\Facades\Cache::remember("site_setting_{$key}", 86400, function () use ($key, $default) {
            return static::where('key', $key)->first()?->value ?? $default;
        });
    }

    /**
     * Clear cache for a specific key.
     */
    public static function clearCache(string $key)
    {
        \Illuminate\Support\Facades\Cache::forget("site_setting_{$key}");
    }
}
