<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_without_articles(): void
    {
        $this->withoutVite();
        $this->get('/')->assertOk()->assertViewIs('home');
    }

    public function test_guest_must_sign_in_for_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_reader_cannot_access_the_dashboard(): void
    {
        $reader = User::factory()->create(['role' => 0]);
        $this->actingAs($reader)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_open_the_dashboard(): void
    {
        $this->withoutVite();
        $admin = User::factory()->create(['role' => 1]);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()->assertViewIs('admin.dashboard');
    }
}
