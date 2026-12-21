<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\KontenBeranda;
use Illuminate\Database\Seeder;
use RuntimeException;

class KontenBerandaSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Admin::query()->value('id_admin');

        if (! $adminId) {
            throw new RuntimeException('Buat akun admin terlebih dahulu sebelum mengisi konten beranda awal.');
        }

        $contents = [
            'hero' => [
                'judul' => 'Keindahan di Atas Awan',
                'isi_konten' => 'Nikmati keindahan alam Lahangan Sweet.',
            ],
            'about' => [
                'judul' => 'Lebih dari sekadar tempat untuk singgah.',
                'isi_konten' => 'Terletak di Desa Bunutan, Kecamatan Abang, Kabupaten Karangasem, Lahangan Sweet menawarkan pengalaman menikmati alam dengan panorama Gunung Agung yang memukau.',
            ],
            'experience.heading' => [
                'judul' => 'Nikmati pengalaman alam yang tidak terlupakan.',
                'isi_konten' => 'INFORMASI TERKAIT MOMENTUM',
            ],
            'experience.card.1' => [
                'judul' => 'Pengalaman di alam terbuka',
                'isi_konten' => 'Nikmati suasana alam Lahangan Sweet bersama keluarga dan orang terdekat.',
            ],
            'experience.card.2' => [
                'judul' => 'Momen yang berkesan',
                'isi_konten' => 'Ciptakan kenangan indah dengan panorama alam Bali yang menakjubkan.',
            ],
            'gallery.heading' => [
                'judul' => 'Moments of Beauty',
                'isi_konten' => 'Momen indah dari Lahangan Sweet.',
            ],
            'gallery.photo.1' => ['judul' => 'Foto 1', 'isi_konten' => ''],
            'gallery.photo.2' => ['judul' => 'Foto 2', 'isi_konten' => ''],
            'gallery.photo.3' => ['judul' => 'Foto 3', 'isi_konten' => ''],
            'gallery.photo.4' => ['judul' => 'Foto 4', 'isi_konten' => ''],
            'location' => [
                'judul' => 'Visit Lahangan Sweet',
                'isi_konten' => 'Kunjungi Lahangan Sweet di Desa Bunutan, Kecamatan Abang, Kabupaten Karangasem, Bali.',
            ],
            'footer' => [
                'judul' => 'Lahangan Sweet',
                'isi_konten' => 'Desa Bunutan, Kecamatan Abang, Kabupaten Karangasem, Bali.',
            ],
        ];

        foreach ($contents as $sectionKey => $content) {
            KontenBeranda::firstOrCreate(
                ['section_key' => $sectionKey],
                [
                    'id_admin' => $adminId,
                    'judul' => $content['judul'],
                    'isi_konten' => $content['isi_konten'],
                    'gambar' => '',
                    'status_tampil' => 'Tampil',
                ]
            );
        }
    }
}
