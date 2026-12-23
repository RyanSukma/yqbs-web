<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            [
                'key' => 'school_name',
                'value' => "Yanbu'ul Quran 1 Pati",
                'group' => 'general',
            ],
            [
                'key' => 'school_tagline',
                'value' => "Mencetak Generasi Qur'ani yang Berakhlak Mulia, Cerdas, dan Mandiri",
                'group' => 'general',
            ],
            [
                'key' => 'arabic_name',
                'value' => 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١ بَاتِي',
                'group' => 'general',
            ],
            // Hero
            [
                'key' => 'hero_title',
                'value' => "Pondok Pesantren Yanbu'ul Quran 1 Pati",
                'group' => 'hero',
            ],
            [
                'key' => 'hero_subtitle',
                'value' => "Lembaga pendidikan Islam berfokus pada tahfidzul Qur'an 30 juz, penguasaan ilmu agama salaf, dan pendidikan formal berkarakter.",
                'group' => 'hero',
            ],
            [
                'key' => 'hero_cta_text',
                'value' => 'Lihat Program Unggulan',
                'group' => 'hero',
            ],
            [
                'key' => 'hero_image',
                'value' => null,
                'group' => 'hero',
            ],
            // Contact
            [
                'key' => 'address',
                'value' => 'Jl. Raya Pati - Tayu Km. 5, Tambaharjo, Kec. Pati, Kabupaten Pati, Jawa Tengah 59111',
                'group' => 'contact',
            ],
            [
                'key' => 'maps_embed_url',
                'value' => 'https://www.google.com/maps?q=Pati,+Jawa+Tengah&output=embed',
                'group' => 'contact',
            ],
            [
                'key' => 'maps_link',
                'value' => 'https://maps.google.com/?q=Pati,+Jawa+Tengah',
                'group' => 'contact',
            ],
            [
                'key' => 'whatsapp_number',
                'value' => '6281234567890',
                'group' => 'contact',
            ],
            [
                'key' => 'whatsapp_default_message',
                'value' => "Assalamu'alaikum Warahmatullahi Wabarakatuh, saya ingin berkonsultasi mengenai informasi pondok dan pendaftaran santri baru.",
                'group' => 'contact',
            ],
            [
                'key' => 'email',
                'value' => 'info@yqbs.sch.id',
                'group' => 'contact',
            ],
            // Social Media
            [
                'key' => 'instagram',
                'value' => 'https://instagram.com/yqbs_pati',
                'group' => 'social',
            ],
            [
                'key' => 'youtube',
                'value' => 'https://youtube.com/@yqbspati',
                'group' => 'social',
            ],
            [
                'key' => 'facebook',
                'value' => 'https://facebook.com/yqbspati',
                'group' => 'social',
            ],
            // Placeholder statistik sampai data resmi diisi melalui Admin
            [
                'key' => 'stat_students',
                'value' => '[REAL DATA]',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_teachers',
                'value' => '[REAL DATA]',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_programs',
                'value' => '[REAL DATA]',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_alumni',
                'value' => '[REAL DATA]',
                'group' => 'stats',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
