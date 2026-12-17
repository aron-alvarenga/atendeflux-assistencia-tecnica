<?php

namespace Tests\Feature\Equipe;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\Loja;
use App\Models\User;
use App\Tenancy\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Critério da issue #6: o técnico não acessa as configurações nem o plano.
 */
class PermissoesTest extends TestCase
{
    use RefreshDatabase;

    private Loja $loja;

    private User $admin;

    private User $tecnico;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->loja = Loja::factory()->create(['nome' => 'Cell Fix']);
        $this->admin = User::factory()->forLoja($this->loja)->admin()->create(['name' => 'Ana Admin']);
        $this->tecnico = User::factory()->forLoja($this->loja)->create(['name' => 'Tiago Técnico']);
    }

    public static function paginasDeAdmin(): array
    {
        return [
            'configurações' => ['loja.edit'],
            'plano' => ['loja.plano'],
            'usuários' => ['users.index'],
        ];
    }

    #[DataProvider('paginasDeAdmin')]
    public function test_tecnico_nao_acessa_paginas_de_admin(string $rota): void
    {
        $this->actingAs($this->tecnico)
            ->get(route($rota))
            ->assertForbidden()
            ->assertSee('Acesso negado');
    }

    #[DataProvider('paginasDeAdmin')]
    public function test_admin_acessa_paginas_de_admin(string $rota): void
    {
        $this->actingAs($this->admin)->get(route($rota))->assertOk();
    }

    #[DataProvider('paginasDeAdmin')]
    public function test_visitante_e_mandado_para_o_login(string $rota): void
    {
        $this->get(route($rota))->assertRedirect(route('login'));
    }

    public function test_tecnico_nao_altera_configuracoes(): void
    {
        $this->actingAs($this->tecnico)
            ->put(route('loja.update'), ['nome' => 'Hackeada'])
            ->assertForbidden();

        $this->assertSame('Cell Fix', $this->loja->fresh()->nome);
    }

    public function test_admin_altera_configuracoes(): void
    {
        $this->actingAs($this->admin)
            ->from(route('loja.edit'))
            ->put(route('loja.update'), ['nome' => 'Cell Fix Centro'])
            ->assertRedirect(route('loja.edit'))
            ->assertSessionHas('success');

        $this->assertSame('Cell Fix Centro', $this->loja->fresh()->nome);
    }

    public function test_tecnico_nao_gerencia_equipe_nem_convites(): void
    {
        $convite = app(Tenancy::class)->run($this->loja, fn () => Convite::factory()->create());

        $this->actingAs($this->tecnico);

        $this->post(route('convites.store'), ['email' => 'novo@exemplo.com', 'papel' => 'admin'])->assertForbidden();
        $this->post(route('convites.resend', $convite))->assertForbidden();
        $this->delete(route('convites.destroy', $convite))->assertForbidden();
        $this->put(route('users.update', $this->tecnico), ['papel' => 'admin'])->assertForbidden();
        $this->put(route('users.update', $this->admin), ['papel' => 'tecnico'])->assertForbidden();
        $this->delete(route('users.destroy', $this->admin))->assertForbidden();

        $this->assertSame(Papel::Tecnico, $this->tecnico->fresh()->papel);
        $this->assertSame(Papel::Admin, $this->admin->fresh()->papel);
        $this->assertModelExists($convite);
        $this->assertDatabaseMissing('convites', ['email' => 'novo@exemplo.com']);
    }

    public function test_menu_do_tecnico_nao_mostra_itens_de_admin(): void
    {
        $this->actingAs($this->tecnico)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Técnico')
            ->assertDontSee('href="'.route('loja.edit').'"', false)
            ->assertDontSee('href="'.route('loja.plano').'"', false)
            ->assertDontSee('href="'.route('users.index').'"', false);
    }

    public function test_menu_do_admin_mostra_itens_de_admin(): void
    {
        $this->actingAs($this->admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Administrador')
            ->assertSee('href="'.route('loja.edit').'"', false)
            ->assertSee('href="'.route('loja.plano').'"', false)
            ->assertSee('href="'.route('users.index').'"', false);
    }

    public function test_admin_de_outra_loja_nao_gerencia_esta_loja(): void
    {
        $outroAdmin = User::factory()->admin()->create();

        $this->assertFalse($outroAdmin->can('update', $this->loja));
        $this->assertFalse($outroAdmin->can('viewPlano', $this->loja));
        $this->assertFalse($outroAdmin->can('updatePapel', $this->tecnico));
        $this->assertFalse($outroAdmin->can('delete', $this->tecnico));
    }

    public function test_cadastro_cria_o_dono_como_admin(): void
    {
        $this->post(route('register.store'), [
            'loja' => 'Nova Loja',
            'name' => 'Dona',
            'email' => 'dona@exemplo.com',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
        ])->assertRedirect('/');

        $this->assertSame(Papel::Admin, User::firstWhere('email', 'dona@exemplo.com')->papel);
    }

    public function test_papel_nao_e_atribuivel_em_massa(): void
    {
        $user = new User(['name' => 'X', 'email' => 'x@exemplo.com', 'password' => 'Senha12345', 'papel' => 'admin', 'loja_id' => 999]);

        $this->assertNull($user->getAttributes()['papel'] ?? null);
        $this->assertNull($user->loja_id);
    }
}
