<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public const CACHE_KEY = 'site_setting';

    /**
     * The single site-wide settings row, cached to avoid a query per component.
     */
    public static function current(): ?self
    {
        return Cache::rememberForever(self::CACHE_KEY, fn() => static::where('id', 1)->first());
    }

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget(self::CACHE_KEY));
        static::deleted(fn() => Cache::forget(self::CACHE_KEY));
    }

    protected $casts = ['show_quote_modal' => 'boolean'];

    protected $fillable = [
        'site_title',
        'tagline',
        'logo',
        'white_logo',
        'favicon',
        'address',
        'map_embed',
        'show_quote_modal',
        'bkash_number',
        'email',
        'phone',
        'opening_time',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
    ];
}
