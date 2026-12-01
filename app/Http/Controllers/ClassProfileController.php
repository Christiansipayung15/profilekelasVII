<?php

namespace App\Http\Controllers;

class ClassProfileController extends Controller
{
    public function index()
    {
        $profile = [
            'brand_short' => 'VII',
            'class_name' => 'Kelas VII',
            'badge_label' => 'KELAS TERBAIK ANGKATAN VII',
            'welcome_prefix' => 'Welcome to',
            'tagline' => '“Jadikan setiap hari sebuah petualangan. Raih impian, ukir prestasi!”',
            // Ganti dengan URL gambar pilihan Anda untuk bagian Home
            'home_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgIKzKrNsHu_68XvflHTFXVhHsMWJWpcfIUTU1b7NF_A&s=10',
            'home_image_alt' => 'Gambar latar belakang Kelas TI',
            'about_title' => 'Tentang Kelas VII',
            'about_subtitle' => 'Tempat cerita dimulai, persahabatan tumbuh, dan kenangan tercipta',
            // Ganti dengan URL gambar untuk bagian Tentang Kelas TI
            'about_image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQCOYCgY0EenfaGQ5KSFmVT0iY25H3RVqeKABp5jVZJpw&s=10',
            'about_image_alt' => 'Foto bersama Kelas TI',
            'about_p1' => 'Kelas VII adalah tempat kami berkumpul, belajar, dan tumbuh bersama. Setiap hari menghadirkan cerita baru, mulai dari canda tawa di kelas, perjuangan mengerjakan tugas, hingga pengalaman berharga yang tidak akan terlupakan.',
            'about_p2' => 'Bagi kami, kelas bukan hanya tempat untuk menuntut ilmu, tetapi juga tempat membangun persahabatan, saling mendukung, dan menciptakan kenangan indah selama masa SMA',
            'students_count' => 24,
            'boys_count' => 14,
            'girls_count' => 10,
            'media_subtitle' => 'Cerita kami mengalir di Instagram, video kami di TikTok, dan playlist kelas di Spotify.',
            'social_cards' => [
                [
                    'class' => 'mc ig',
                    'title' => 'Instagram',
                    'subtitle' => '@kelas.ti · ganti dengan akun kelas',
                    'url' => '#',
                ],
                [
                    'class' => 'mc sp',
                    'title' => 'Spotify',
                    'subtitle' => 'Playlist kelas · lagu favorit bersama',
                    'url' => '#',
                ],
                [
                    'class' => 'mc tt',
                    'title' => 'TikTok',
                    'subtitle' => 'Konten singkat dan kenangan',
                    'url' => '#',
                ],
            ],
            'instagram_url' => '#',
            'tiktok_url' => '#',
            'youtube_url' => '#',
            'copyright_quote' => '“Kita belajar lebih dari kata-kata, kita tumbuh bersama.”',
            'creator_name' => 'Lambok Christian Sipayung',
        ];

        $structure = [
            'wali' => ['role' => 'Wali kelas', 'name' => 'Sartika Cantika S.Pd', 'class' => 'n w'],
            'ketua' => ['role' => 'Ketua kelas', 'name' => 'Agustina Erika', 'class' => 'n b'],
            'wakil' => ['role' => 'Wakil ketua', 'name' => 'Febryagustina', 'class' => 'n b'],
            'bendahara_1' => ['role' => 'Bendahara 1', 'name' => 'Putri Lestary', 'class' => 'n g'],
            'bendahara_2' => ['role' => 'Bendahara 2', 'name' => 'Edo', 'class' => 'n g'],
            'sekretaris' => ['role' => 'Sekretaris', 'name' => 'Ayu Putri', 'class' => 'n p'],
        ];

        $fotoAnggota = [
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=400&q=80',
        ];

        $anggota = [];
        for ($i = 1; $i <= 24; $i++) {
            $anggota[] = [
                'name' => $i === 1 ? 'Budy' : 'Nama Anggota ' . $i,
                'role' => 'Anggota',
                'photo' => $fotoAnggota[($i - 1) % count($fotoAnggota)],
            ];
        }

        $gal = [
            ['title' => 'Kegiatan Belajar Mengajar', 'height' => 200, 'image' => 'https://sman2tangsel.sch.id/web/images/fasilitas/fasilitas-ruang-kelas.jpg'],
            ['title' => 'Diskusi dan Presentasi Kelompok', 'height' => 150, 'image' => 'https://sulteng.kemenag.go.id/storage/files/foto_berita_2023/_show/WhatsApp%20Image%202023-01-24%20at%2016.45.17_11zon.jpg'],
            ['title' => 'KePraktikum di Laboratorium', 'height' => 240, 'image' => 'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcT20sm7B-FTYSlXlOct6joS7j7R9NUaHSeDzc2FUTgGbrOvWBMy'],
            ['title' => 'Piket Kelas dan Gotong Royong', 'height' => 170, 'image' => 'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR3GHPj4ZPs5U-MrVFDyJc11_YEcdRDqR-RC_1Rmbr_ZHETByvRg-Ki9c5Axgc'],
            ['title' => 'Ujian dan Evaluasi Akademik', 'height' => 220, 'image' => 'https://labschoolcibubur.sch.id/wp-content/uploads/2026/04/image-32.jpeg'],
            ['title' => 'Upacara Bendera', 'height' => 160, 'image' => 'https://sman1jember.sch.id/asset/foto_berita/IMG_20250728_071504.jpg'],
            ['title' => 'Class Meeting', 'height' => 190, 'image' => 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcQ7zmMovjTgCrjFXpIcp4EQ_HYCIXmzEElYyVzA2AGSuiKZHSa4'],
            ['title' => 'Kegiatan Kepramukaan dan Ekstrakurikuler', 'height' => 230, 'image' => 'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcSqyXrO6qr_SulJUCD8-1k5BV4SUw1W1LrJ1-EPCVQPw0JYs9xl'],
        ];

        $pres = [
            [
                'year' => '2025',
                'title' => 'Juara 2 Juara Lomba Cerdas Cermat (LCC) Antar Kelas',
                'description' => 'Prestasi akademik yang diraih tim perwakilan kelas dalam ajang adu cepat tepat menjawab soal pengetahuan umum, mata pelajaran sekolah, atau wawasan.',
                'image' => 'https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcQwaKOlGPYhejPWBhwIGen5hya_KQnd3OFOwTnn1el4Gd7qu7NXNGVadqX2cyQ',
            ],
            [
                'year' => '2025',
                'title' => ' Juara Lomba Kebersihan dan Kerapian Kelas',
                'description' => 'Kelas dengan rata-rata terbaik di angkatan pada ujian tengah semester.',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJJXZ3xKHCwYp1kmJVRFtyVbXIhEHdzZ7QxBTisu-OwrUcfinDVMakcpmh-H8',
            ],
            [
                'year' => '2025',
                'title' => 'Juara Turnamen Olahraga (Class Meeting)',
                'description' => 'Pencapaian tim kelas dalam cabang olahraga beregu seperti futsal, basket, atau bola voli yang biasanya digelar setelah ujian akhir semester selesai.',
                'image' => 'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR_M8hbk4ydKFMWNHj2Jw00l9fWNLVpjnwlVqzF6E4Ml8H-n2F_',
            ],
        ];

        return view('profile-kelas', compact(
            'profile',
            'structure',
            'anggota',
            'gal',
            'pres'
        ));
    }
}