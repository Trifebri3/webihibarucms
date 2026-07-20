<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicationType extends Model
{
    use HasFactory;

    protected $table = 'publication_types';

    protected $fillable = [
        'name',
        'slug'
    ];

    public function publications()
    {
        return $this->hasMany(OtherPublication::class, 'type_id');
    }
}
