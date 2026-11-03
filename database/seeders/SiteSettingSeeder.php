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
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.1118671754817!2d111.0505183!3d-6.7562817!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70d2f099999999%3A0x1234567890abcdef!2sPati%2C%20Central%20Java!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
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
            // Stats (untuk counter section sesuai referensi Eduker)
            [
                'key' => 'stat_students',
                'value' => '350+',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_teachers',
                'value' => '45+',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_programs',
                'value' => '12',
                'group' => 'stats',
            ],
            [
                'key' => 'stat_alumni',
                'value' => '1.200+',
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
