<?php

use App\Models\User;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates service and shows only published on public pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post('/admin/service', [
        'title' => 'API Design',
        'short_description' => 'REST APIs',
        'is_published' => 1,
        'display_order' => 1,
    ])->assertRedirect();

    Service::create([
        'title' => 'Hidden Service',
        'slug' => 'hidden-service',
        'short_description' => 'Secret',
        'is_published' => false,
        'display_order' => 2,
    ]);

    $this->get('/services')->assertOk()->assertSee('API Design')->assertDontSee('Hidden Service');
});

it('creates testimonial', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post('/admin/testimonial', [
        'client_name' => 'Jane Doe',
        'content' => 'Great work',
        'rating' => 5,
        'is_published' => 1,
    ])->assertRedirect();

    expect(Testimonial::where('client_name', 'Jane Doe')->exists())->toBeTrue();
});
