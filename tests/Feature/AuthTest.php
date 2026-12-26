<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_landing_page_is_publicly_accessible(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PT. TADULAKO AWAL KREASI')
            ->assertSee('DPS CARGO')
            ->assertSee('7327300006')
            ->assertSee('Masuk Admin');
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_pages(): void
    {
        $this->get(route('invoices.index'))->assertRedirect(route('login'));
        $this->get(route('invoices.create'))->assertRedirect(route('login'));
        $this->get(route('customers.index'))->assertRedirect(route('login'));
    }

    public function test_seeded_admin_can_login_and_logout(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Akun Admin');

        $this->post(route('login.store'), [
            'email' => 'admin@tadulako.com',
            'password' => 'admin12345',
        ])->assertRedirect(route('invoices.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_invalid_admin_credentials_fail_login(): void
    {
        User::factory()->create([
            'email' => 'admin@tadulako.com',
            'password' => 'secret123',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@tadulako.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
