<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getProfitPercentage(): float
    {
        $setting = self::where('key', 'profit_percentage')->first();
        return $setting ? (float) $setting->value : 5.0;
    }

    public static function setProfitPercentage(float $percentage): void
    {
        self::updateOrCreate(
            ['key' => 'profit_percentage'],
            ['value' => $percentage]
        );
    }
}

