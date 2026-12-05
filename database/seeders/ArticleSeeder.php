<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $techCategory = Category::firstOrCreate(['slug' => 'technology'], [
            'name' => 'Technology',
        ]);

        $careerCategory = Category::firstOrCreate(['slug' => 'career'], [
            'name' => 'Career',
        ]);

        $tutorialCategory = Category::firstOrCreate(['slug' => 'tutorials'], [
            'name' => 'Tutorials',
        ]);

        $articles = [
            [
                'title' => 'Building Scalable Laravel Applications: Architecture Patterns That Work',
                'slug' => 'building-scalable-laravel-applications-architecture-patterns',
                'excerpt' => 'Learn the architectural patterns and practices that help Laravel applications scale from prototype to production serving millions of requests.',
                'content' => '<p>When building Laravel applications that need to scale, architecture decisions made early can save months of refactoring later. In this article, I\'ll share patterns that have worked well in production systems handling 100k+ monthly active users.</p><h2>1. Service Layer Pattern</h2><p>Keep your controllers thin by extracting business logic into dedicated service classes.</p>',
                'thumbnail' => null,
                'category_id' => $techCategory->id,
                'published_at' => now()->subDays(5),
                'is_published' => true,
                'view_count' => 1250,
                'meta_title' => 'Building Scalable Laravel Applications: Architecture Patterns',
                'meta_description' => 'Learn architectural patterns for scaling Laravel applications from prototype to production.',
                'meta_keywords' => 'laravel, architecture, scaling, php, web development',
            ],
            [
                'title' => 'From Junior to Senior: The PHP Developer Roadmap 2024',
                'slug' => 'junior-to-senior-php-developer-roadmap-2024',
                'excerpt' => 'A practical roadmap for PHP developers looking to level up their skills and advance their careers in the modern Laravel ecosystem.',
                'content' => '<p>The path from junior to senior developer isn\'t just about years of experience—it\'s about the breadth and depth of problems you can solve.</p>',
                'thumbnail' => null,
                'category_id' => $careerCategory->id,
                'published_at' => now()->subDays(12),
                'is_published' => true,
                'view_count' => 2100,
                'meta_title' => 'PHP Developer Roadmap 2024: Junior to Senior',
                'meta_description' => 'Practical career roadmap for PHP/Laravel developers to advance from junior to senior level.',
                'meta_keywords' => 'php developer, laravel, career, roadmap, senior developer',
            ],
            [
                'title' => 'Laravel Queue Workers: From Basics to Production Scale',
                'slug' => 'laravel-queue-workers-basics-to-production-scale',
                'excerpt' => 'Deep dive into Laravel queues: configuration, workers, Horizon, batching, rate limiting, and handling failures at scale.',
                'content' => '<p>Laravel\'s queue system is one of its most powerful features, but many developers only scratch the surface.</p>',
                'thumbnail' => null,
                'category_id' => $tutorialCategory->id,
                'published_at' => now()->subDays(20),
                'is_published' => true,
                'view_count' => 890,
                'meta_title' => 'Laravel Queue Workers: Complete Guide',
                'meta_description' => 'Complete guide to Laravel queues: workers, Horizon, batching, rate limiting, and production scaling.',
                'meta_keywords' => 'laravel, queues, horizon, redis, php, background jobs',
            ],
            [
                'title' => 'Database Indexing Strategies for Laravel Applications',
                'slug' => 'database-indexing-strategies-laravel-applications',
                'excerpt' => 'Practical indexing strategies to optimize MySQL/PostgreSQL performance in Laravel applications.',
                'content' => '<p>Database indexing is one of the highest-leverage optimizations you can make. A well-placed index can turn a 5-second query into 5 milliseconds.</p>',
                'thumbnail' => null,
                'category_id' => $tutorialCategory->id,
                'published_at' => now()->subDays(30),
                'is_published' => true,
                'view_count' => 650,
                'meta_title' => 'Database Indexing for Laravel: Complete Guide',
                'meta_description' => 'Practical database indexing strategies for Laravel applications using MySQL and PostgreSQL.',
                'meta_keywords' => 'database, indexing, mysql, postgresql, laravel, performance',
            ],
        ];

        foreach ($articles as $art) {
            Article::updateOrCreate(['slug' => $art['slug']], $art);
        }
    }
}