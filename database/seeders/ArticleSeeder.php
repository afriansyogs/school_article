<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use GuzzleHttp\Promise\Create;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articleSeed = [
            [
                'category_id' => 1,
                'title' => 'Tim Rajawali Juara 1 lomba Karya Tulus Ilmiah Nasional',
                'article_img' => '',
                'description' => 'Tim Rajawali dari SMA Negeri 1 Semarang berhasil meraih Juara 1 dalam ajang Lomba Karya Tulis Ilmiah Nasional 2025 yang diselenggarakan oleh Kementerian Pendidikan dan Kebudayaan.Dengan mengangkat tema “Inovasi Energi Terbarukan Berbasis Limbah Organik”, tim ini memukau dewan juri lewat pendekatan ilmiah yang kuat, data lapangan yang akurat, dan solusi aplikatif yang relevan dengan isu lingkungan saat ini.Prestasi ini tidak hanya membanggakan sekolah, tetapi juga menjadi inspirasi bagi pelajar Indonesia untuk terus berkarya dan berpikir kritis demi masa depan yang lebih berkelanjutan.',
            ],
            [
                'category_id' => 1,
                'title' => 'EngClub berhasil Juara 1 Lomba Debat Bahasa Inggris',
                'article_img' => '',
                'description' => 'Tim English Club SMAN 4 Semarang meraih Juara 1 dalam Lomba Debat Bahasa Inggris tingkat nasional berkat argumentasi tajam dan kerja tim yang solid.',
            ],
            [
                'category_id' => 1,
                'title' => 'Pembukaan Lapangan Baru SMAN 4 SEMARANG',
                'article_img' => '',
                'description' => 'SMAN 4 Semarang resmi membuka lapangan olahraga baru sebagai fasilitas penunjang kegiatan fisik dan ekstrakurikuler siswa.',
            ],
            [
                'category_id' => 1,
                'title' => 'Tim Badminton Berhasil Menang Juara 1 Tingkat Provinsi',
                'article_img' => '',
                'description' => 'Tim bulu tangkis SMAN 4 Semarang sukses meraih Juara 1 di Kejuaraan Provinsi Jawa Tengah setelah menaklukkan lawan tangguh di babak final.',
            ],
            [
                'category_id' => 1,
                'title' => 'Tim TarTrad Mengikuti Tari Tradisional Se-Indonesia',
                'article_img' => '',
                'description' => 'Tim bulu tangkis SMAN 4 Semarang sukses meraih Juara 1 di Kejuaraan Provinsi Jawa Tengah setelah menaklukkan lawan tangguh di babak final.',
            ]
        ];

        foreach ($articleSeed as $articleData) {
            Article::create($articleData);
        }
    }
}
