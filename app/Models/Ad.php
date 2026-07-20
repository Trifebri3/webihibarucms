<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'text',
        'banner',
        'link',
        'is_active',
        'views',
        'clicks'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views' => 'integer',
        'clicks' => 'integer'
    ];
}
