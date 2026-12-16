<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_design_system_is_hidden_outside_the_local_environment(): void
    {
        $this->get('/design-system')->assertNotFound();
        $this->get('/design-system/layouts/auth')->assertNotFound();
        $this->get('/design-system/layouts/public')->assertNotFound();
    }

    public function test_design_system_shows_every_component_in_the_local_environment(): void
    {
        $this->app['env'] = 'local';

        $this->get('/design-system')
            ->assertOk()
            ->assertSee('btn-custom-primary', false)
            ->assertSee('form-control-custom', false)
            ->assertSee('form-select-custom', false)
            ->assertSee('card border-light', false)
            ->assertSee('table-card-custom', false)
            ->assertSee('badge-table', false)
            ->assertSee('modal fade modal-custom', false)
            ->assertSee('alert-custom', false)
            ->assertSee('Mostrando 1 a 5 de 23 registros')
            ->assertSee('Informe um e-mail válido.');
    }

    public function test_design_system_pagination_works(): void
    {
        $this->app['env'] = 'local';

        $this->get('/design-system?page=5')
            ->assertOk()
            ->assertSee('Mostrando 21 a 23 de 23 registros');
    }

    public function test_design_system_previews_the_auth_and_public_layouts(): void
    {
        $this->app['env'] = 'local';

        $this->get('/design-system/layouts/auth')
            ->assertOk()
            ->assertSee('login-card', false)
            ->assertDontSee('sidebar-wrapper', false);

        $this->get('/design-system/layouts/public')
            ->assertOk()
            ->assertSee('public-wrapper', false)
            ->assertSee('https://sparkadminpro.gumroad.com/', false)
            ->assertDontSee('sidebar-wrapper', false);
    }
}
