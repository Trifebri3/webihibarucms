<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSetting extends Model
{
    protected $table = 'ai_settings';

    protected $fillable = [
        'active_provider',
        'gemini_api_key',
        'gemini_model',
        'openrouter_api_key',
        'openrouter_model',
    ];

    /**
     * Get or create the singleton setting record.
     */
    public static function getSettings(): self
    {
        $setting = self::first();
        if (!$setting) {
            $setting = self::create([
                'active_provider' => env('AI_PROVIDER', 'gemini'),
                'gemini_api_key' => env('GEMINI_API_KEY', ''),
                'gemini_model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),
                'openrouter_api_key' => env('OPENROUTER_API_KEY', ''),
                'openrouter_model' => env('OPENROUTER_MODEL', 'google/gemini-2.0-flash-001'),
            ]);
        }
        return $setting;
    }
}
