<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Custom Laravel Development',
                'slug' => 'custom-laravel-development',
                'icon' => '<i class="ph ph-code"></i>',
                'short_description' => 'Building scalable web applications, RESTful APIs, and custom packages with Laravel.',
                'full_description' => 'End-to-end Laravel development including architecture design, database modeling, and API development.',
                'image' => null,
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'title' => 'API Development & Integration',
                'slug' => 'api-development-integration',
                'icon' => '<i class="ph ph-device-mobile-speaker"></i>',
                'short_description' => 'Designing and building RESTful APIs, GraphQL endpoints, and integrating third-party services.',
                'full_description' => 'Create robust APIs with proper versioning, authentication, and comprehensive documentation.',
                'image' => null,
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'title' => 'Database Design & Optimization',
                'slug' => 'database-design-optimization',
                'icon' => '<i class="ph ph-database"></i>',
                'short_description' => 'Schema design, query optimization, indexing strategies, and performance tuning for MySQL/PostgreSQL.',
                'full_description' => 'Design normalized database schemas, optimize slow queries with proper indexing, and implement caching strategies.',
                'image' => null,
                'display_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }
    }
}