<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\FortifyServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_login_page_uses_the_auth_layout(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('login-card', false)
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee(route('register'), false);
    }

    public function test_users_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'Senha12345']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Senha12345',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_email_is_case_insensitive(): void
    {
        $user = User::factory()->create(['email' => 'maria@exemplo.com', 'password' => 'Senha12345']);

        $this->post(route('login.store'), [
            'email' => 'MARIA@Exemplo.com',
            'password' => 'Senha12345',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_users_can_not_log_in_with_a_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'Senha12345']);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'errada'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->assertGuest();
    }

    public function test_remember_me_sets_the_remember_cookie(): void
    {
        $user = User::factory()->create(['password' => 'Senha12345']);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Senha12345',
            'remember' => '1',
        ]);

        $response->assertCookie(auth()->guard()->getRecallerName());
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_login_is_throttled_after_too_many_attempts(): void
    {
        $user = User::factory()->create(['password' => 'Senha12345']);
        $attempts = FortifyServiceProvider::LOGIN_ATTEMPTS_PER_MINUTE;

        for ($i = 0; $i < $attempts; $i++) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada'])
                ->assertSessionHasErrors('email');
        }

        // Mesmo com a senha certa, a próxima tentativa é bloqueada.
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'Senha12345'])
            ->assertTooManyRequests();

        $this->assertGuest();
    }

    public function test_throttle_is_per_email_so_other_accounts_still_log_in(): void
    {
        $attacked = User::factory()->create();
        $other = User::factory()->create(['password' => 'Senha12345']);

        for ($i = 0; $i < FortifyServiceProvider::LOGIN_ATTEMPTS_PER_MINUTE; $i++) {
            $this->post(route('login.store'), ['email' => $attacked->email, 'password' => 'errada']);
        }

        $this->post(route('login.store'), ['email' => $other->email, 'password' => 'Senha12345'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($other);
    }

    public function test_logged_in_users_are_redirected_away_from_the_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect('/');
    }
}
