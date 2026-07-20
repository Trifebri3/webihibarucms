<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicationDownload extends Model
{
    use HasFactory;

    protected $table = 'publication_downloads';

    protected $fillable = [
        'publication_id',
        'name',
        'email',
        'institution',
        'purpose'
    ];

    public function publication()
    {
        return $this->belongsTo(OtherPublication::class, 'publication_id');
    }
}
