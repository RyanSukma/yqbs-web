<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffMembers = [
            // Pengasuh
            [
                'name' => 'K.H. Ahmad Mahrus, Lc., M.Pd.I.',
                'position' => 'Pengasuh Pondok Pesantren',
                'group' => 'pengasuh',
                'photo_path' => null,
                'bio' => 'Alumni Universitas Al-Azhar Kairo, pemegang sanad qira\'ah Hafsh \'an \'Ashim, membimbing tahfidz santri selama lebih dari 20 tahun. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 1,
                'is_active' => true,
            ],
            // Pengurus
            [
                'name' => 'Ustadz H. Muhammad Ridwan, S.Pd.I.',
                'position' => 'Ketua Pengurus Harian Pondok',
                'group' => 'pengurus',
                'photo_path' => null,
                'bio' => 'Mengkoordinasikan manajemen harian dan operasional kepesantrenan. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Ustadz Nur Hidayat, S.E.',
                'position' => 'Bendahara & Kepala Sarpras',
                'group' => 'pengurus',
                'photo_path' => null,
                'bio' => 'Bertanggung jawab atas administrasi keuangan dan pemeliharaan sarana prasarana pondok. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 3,
                'is_active' => true,
            ],
            // Pengajar
            [
                'name' => 'Ustadz Abdullah Faqih, Al-Hafidz',
                'position' => 'Koordinator Halaqah Tahfidz',
                'group' => 'pengajar',
                'photo_path' => null,
                'bio' => 'Hafidz 30 juz mutqin, membimbing setoran sabaq dan manzil santri tingkat lanjut. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Ustadz Ahmad Zaini, S.Hum.',
                'position' => 'Guru Kitab Turats & Nahwu Shorof',
                'group' => 'pengajar',
                'photo_path' => null,
                'bio' => 'Pengampu pengajian kitab Alfiyyah Ibnu Malik dan Fathul Qorib. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Ustadzah Siti Fatimah, S.Pd., Al-Hafidzah',
                'position' => 'Pembina Tahsin & Tajwid Santri Putri',
                'group' => 'pengajar',
                'photo_path' => null,
                'bio' => 'Spesialis makharijul huruf dan tajwid jazariyyah. (Contoh data awal, perbarui via Admin)',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($staffMembers as $member) {
            Staff::updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }
    }
}
