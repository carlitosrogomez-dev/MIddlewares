<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * ResortMiddlewareTest
 *
 * Tests de integración que verifican el correcto funcionamiento
 * de los tres middlewares del Resort Paraíso:
 *   - CheckAuth  (auth.resort)
 *   - CheckAge   (check.age)
 *   - CheckAdmin (check.admin)
 */
class ResortMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function makeAdminAdult(): User
    {
        return User::factory()->admin()->create(['age' => 35]);
    }

    private function makeGuestAdult(): User
    {
        return User::factory()->create(['age' => 25]);
    }

    private function makeGuestUnderage(): User
    {
        return User::factory()->underage()->create(['age' => 16]);
    }

    // =========================================================================
    // RUTAS PÚBLICAS
    // =========================================================================

    #[Test]
    public function home_is_accessible_without_login(): void
    {
        $this->get(route('home'))->assertOk();
    }

    #[Test]
    public function login_page_is_accessible_without_login(): void
    {
        $this->get(route('login'))->assertOk();
    }

    #[Test]
    public function register_page_is_accessible_without_login(): void
    {
        $this->get(route('register'))->assertOk();
    }

    // =========================================================================
    // MIDDLEWARE CheckAuth (auth.resort)
    // =========================================================================

    #[Test]
    public function unauthenticated_user_is_redirected_from_panel_to_login(): void
    {
        $this->get(route('panel'))
            ->assertRedirect(route('login'));
    }

    #[Test]
    public function unauthenticated_user_is_redirected_from_casino_to_login(): void
    {
        $this->get(route('casino'))
            ->assertRedirect(route('login'));
    }

    #[Test]
    public function unauthenticated_user_is_redirected_from_admin_to_login(): void
    {
        $this->get(route('admin'))
            ->assertRedirect(route('login'));
    }

    #[Test]
    public function authenticated_adult_guest_can_access_panel(): void
    {
        $user = $this->makeGuestAdult();

        $this->actingAs($user)
            ->get(route('panel'))
            ->assertOk();
    }

    // =========================================================================
    // MIDDLEWARE CheckAge (check.age)
    // =========================================================================

    #[Test]
    public function adult_user_can_access_casino(): void
    {
        $user = $this->makeGuestAdult();

        $this->actingAs($user)
            ->get(route('casino'))
            ->assertOk();
    }

    #[Test]
    public function underage_user_is_redirected_from_casino_to_panel(): void
    {
        $user = $this->makeGuestUnderage();

        $this->actingAs($user)
            ->get(route('casino'))
            ->assertRedirect(route('panel'));
    }

    #[Test]
    public function underage_user_gets_access_denied_message_when_redirected_from_casino(): void
    {
        $user = $this->makeGuestUnderage();

        $this->actingAs($user)
            ->followingRedirects()
            ->get(route('casino'))
            ->assertSeeText('Debes ser mayor de edad');
    }

    // =========================================================================
    // MIDDLEWARE CheckAdmin (check.admin)
    // =========================================================================

    #[Test]
    public function admin_user_can_access_admin_panel(): void
    {
        $admin = $this->makeAdminAdult();

        $this->actingAs($admin)
            ->get(route('admin'))
            ->assertOk();
    }

    #[Test]
    public function regular_adult_user_cannot_access_admin_panel(): void
    {
        $user = $this->makeGuestAdult();

        $this->actingAs($user)
            ->get(route('admin'))
            ->assertForbidden(); // 403
    }

    #[Test]
    public function underage_user_cannot_access_admin_panel(): void
    {
        $user = $this->makeGuestUnderage();

        $this->actingAs($user)
            ->get(route('admin'))
            ->assertForbidden(); // 403
    }

    // =========================================================================
    // FLUJO DE AUTENTICACIÓN
    // =========================================================================

    #[Test]
    public function user_can_login_with_valid_credentials(): void
    {
        $user = $this->makeGuestAdult();

        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('panel'));
    }

    #[Test]
    public function user_cannot_login_with_invalid_credentials(): void
    {
        $this->post(route('login'), [
            'email'    => 'noexiste@test.com',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('email');
    }

    #[Test]
    public function user_can_register_successfully(): void
    {
        $this->post(route('register'), [
            'name'                  => 'Nuevo Usuario',
            'email'                 => 'nuevo@resort.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'age'                   => 22,
        ])->assertRedirect(route('panel'));

        $this->assertDatabaseHas('users', [
            'email'    => 'nuevo@resort.com',
            'is_admin' => false,
            'age'      => 22,
        ]);
    }

    #[Test]
    public function user_can_logout(): void
    {
        $user = $this->makeGuestAdult();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
