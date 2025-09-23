<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gallerySeed = [
            [
                'title' => 'Ngaji Bersama',
                'link' => '',
                'gallery_img' => '',
                'gallery_category' => 'Foto',
            ],
            [
                'title' => 'Bagi Takjil',
                'link' => '',
                'gallery_img' => '',
                'gallery_category' => 'Foto',
            ],
            [
                'title' => 'Rebana',
                'link' => '',
                'gallery_img' => '',
                'gallery_category' => 'Foto',
            ],
            [
                'title' => 'Maulid Nabi',
                'link' => '',
                'gallery_img' => '',
                'gallery_category' => 'Foto',
            ],
            [
                'title' => 'Lomba Sekolah Sehat',
                'link' => 'https://youtu.be/MltFVBSqjHk?si=Uz3YQ6_sHsxerDWS',
                'gallery_img' => '',
                'gallery_category' => 'Vidio',
            ],
            [
                'title' => 'Profil SMAN 4 SEMARANG',
                'link' => 'https://youtu.be/qNgQUFqV3pI?si=dWoQ1fzT4YueC_H9',
                'gallery_img' => '',
                'gallery_category' => 'Vidio',
            ],
            [
                'title' => 'Demo Eskul',
                'link' => 'https://youtu.be/SylK4aFSZR4?si=1-cXOpCGT8hjF316',
                'gallery_img' => '',
                'gallery_category' => 'Vidio',
            ],
            [
                'title' => 'Baca Puisi',
                'link' => 'https://youtu.be/ZssbVBgX7dk?si=76y1zfPuNAepk2S2',
                'gallery_img' => '',
                'gallery_category' => 'Vidio',
            ]
        ];

        foreach($gallerySeed as $galleryData) {
            Gallery::create($galleryData);
        }
    }
}
