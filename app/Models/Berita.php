<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'judul',
        'judul_en',
        'penulis',
        'tanggal_rilis',
        'isi_berita',
        'isi_berita_en',
        'ringkasan_berita',
        'ringkasan_berita_en',
        'slug',
        'gambar_berita',
        'status',
        'kategori',
        'views',
    ];

    public function getLocalizedJudulAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->judul_en)) {
            return $this->judul_en;
        }
        return $this->judul;
    }

    public function getLocalizedIsiAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->isi_berita_en)) {
            return $this->isi_berita_en;
        }
        return $this->isi_berita;
    }

    public function getLocalizedRingkasanAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->ringkasan_berita_en)) {
            return $this->ringkasan_berita_en;
        }
        return $this->ringkasan_berita;
    }
}
