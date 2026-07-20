<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengurus;
use Illuminate\Http\Request;

class CivicController extends Controller
{
    public function viewCivic()
    {
        return view('program-kami.civic-edu.index');
    }

    public function viewAllBeritaCivic()
    {
        $berita = Berita::select('*')
            ->where('kategori', 'CIVIC')
            ->orderBy('tanggal_rilis', 'desc')
            ->get();
        return view('program-kami.civic-edu.berita_civic', ['berita' => $berita]);
    }

    public function viewDetailBeritaCivic($slug)
    {
        $berita = Berita::select('*')
            ->where('slug', $slug)
            ->get();

        if ($berita->isEmpty()) {
            abort(404);
        }

        $beritaItem = $berita->first();
        $beritaItem->increment('views');

        $dataBerita = Berita::select('*')
            ->where('kategori', 'CIVIC')
            ->orderBy('tanggal_rilis', 'desc')
            ->limit(10)
            ->get();

        $seo_title = $beritaItem->localized_judul . ' | Civic Education';
        $seo_desc = \Illuminate\Support\Str::limit(strip_tags($beritaItem->localized_isi), 160);
        $seo_image = $beritaItem->gambar_berita ? asset('storage/' . $beritaItem->gambar_berita) : asset('img/logo-program/logo-civic-white.png');

        return view('program-kami.civic-edu.detailBeritaCivic', [
            'berita' => $berita,
            'dataBerita' => $dataBerita,
            'seo_title' => $seo_title,
            'seo_desc' => $seo_desc,
            'seo_image' => $seo_image
        ]);
    }

    public function viewTimCivic()
    {
        $fasil = Pengurus::where('kode', 'fasil-civic')->get();
        return view('program-kami.civic-edu.tim_civic', ['fasil' => $fasil]);
    }
}
