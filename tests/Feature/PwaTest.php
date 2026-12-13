<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_install_metadata_is_present_on_home_login_and_dashboard(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('manifest.webmanifest')
            ->assertSee('apple-touch-icon')
            ->assertSee('js/pwa.js');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('manifest.webmanifest')
            ->assertSee('apple-touch-icon')
            ->assertSee('js/pwa.js');

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('manifest.webmanifest')
            ->assertSee('apple-touch-icon')
            ->assertSee('js/pwa.js');
    }
}
