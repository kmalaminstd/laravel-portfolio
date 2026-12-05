<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\SeoSettings;
use Illuminate\Database\Seeder;

class SeoSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $media = Media::firstOrCreate(['src' => 'placeholder.jpg'], ['featured' => false]);

        SeoSettings::updateOrCreate(
            ['meta_title' => 'K.M. AL-AMIN | PHP & Laravel Developer'],
            [
                'meta_description' => 'Portfolio of K.M. AL-AMIN, a professional Web Developer focused on PHP and Laravel development.',
                'meta_keyword' => 'php developer, laravel developer, web developer',
                'media_id' => $media->id,
            ]
        );
    }
}