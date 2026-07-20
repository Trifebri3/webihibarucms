<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Program;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gli = Program::where('nama', 'like', '%Green Leadership%')->first();
        $gym = Program::where('nama', 'like', '%Youth Movement%')->first();
        $civic = Program::where('nama', 'like', '%Civic%')->first();
        $lab = Program::where('nama', 'like', '%Laboratorium%')->first();
        $jurnal = Program::where('nama', 'like', '%Jurnal%')->first();

        Gallery::create([
            'title' => 'Wisuda & Puncak YCF Fest',
            'gambar' => 'img/portfolio/gli1.JPG',
            'program_id' => $gli ? $gli->id : null,
        ]);

        Gallery::create([
            'title' => 'Pelatihan Kader Muda Keberlanjutan',
            'gambar' => 'img/portfolio/ihi1.JPG',
            'program_id' => $civic ? $civic->id : null,
        ]);

        Gallery::create([
            'title' => 'Diskusi Publik & Bedah Film Keadilan Ekologis',
            'gambar' => 'img/portfolio/ihi2.JPG',
            'program_id' => $jurnal ? $jurnal->id : null,
        ]);

        Gallery::create([
            'title' => 'Pemetaan Partisipatif Wilayah Adat',
            'gambar' => 'img/portfolio/ihi3.JPG',
            'program_id' => $lab ? $lab->id : null,
        ]);
    }
}
