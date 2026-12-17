<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\FortifyServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_registration_page_uses_the_auth_layout(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('login-card', false)
            ->assertSee('action="'.route('register.store').'"', false);
    }

    public function test_new_users_can_register_and_are_logged_in(): void
    {
        $this->post(route('register.store'), [
            'loja' => 'Cell Fix Assistência',
            'name' => 'Maria Souza',
            'email' => 'Maria@Exemplo.com',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
        ])->assertRedirect('/');

        $user = User::firstWhere('email', 'maria@exemplo.com');

        $this->assertNotNull($user, 'O e-mail deve ser salvo em minúsculas.');
        $this->assertSame('Maria Souza', $user->name);
        $this->assertTrue(Hash::check('Senha12345', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('Cell Fix Assistência', $user->loja->nome);
    }

    public function test_each_registration_creates_its_own_store(): void
    {
        foreach (['ana@exemplo.com' => 'Loja da Ana', 'bia@exemplo.com' => 'Loja da Bia'] as $email => $loja) {
            $this->post(route('register.store'), [
                'loja' => $loja,
                'name' => 'Pessoa',
                'email' => $email,
                'password' => 'Senha12345',
                'password_confirmation' => 'Senha12345',
            ]);
            auth()->logout();
        }

        $this->assertDatabaseCount('lojas', 2);
        $this->assertNotSame(
            User::firstWhere('email', 'ana@exemplo.com')->loja_id,
            User::firstWhere('email', 'bia@exemplo.com')->loja_id,
        );
    }

    public function test_registration_validates_the_fields(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'nao-e-email',
                'password' => 'curta',
                'password_confirmation' => 'diferente',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['loja', 'name', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('lojas', 0);
    }

    public function test_password_needs_letters_and_numbers(): void
    {
        $this->post(route('register.store'), [
            'loja' => 'Loja',
            'name' => 'Maria',
            'email' => 'maria@exemplo.com',
            'password' => 'somenteletras',
            'password_confirmation' => 'somenteletras',
        ])->assertSessionHasErrors('password');

        $this->post(route('register.store'), [
            'loja' => 'Loja',
            'name' => 'Maria',
            'email' => 'maria@exemplo.com',
            'password' => '1234567890',
            'password_confirmation' => '1234567890',
        ])->assertSessionHasErrors('password');
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'maria@exemplo.com']);

        $this->post(route('register.store'), [
            'loja' => 'Outra Loja',
            'name' => 'Outra Maria',
            'email' => 'maria@exemplo.com',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_validation_errors_are_shown_on_the_form(): void
    {
        $this->followingRedirects()
            ->from(route('register'))
            ->post(route('register.store'), ['name' => '', 'email' => '', 'password' => ''])
            ->assertSee('O campo nome é obrigatório.')
            ->assertSee('is-invalid-custom', false);
    }

    public function test_registration_is_throttled(): void
    {
        for ($i = 0; $i < FortifyServiceProvider::REGISTRATIONS_PER_HOUR; $i++) {
            $this->post(route('register.store'), ['name' => '', 'email' => '', 'password' => '']);
        }

        $this->post(route('register.store'), [
            'loja' => 'Loja',
            'name' => 'Maria',
            'email' => 'maria@exemplo.com',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
        ])->assertTooManyRequests();
    }
}
