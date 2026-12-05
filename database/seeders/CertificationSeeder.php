<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $certs = [
            [
                'name' => 'Laravel Certification',
                'issuing_organization' => 'Laravel',
                'issue_date' => '2023-03-15',
                'expiration_date' => null,
                'credential_id' => 'LARAVEL-2023-001234',
                'credential_url' => 'https://laravel.com/certification/verify/LARAVEL-2023-001234',
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'AWS Certified Solutions Architect - Associate',
                'issuing_organization' => 'Amazon Web Services',
                'issue_date' => '2022-11-20',
                'expiration_date' => '2025-11-20',
                'credential_id' => 'AWS-SAA-2022-567890',
                'credential_url' => 'https://www.credly.com/badges/aws-saa-2022-567890',
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'PHP 8.1 Certification',
                'issuing_organization' => 'Zend by Perforce',
                'issue_date' => '2022-06-10',
                'expiration_date' => null,
                'credential_id' => 'ZEND-PHP81-2022-111222',
                'credential_url' => 'https://www.zend.com/certification/verify/ZEND-PHP81-2022-111222',
                'display_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'MySQL Database Administration',
                'issuing_organization' => 'Oracle',
                'issue_date' => '2021-09-05',
                'expiration_date' => null,
                'credential_id' => 'ORACLE-MYSQL-2021-333444',
                'credential_url' => 'https://education.oracle.com/verify/ORACLE-MYSQL-2021-333444',
                'display_order' => 4,
                'is_published' => true,
            ],
        ];

        foreach ($certs as $cert) {
            Certification::updateOrCreate(
                ['credential_id' => $cert['credential_id']],
                $cert
            );
        }
    }
}