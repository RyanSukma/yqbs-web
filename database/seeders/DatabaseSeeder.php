<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SiteSettingSeeder::class,
            PageSeeder::class,
            ProgramSeeder::class,
            GalleryCategorySeeder::class,
            StaffSeeder::class,
            PostSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
