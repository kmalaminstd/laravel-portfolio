<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'company_name' => 'Tech Solutions Ltd.',
                'position' => 'Senior Laravel Developer',
                'employment_type' => 'full-time',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2022-01-15',
                'end_date' => null,
                'is_current' => true,
                'company_logo' => null,
                'responsibilities' => json_encode([
                    'Architected and maintained scalable Laravel applications serving 100k+ monthly active users',
                    'Designed RESTful APIs and integrated third-party services (payment gateways, SMS, email providers)',
                    'Optimized database queries reducing average response time by 40%',
                    'Implemented CI/CD pipelines using GitHub Actions and Docker',
                    'Mentored junior developers and conducted code reviews',
                    'Led migration from legacy PHP codebase to Laravel 10',
                ]),
                'technologies' => json_encode(['Laravel', 'PHP 8.2', 'MySQL', 'Redis', 'Docker', 'GitHub Actions', 'Vue.js', 'Tailwind CSS']),
                'company_website' => 'https://techsolutions.example.com',
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'company_name' => 'Digital Agency Pro',
                'position' => 'Full Stack Developer',
                'employment_type' => 'full-time',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2020-03-01',
                'end_date' => '2022-01-10',
                'is_current' => false,
                'company_logo' => null,
                'responsibilities' => json_encode([
                    'Developed custom CMS solutions using Laravel for diverse client projects',
                    'Built e-commerce platforms with inventory management and payment integration',
                    'Created reusable Blade components and frontend architecture',
                    'Collaborated with designers to implement pixel-perfect responsive interfaces',
                    'Managed Linux servers and configured Nginx, SSL, and monitoring',
                ]),
                'technologies' => json_encode(['Laravel', 'PHP 8.0', 'MySQL', 'JavaScript', 'Bootstrap', 'jQuery', 'AWS EC2', 'Nginx']),
                'company_website' => 'https://digitalagency.example.com',
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'company_name' => 'Startup Innovate',
                'position' => 'Junior PHP Developer',
                'employment_type' => 'full-time',
                'location' => 'Remote',
                'start_date' => '2019-06-01',
                'end_date' => '2020-02-28',
                'is_current' => false,
                'company_logo' => null,
                'responsibilities' => json_encode([
                    'Maintained and extended legacy PHP applications',
                    'Developed new features for SaaS platform using Laravel 6/7',
                    'Wrote unit tests and improved code coverage',
                    'Assisted in database design and optimization',
                    'Participated in agile development process',
                ]),
                'technologies' => json_encode(['PHP 7.4', 'Laravel 7', 'MySQL', 'JavaScript', 'Vue.js 2', 'Git']),
                'company_website' => 'https://startupinnovate.example.com',
                'display_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['company_name' => $exp['company_name'], 'position' => $exp['position'], 'start_date' => $exp['start_date']],
                $exp
            );
        }
    }
}