<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create(['name' => 'Maria Souza']));
    }

    public function test_app_layout_shows_the_logged_in_user_and_logout_button(): void
    {
        $this->get('/')
            ->assertSee('Maria Souza')
            ->assertSee('Olá, Maria!')
            ->assertSee('action="'.route('logout').'"', false);
    }

    public function test_home_uses_the_app_layout(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="pt-BR">', false)
            ->assertSee('sidebar-wrapper', false)
            ->assertSee('navbar-custom', false)
            ->assertSee('footer-custom', false)
            ->assertSee('<h1 class="page-title">Painel</h1>', false);
    }

    public function test_sidebar_only_lists_existing_routes_and_marks_the_active_one(): void
    {
        $response = $this->get('/');

        $response->assertSee('Painel')
            ->assertSee('aria-current="page"', false)
            ->assertDontSee('Ordens de serviço')
            ->assertDontSee('Design system');
    }

    public function test_layout_keeps_the_template_attribution_required_by_its_license(): void
    {
        $this->get('/')
            ->assertSee('by<a', false)
            ->assertSee('https://sparkadminpro.gumroad.com/', false)
            ->assertSee('Spark Admin')
            ->assertSee('https://www.themewagon.com/', false);
    }

    public function test_flash_messages_are_rendered_as_alerts(): void
    {
        $this->withSession(['success' => 'Cliente salvo.'])
            ->get('/')
            ->assertSee('alert-custom-success', false)
            ->assertSee('Cliente salvo.');
    }

    public function test_missing_pages_use_the_custom_404_page(): void
    {
        $this->get('/pagina-que-nao-existe')
            ->assertNotFound()
            ->assertSee('Página não encontrada')
            ->assertSee('login-card', false);
    }
}
