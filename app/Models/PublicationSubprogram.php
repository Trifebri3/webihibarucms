<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicationSubprogram extends Model
{
    use HasFactory;

    protected $table = 'publication_subprograms';

    protected $fillable = [
        'program_id',
        'name',
        'slug'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function publications()
    {
        return $this->hasMany(OtherPublication::class, 'subprogram_id');
    }
}
