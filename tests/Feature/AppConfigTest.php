<?php

namespace Tests\Feature;

use Tests\TestCase;

class AppConfigTest extends TestCase
{
    public function test_application_uses_brazilian_portuguese_locale(): void
    {
        $this->assertSame('pt_BR', app()->getLocale());
        $this->assertSame('pt_BR', config('app.faker_locale'));
        $this->assertSame('O campo nome é obrigatório.', __('validation.required', ['attribute' => 'nome']));
    }

    public function test_application_uses_campo_grande_timezone(): void
    {
        $this->assertSame('America/Campo_Grande', config('app.timezone'));
        $this->assertSame('America/Campo_Grande', date_default_timezone_get());
    }
}
