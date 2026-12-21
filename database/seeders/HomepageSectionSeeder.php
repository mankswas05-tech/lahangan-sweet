<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_key' => 'hero', 'label' => 'Hero / Banner Utama', 'sort_order' => 1,
                'eyebrow' => 'Karangasem · Bali, Indonesia',
                'title' => 'Find your peace above the clouds.',
                'subtitle' => 'Nikmati keindahan alam Lahangan Sweet.',
                'body' => 'Bangun pagi dengan panorama Gunung Agung, hirup udara pegunungan, dan ciptakan cerita berkesan di alam Lahangan Sweet.',
                'button_label' => 'Rencanakan Camping', 'button_url' => '#reservasi',
            ],
            [
                'section_key' => 'about', 'label' => 'Tentang Lahangan Sweet', 'sort_order' => 2,
                'eyebrow' => 'The beauty of Lahangan Sweet',
                'title' => 'Lebih dari sekadar tempat untuk singgah.',
                'body' => 'Terletak di Desa Bunutan, Kecamatan Abang, Kabupaten Karangasem, Lahangan Sweet menawarkan pengalaman menikmati alam dengan panorama Gunung Agung yang memukau.',
            ],
            [
                'section_key' => 'experiences', 'label' => 'Pengalaman Wisata', 'sort_order' => 3,
                'eyebrow' => 'Make it memorable',
                'title' => 'Temukan momen favoritmu',
                'body' => 'Rasakan suasana alam terbuka dan nikmati pengalaman sederhana yang akan selalu dikenang.',
                'extra' => [
                    'cards' => [
                        ['title' => 'Camping under the stars', 'body' => 'Nikmati malam di alam terbuka dan rasakan suasana berkemah bersama orang terdekat.'],
                        ['title' => 'Sunrise & sunset', 'body' => 'Sambut pergantian cahaya langit dengan panorama alam yang menenangkan.'],
                        ['title' => 'Capture the moment', 'body' => 'Abadikan perjalanan dan momen istimewa dengan latar keindahan alam Bali.'],
                    ],
                ],
            ],
            [
                'section_key' => 'quote', 'label' => 'Kutipan / Pesan', 'sort_order' => 4,
                'title' => 'Sometimes, all you need is a little time away to find your way back to what matters.',
                'subtitle' => 'Take a breath · Feel the nature',
            ],
            [
                'section_key' => 'booking', 'label' => 'Ajakan Reservasi', 'sort_order' => 5,
                'eyebrow' => 'Your next escape starts here',
                'title' => 'Siap menciptakan cerita di Lahangan Sweet?',
                'body' => 'Pilih tanggal camping dan rencanakan kunjunganmu. Nikmati kemudahan reservasi camping langsung melalui website.',
                'button_label' => 'Mulai Reservasi', 'button_url' => '/reservasi',
            ],
            [
                'section_key' => 'footer', 'label' => 'Footer', 'sort_order' => 6,
                'title' => 'Lahangan Sweet.',
                'body' => 'Banjar Dinas Gulinten, Desa Bunutan, Kecamatan Abang, Karangasem, Bali.',
                'subtitle' => '© 2026 Lahangan Sweet. All Rights Reserved.',
            ],
        ];

        foreach ($sections as $section) {
            HomepageSection::updateOrCreate(
                ['section_key' => $section['section_key']],
                $section
            );
        }
    }
}
