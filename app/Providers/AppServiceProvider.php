<?php

namespace App\Providers;

use App\Tenancy\Tenancy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Uma loja atual por requisição/job (seguro também com Octane e filas).
        $this->app->scoped(Tenancy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('pagination::spark');
        Paginator::defaultSimpleView('pagination::spark');

        // Senha: 8+ caracteres com letras e números. Em produção, também recusa
        // senhas vazadas (consulta anônima ao Have I Been Pwned).
        Password::defaults(function () {
            $rule = Password::min(8)->letters()->numbers();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });
    }
}
