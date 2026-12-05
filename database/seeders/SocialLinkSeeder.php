<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['platform' => 'github', 'label' => 'GitHub', 'url' => 'https://github.com/kmalamin', 'icon' => 'ph ph-logo-github', 'sort_order' => 1, 'is_active' => true],
            ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/kmalamin', 'icon' => 'ph ph-logo-linkedin', 'sort_order' => 2, 'is_active' => true],
            ['platform' => 'twitter', 'label' => 'Twitter (X)', 'url' => 'https://twitter.com/kmalamin', 'icon' => 'ph ph-logo-x', 'sort_order' => 3, 'is_active' => true],
        ];

        foreach ($links as $link) {
            SocialLink::updateOrCreate(['platform' => $link['platform']], $link);
        }
    }
}