<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [
            [
                'degree' => "BSC in CSE",
                'institution' => 'Bangladesh University',
                'department' => 'Computer Science & Engineering',
                'location' => 'Mohammadpur, Dhaka',
                'start_date' => '2026-01-01',
                'end_date' => '2019-06-30',
                'is_current' => false,
                'description' => 'Specialized in Software Engineering. Final year project: "E-commerce Platform with Real-time Inventory Management" using Laravel and Vue.js. CGPA: 3.78/4.00',
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'degree' => 'Higher Secondary Certificate (Science)',
                'institution' => 'Dhaka College',
                'department' => 'Science Group',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2013-07-01',
                'end_date' => '2015-06-30',
                'is_current' => false,
                'description' => 'GPA: 5.00/5.00. Focus on Mathematics, Physics, and Chemistry.',
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'degree' => 'Secondary School Certificate (Science)',
                'institution' => 'Ideal School & College',
                'department' => 'Science Group',
                'location' => 'Dhaka, Bangladesh',
                'start_date' => '2011-01-01',
                'end_date' => '2013-06-30',
                'is_current' => false,
                'description' => 'GPA: 5.00/5.00.',
                'display_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($educations as $edu) {
            Education::updateOrCreate(
                ['degree' => $edu['degree'], 'institution' => $edu['institution'], 'start_date' => $edu['start_date']],
                $edu
            );
        }
    }
}