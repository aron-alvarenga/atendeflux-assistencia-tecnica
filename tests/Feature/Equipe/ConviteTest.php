<?php

namespace Tests\Feature\Equipe;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\Loja;
use App\Models\User;
use App\Notifications\ConviteNotification;
use App\Providers\FortifyServiceProvider;
use App\Tenancy\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ConviteTest extends TestCase
{
    use RefreshDatabase;

    private Loja $loja;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Notification::fake();

        $this->loja = Loja::factory()->create(['nome' => 'Cell Fix']);
        $this->admin = User::factory()->forLoja($this->loja)->admin()->create();
    }

    /** Cria um convite da loja e devolve o token em texto. */
    private function convite(array $attrs = [], ?Loja $loja = null): array
    {
        return app(Tenancy::class)->run($loja ?? $this->loja, function () use ($attrs) {
            $convite = Convite::factory()->make();
            $token = $convite->gerarToken();
            // Depois do token, para que um expira_em informado prevaleça.
            $convite->forceFill($attrs)->save();

            return [$convite, $token];
        });
    }

    public function test_admin_convida_e_o_email_leva_o_link(): void
    {
        $this->actingAs($this->admin)
            ->from(route('users.index'))
            ->post(route('convites.store'), ['email' => ' Novo@Exemplo.com ', 'papel' => 'tecnico'])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $convite = app(Tenancy::class)->run($this->loja, fn () => Convite::sole());

        $this->assertSame('novo@exemplo.com', $convite->email);
        $this->assertSame(Papel::Tecnico, $convite->papel);
        $this->assertSame($this->admin->id, $convite->convidado_por);
        $this->assertTrue($convite->expira_em->between(now()->addDays(7)->subMinute(), now()->addDays(7)->addMinute()));

        Notification::assertSentOnDemand(ConviteNotification::class, function (ConviteNotification $n, array $channels, AnonymousNotifiable $notifiable) use ($convite) {
            $mail = $n->toMail($notifiable);

            // O banco guarda só o hash: o token em texto só existe no e-mail.
            $this->assertSame(Convite::hashToken($n->token), $convite->token_hash);
            $this->assertNotSame($n->token, $convite->token_hash);
            $this->assertSame(route('convites.aceitar', $n->token), $mail->actionUrl);
            $this->assertStringContainsString('Cell Fix', $mail->subject);

            return $notifiable->routes['mail'] === 'novo@exemplo.com';
        });
    }

    public function test_convidar_de_novo_renova_o_convite_sem_duplicar(): void
    {
        [$antigo, $tokenAntigo] = $this->convite(['email' => 'novo@exemplo.com']);

        $this->actingAs($this->admin)
            ->post(route('convites.store'), ['email' => 'novo@exemplo.com', 'papel' => 'admin']);

        $convite = app(Tenancy::class)->run($this->loja, fn () => Convite::sole());
        $this->assertTrue($convite->is($antigo));
        $this->assertSame(Papel::Admin, $convite->papel);
        $this->assertNull(Convite::findValidoPorToken($tokenAntigo), 'O token antigo deixa de valer.');
    }

    public function test_nao_convida_email_que_ja_tem_conta(): void
    {
        User::factory()->create(['email' => 'existe@exemplo.com']);

        $this->actingAs($this->admin)
            ->post(route('convites.store'), ['email' => 'existe@exemplo.com', 'papel' => 'tecnico'])
            ->assertSessionHasErrors(['email' => 'Este e-mail já tem uma conta no '.config('app.name').'.']);

        Notification::assertNothingSent();
    }

    public function test_convite_valida_email_e_papel(): void
    {
        $this->actingAs($this->admin)
            ->post(route('convites.store'), ['email' => 'nao-e-email', 'papel' => 'dono'])
            ->assertSessionHasErrors(['email', 'papel']);
    }

    public function test_reenviar_gera_novo_token(): void
    {
        [$convite, $tokenAntigo] = $this->convite();

        $this->actingAs($this->admin)
            ->post(route('convites.resend', $convite))
            ->assertSessionHas('success');

        $this->assertNull(Convite::findValidoPorToken($tokenAntigo));
        Notification::assertSentOnDemand(ConviteNotification::class, fn ($n) => Convite::findValidoPorToken($n->token)?->is($convite));
    }

    public function test_cancelar_convite(): void
    {
        [$convite, $token] = $this->convite();

        $this->actingAs($this->admin)->delete(route('convites.destroy', $convite))->assertSessionHas('success');
        $this->assertModelMissing($convite);

        auth()->logout();
        $this->get(route('convites.aceitar', $token))->assertOk()->assertSee('Convite inválido ou expirado');
    }

    public function test_convite_de_outra_loja_da_404(): void
    {
        [$convite] = $this->convite([], Loja::factory()->create());

        $this->actingAs($this->admin);

        $this->post(route('convites.resend', $convite))->assertNotFound();
        $this->delete(route('convites.destroy', $convite))->assertNotFound();
        Notification::assertNothingSent();
    }

    public function test_pagina_de_aceite_mostra_loja_e_papel(): void
    {
        [, $token] = $this->convite(['email' => 'novo@exemplo.com', 'papel' => Papel::Admin]);

        $this->get(route('convites.aceitar', $token))
            ->assertOk()
            ->assertSee('Cell Fix')
            ->assertSee('Administrador')
            ->assertSee('novo@exemplo.com')
            ->assertSee('action="'.route('convites.aceitar.store', $token).'"', false);
    }

    public function test_aceitar_cria_o_usuario_na_loja_com_o_papel_do_convite(): void
    {
        [$convite, $token] = $this->convite(['email' => 'novo@exemplo.com', 'papel' => Papel::Tecnico]);

        $this->post(route('convites.aceitar.store', $token), [
            'name' => 'Novo Técnico',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
            // Tentativas de escolher loja/papel pelo formulário são ignoradas.
            'loja_id' => Loja::factory()->create()->id,
            'papel' => 'admin',
        ])->assertRedirect(route('home'));

        $user = User::firstWhere('email', 'novo@exemplo.com');

        $this->assertAuthenticatedAs($user);
        $this->assertSame($this->loja->id, $user->loja_id);
        $this->assertSame(Papel::Tecnico, $user->papel);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('Senha12345', $user->password));
        $this->assertModelMissing($convite);
    }

    public function test_convite_so_pode_ser_usado_uma_vez(): void
    {
        [, $token] = $this->convite(['email' => 'novo@exemplo.com']);
        $dados = ['name' => 'Novo', 'password' => 'Senha12345', 'password_confirmation' => 'Senha12345'];

        $this->post(route('convites.aceitar.store', $token), $dados);
        auth()->logout();

        $this->post(route('convites.aceitar.store', $token), $dados)->assertSee('Convite inválido ou expirado');
        $this->assertSame(1, User::where('email', 'novo@exemplo.com')->count());
    }

    public function test_aceite_valida_nome_e_senha(): void
    {
        [, $token] = $this->convite();

        $this->post(route('convites.aceitar.store', $token), [
            'name' => '',
            'password' => 'curta',
            'password_confirmation' => 'outra',
        ])->assertSessionHasErrors(['name', 'password']);

        $this->assertGuest();
    }

    public function test_token_invalido_ou_expirado(): void
    {
        [, $expirado] = $this->convite(['expira_em' => now()->subMinute()]);

        foreach (['token-que-nao-existe', $expirado] as $token) {
            $this->get(route('convites.aceitar', $token))->assertOk()->assertSee('Convite inválido ou expirado');

            $this->post(route('convites.aceitar.store', $token), [
                'name' => 'X', 'password' => 'Senha12345', 'password_confirmation' => 'Senha12345',
            ])->assertSee('Convite inválido ou expirado');
        }

        $this->assertGuest();
    }

    public function test_email_que_ganhou_conta_depois_do_convite_vai_para_o_login(): void
    {
        [$convite, $token] = $this->convite(['email' => 'novo@exemplo.com']);
        $existente = User::factory()->create(['email' => 'novo@exemplo.com']);

        $this->post(route('convites.aceitar.store', $token), [
            'name' => 'X', 'password' => 'Senha12345', 'password_confirmation' => 'Senha12345',
        ])->assertRedirect(route('login'))->assertSessionHas('warning');

        $this->assertGuest();
        $this->assertModelMissing($convite);
        $this->assertNotSame($this->loja->id, $existente->fresh()->loja_id);
    }

    public function test_usuario_logado_nao_ve_a_pagina_de_aceite(): void
    {
        [, $token] = $this->convite();

        $this->actingAs($this->admin)->get(route('convites.aceitar', $token))->assertRedirect();
    }

    public function test_envio_de_convites_tem_limite_por_hora(): void
    {
        $this->actingAs($this->admin);

        for ($i = 0; $i < FortifyServiceProvider::INVITES_PER_HOUR; $i++) {
            $this->post(route('convites.store'), ['email' => "p{$i}@exemplo.com", 'papel' => 'tecnico'])->assertRedirect();
        }

        $this->post(route('convites.store'), ['email' => 'mais@exemplo.com', 'papel' => 'tecnico'])->assertTooManyRequests();
    }

    public function test_aceite_tem_limite_por_minuto(): void
    {
        for ($i = 0; $i < FortifyServiceProvider::INVITE_ACCEPTS_PER_MINUTE; $i++) {
            $this->post(route('convites.aceitar.store', "chute-{$i}"), [])->assertOk();
        }

        $this->post(route('convites.aceitar.store', 'mais-um'), [])->assertTooManyRequests();
    }
}
