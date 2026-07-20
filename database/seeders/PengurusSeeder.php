<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengurus;

class PengurusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate to avoid double seeding
        Pengurus::truncate();

        // 1. Pimpinan / Board members
        $pimpinan = [
            [
                'nama' => 'Chalid Muhammad',
                'jabatan' => 'Ketua Institut Hijau Indonesia',
                'kode' => 'pimpinan',
                'foto' => 'img/tim-ihi/chalid.jpg',
                'sosmed' => [
                    'twitter' => 'https://twitter.com/chalid',
                    'facebook' => 'https://facebook.com/chalid',
                    'linkedin' => 'https://linkedin.com/in/chalid'
                ]
            ],
            [
                'nama' => 'Selamet Daroyni',
                'jabatan' => 'Direktur Eksekutif',
                'kode' => 'pimpinan',
                'foto' => 'img/tim-ihi/selamet.jpg',
                'sosmed' => [
                    'twitter' => 'https://twitter.com/selamet',
                    'facebook' => 'https://facebook.com/selamet',
                    'instagram' => 'https://instagram.com/selamet'
                ]
            ],
            [
                'nama' => 'Akhmad Supiani',
                'jabatan' => 'Manager Finance',
                'kode' => 'pimpinan',
                'foto' => 'img/tim-ihi/akhmad.jpg',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/akhmad'
                ]
            ],
            [
                'nama' => 'Zen Smith',
                'jabatan' => 'Safe Guard',
                'kode' => 'pimpinan',
                'foto' => 'img/tim-ihi/zen.jpg',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/zen'
                ]
            ],
        ];

        foreach ($pimpinan as $p) {
            Pengurus::create($p);
        }

        // 2. Tim Penggerak / Operational Team & Alumni
        $penggerak = [
            [
                'nama' => 'Muhammad Ichlassul Amal',
                'jabatan' => 'Alumni GLI Batch 1 & Project Officer Civic Education',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/2.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/amal',
                    'linkedin' => 'https://linkedin.com/in/amal'
                ]
            ],
            [
                'nama' => 'Irva Wike Aprisa',
                'jabatan' => 'Alumni GLI Batch 1 & OC Green Youth Movement',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/3.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/irva'
                ]
            ],
            [
                'nama' => 'Romadhini Putri Wulandari',
                'jabatan' => 'Alumni GLI Batch 1 & Project Officer Media Outreach',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/4.png',
                'sosmed' => [
                    'twitter' => 'https://twitter.com/romadhini',
                    'instagram' => 'https://instagram.com/romadhini'
                ]
            ],
            [
                'nama' => 'Azi Gunawan A. Putra',
                'jabatan' => 'Alumni GLI Batch 1 & OC Lab Keadilan Sosial Ekologis',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/5.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/azi'
                ]
            ],
            [
                'nama' => 'Dr. Qurnia Indah Permata Sari',
                'jabatan' => 'Alumni GLI Batch 1 & Editor in Chief Jurnal Peradaban Hijau',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/6.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/qurnia'
                ]
            ],
            [
                'nama' => 'Dr. Musthafa Haidar Shahab',
                'jabatan' => 'Alumni GLI Batch 1 & Editor In Board Jurnal Peradaban Hijau',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/7.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/musthafa'
                ]
            ],
            [
                'nama' => 'Muhammad Ghazali Rizky P.',
                'jabatan' => 'Alumni GLI Batch 1 & OC Green Public Interest Lawyer',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/8.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/ghazali'
                ]
            ],
            [
                'nama' => 'Fathul Bari, M.Pd',
                'jabatan' => 'Alumni GLI Batch 2 & Selection Editor Jurnal Peradaban Hijau',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/9.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/fathul'
                ]
            ],
            [
                'nama' => 'Tiara Dwici Pusponingrum',
                'jabatan' => 'Alumni GLI Batch 3 & Office Administrator',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/10.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/tiara'
                ]
            ],
            [
                'nama' => 'Syekhoh Sultonah',
                'jabatan' => 'Alumni GLI Batch 3 & PO Green Youth Movement Angkatan 2',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/11.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/syekhoh'
                ]
            ],
            [
                'nama' => 'Muhammad Ridho Fauzan',
                'jabatan' => 'Alumni GLI Batch 3 & Project Staff Media Outreach',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/12.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/ridho'
                ]
            ],
            [
                'nama' => 'Jauharotul Maftuchah',
                'jabatan' => 'Alumni GLI Batch 3 & Project Officer You-Ring',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/13.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/jauharotul'
                ]
            ],
            [
                'nama' => 'Muhammad Akmal Ramadhan',
                'jabatan' => 'Alumni GLI Batch 3 & PO Lab Keadilan Sosial Ekologis',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/14.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/akmal'
                ]
            ],
            [
                'nama' => 'Faza Fatiyurrobbany',
                'jabatan' => 'Alumni GLI Batch 3 & OC Civic Education',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/15.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/faza'
                ]
            ],
            [
                'nama' => 'M. Alif Akbar',
                'jabatan' => 'Alumni GLI Batch 3 & OC Civic Education',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/16.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/alif'
                ]
            ],
            [
                'nama' => 'Alya Nabila',
                'jabatan' => 'Alumni GLI Batch 4 & OC Lab Keadilan Sosial Ekologis',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/17.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/alya'
                ]
            ],
            [
                'nama' => 'Fachruddin Dokumalamo',
                'jabatan' => 'Alumni GLI Batch 4 & PO Green Leadership Indonesia Angkatan 5',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/18.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/fachruddin'
                ]
            ],
            [
                'nama' => 'Ulfatur Roziana A.H',
                'jabatan' => 'Alumni GLI Batch 4 & Weavers OC GLI Angkatan 5',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/19.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/ulfatur'
                ]
            ],
            [
                'nama' => 'Zepanya Sihombing',
                'jabatan' => 'Alumni GLI Batch 4 & OC You-Ring & GLI Angkatan 5',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/20.png',
                'sosmed' => [
                    'linkedin' => 'https://linkedin.com/in/zepanya'
                ]
            ],
            [
                'nama' => 'Nabila Utbah .M',
                'jabatan' => 'Alumni GLI Batch 5 & Staff Finance',
                'kode' => 'penggerak',
                'foto' => 'img/penggerak/21.png',
                'sosmed' => [
                    'instagram' => 'https://instagram.com/nabila'
                ]
            ],
        ];

        foreach ($penggerak as $p) {
            Pengurus::create($p);
        }
    }
}
