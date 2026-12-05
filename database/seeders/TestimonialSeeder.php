<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Sarah Mitchell',
                'client_designation' => 'CTO',
                'company' => 'FinTech Innovations Inc.',
                'content' => 'K.M. AL-AMIN delivered our payment processing platform ahead of schedule and under budget.',
                'rating' => 5,
                'is_featured' => true,
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'client_name' => 'James Rodriguez',
                'client_designation' => 'Founder',
                'company' => 'EcoMarket Solutions',
                'content' => 'We hired him to modernize our legacy e-commerce platform. He not only migrated it to Laravel 10 but also improved performance.',
                'rating' => 5,
                'is_featured' => true,
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'client_name' => 'Priya Sharma',
                'client_designation' => 'Product Manager',
                'company' => 'HealthTech Startup',
                'content' => 'AL-AMIN built our patient management API from scratch. Highly recommended for healthcare projects.',
                'rating' => 5,
                'is_featured' => false,
                'display_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['client_name' => $t['client_name'], 'company' => $t['company']],
                $t
            );
        }
    }
}