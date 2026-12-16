<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\FortifyServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Notification::fake();
    }

    public function test_forgot_password_page_uses_the_auth_layout(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('login-card', false)
            ->assertSee('action="'.route('password.email').'"', false);
    }

    public function test_reset_link_is_sent_to_registered_users(): void
    {
        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_email_is_in_portuguese_and_links_to_the_reset_page(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);

            $this->assertSame('Redefina sua senha', $mail->subject);
            $this->assertSame('Redefinir senha', $mail->actionText);
            $this->assertStringContainsString('/redefinir-senha/'.$notification->token, $mail->actionUrl);

            return true;
        });
    }

    public function test_unknown_emails_get_the_same_answer_to_avoid_account_enumeration(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'ninguem@exemplo.com'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_repeated_requests_for_the_same_email_also_get_the_same_answer(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_reset_link_requests_are_throttled(): void
    {
        for ($i = 0; $i < FortifyServiceProvider::PASSWORD_RESET_REQUESTS_PER_MINUTE; $i++) {
            $this->post(route('password.email'), ['email' => "pessoa{$i}@exemplo.com"]);
        }

        $this->post(route('password.email'), ['email' => 'mais-uma@exemplo.com'])
            ->assertTooManyRequests();
    }

    public function test_reset_password_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('value="'.$token.'"', false)
            ->assertSee('value="'.$user->email.'"', false);
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', __('passwords.reset'));

        $this->assertTrue(Hash::check('NovaSenha123', $user->fresh()->password));
        $this->assertGuest();

        // O mesmo link não funciona duas vezes.
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'OutraSenha123',
            'password_confirmation' => 'OutraSenha123',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_is_not_reset_with_an_invalid_token(): void
    {
        $user = User::factory()->create(['password' => 'Senha12345']);

        $this->post(route('password.update'), [
            'token' => 'token-invalido',
            'email' => $user->email,
            'password' => 'NovaSenha123',
            'password_confirmation' => 'NovaSenha123',
        ])->assertSessionHasErrors(['email' => __('passwords.token')]);

        $this->assertTrue(Hash::check('Senha12345', $user->fresh()->password));
    }

    public function test_new_password_must_follow_the_password_rules(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => Password::createToken($user),
            'email' => $user->email,
            'password' => 'curta',
            'password_confirmation' => 'curta',
        ])->assertSessionHasErrors('password');
    }
}
