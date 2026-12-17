<?php

namespace Tests\Feature\Equipe;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\Loja;
use App\Models\User;
use App\Tenancy\Tenancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipeTest extends TestCase
{
    use RefreshDatabase;

    private Loja $loja;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->loja = Loja::factory()->create();
        $this->admin = User::factory()->forLoja($this->loja)->admin()->create(['name' => 'Ana Admin']);
    }

    public function test_lista_so_a_equipe_da_propria_loja(): void
    {
        User::factory()->forLoja($this->loja)->create(['name' => 'Tiago Técnico']);
        User::factory()->create(['name' => 'Fulano de Outra Loja']);

        $this->actingAs($this->admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Ana Admin')
            ->assertSee('Tiago Técnico')
            ->assertDontSee('Fulano de Outra Loja');
    }

    public function test_lista_so_convites_pendentes_da_propria_loja(): void
    {
        app(Tenancy::class)->run($this->loja, fn () => Convite::factory()->create(['email' => 'pendente@exemplo.com']));
        app(Tenancy::class)->run($this->loja, fn () => Convite::factory()->expirado()->create(['email' => 'velho@exemplo.com']));
        $outra = Loja::factory()->create();
        app(Tenancy::class)->run($outra, fn () => Convite::factory()->create(['email' => 'outra@exemplo.com']));

        $this->actingAs($this->admin)
            ->get(route('users.index'))
            ->assertSee('pendente@exemplo.com')
            ->assertDontSee('velho@exemplo.com')
            ->assertDontSee('outra@exemplo.com');
    }

    public function test_admin_muda_o_papel_de_outro_usuario(): void
    {
        $tecnico = User::factory()->forLoja($this->loja)->create();

        $this->actingAs($this->admin)
            ->from(route('users.index'))
            ->put(route('users.update', $tecnico), ['papel' => 'admin'])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertSame(Papel::Admin, $tecnico->fresh()->papel);
    }

    public function test_papel_invalido_e_recusado(): void
    {
        $tecnico = User::factory()->forLoja($this->loja)->create();

        $this->actingAs($this->admin)
            ->put(route('users.update', $tecnico), ['papel' => 'dono'])
            ->assertSessionHasErrors('papel');

        $this->assertSame(Papel::Tecnico, $tecnico->fresh()->papel);
    }

    public function test_admin_nao_altera_nem_remove_a_si_mesmo(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('users.update', $this->admin), ['papel' => 'tecnico'])->assertForbidden();
        $this->delete(route('users.destroy', $this->admin))->assertForbidden();

        $this->assertSame(Papel::Admin, $this->admin->fresh()->papel);
    }

    public function test_admin_remove_usuario_da_equipe(): void
    {
        $tecnico = User::factory()->forLoja($this->loja)->create();

        $this->actingAs($this->admin)
            ->delete(route('users.destroy', $tecnico))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertModelMissing($tecnico);
    }

    public function test_usuario_de_outra_loja_da_404(): void
    {
        $estranho = User::factory()->create();

        $this->actingAs($this->admin);

        $this->put(route('users.update', $estranho), ['papel' => 'admin'])->assertNotFound();
        $this->delete(route('users.destroy', $estranho))->assertNotFound();

        $this->assertModelExists($estranho);
        $this->assertSame(Papel::Tecnico, $estranho->fresh()->papel);
    }

    public function test_admin_altera_configuracoes_com_validacao(): void
    {
        $this->actingAs($this->admin)
            ->put(route('loja.update'), ['nome' => ''])
            ->assertSessionHasErrors('nome');
    }

    public function test_pagina_do_plano_mostra_a_equipe(): void
    {
        User::factory()->forLoja($this->loja)->count(2)->create();

        $this->actingAs($this->admin)
            ->get(route('loja.plano'))
            ->assertOk()
            ->assertSee('Usuários na equipe')
            ->assertSeeInOrder(['Usuários na equipe', '3']);
    }
}
