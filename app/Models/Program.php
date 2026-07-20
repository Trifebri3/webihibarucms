<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $table = 'programs';

    protected $fillable = [
        'nama',
        'nama_en',
        'deskripsi',
        'deskripsi_en',
        'logo',
        'gambar',
        'link'
    ];

    public function getLocalizedNamaAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->nama_en)) {
            return $this->nama_en;
        }
        return $this->nama;
    }

    public function getLocalizedDeskripsiAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->deskripsi_en)) {
            return $this->deskripsi_en;
        }
        return $this->deskripsi;
    }
}
