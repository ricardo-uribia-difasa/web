<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BarbershopSetting extends Model
{
    protected $fillable = [
        'shop_name',
        'logo_path',
        'font_family',
        'theme',
        'primary_color',
    ];

    public static function current(): self
    {
        return Cache::remember('barbershop_settings', 60, function () {
            return self::first() ?? new self([
                'shop_name' => 'Barbería',
                'font_family' => 'Inter',
                'theme' => 'dark',
                'primary_color' => '#f59e0b',
            ]);
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('barbershop_settings');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }
}
