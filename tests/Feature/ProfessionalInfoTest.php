<?php

use App\Models\User;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function adminUser(): User
{
    return User::factory()->create([
        'role' => 'admin',
    ]);
}

it('requires authentication for experience admin', function () {
    $this->get('/admin/experience')->assertRedirect('/login');
});

it('allows admin to create experience', function () {
    $admin = adminUser();

    $this->actingAs($admin)
        ->post('/admin/experience', [
            'company_name' => 'Acme Corp',
            'position' => 'Developer',
            'employment_type' => 'full-time',
            'start_date' => '2024-01-01',
            'is_current' => 1,
            'is_published' => 1,
            'responsibilities' => "Built APIs\nShipped features",
            'technologies' => 'Laravel, MySQL',
            'display_order' => 0,
        ])
        ->assertRedirect();

    expect(Experience::where('company_name', 'Acme Corp')->exists())->toBeTrue();
});

it('only shows published experiences on homepage', function () {
    Experience::create([
        'company_name' => 'Visible Inc',
        'position' => 'Engineer',
        'start_date' => '2023-01-01',
        'is_current' => true,
        'is_published' => true,
        'display_order' => 0,
    ]);
    Experience::create([
        'company_name' => 'Hidden LLC',
        'position' => 'Intern',
        'start_date' => '2022-01-01',
        'end_date' => '2022-06-01',
        'is_current' => false,
        'is_published' => false,
        'display_order' => 1,
    ]);

    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee('Visible Inc');
    $response->assertDontSee('Hidden LLC');
});

it('allows admin to create education and certification', function () {
    $admin = adminUser();

    $this->actingAs($admin)
        ->post('/admin/education', [
            'institution' => 'State University',
            'degree' => 'BSc Computer Science',
            'is_published' => 1,
            'display_order' => 0,
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post('/admin/certification', [
            'name' => 'AWS CCP',
            'issuing_organization' => 'Amazon',
            'is_published' => 1,
            'display_order' => 0,
        ])
        ->assertRedirect();

    expect(Education::count())->toBe(1);
    expect(Certification::count())->toBe(1);
});
