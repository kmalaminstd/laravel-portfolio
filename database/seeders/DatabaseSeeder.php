<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            ExperienceSeeder::class,
            EducationSeeder::class,
            CertificationSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            SocialLinkSeeder::class,
            ArticleSeeder::class,
            SeoSettingsSeeder::class,
        ]);
    }
}
