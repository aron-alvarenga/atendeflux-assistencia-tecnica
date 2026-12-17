<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\PasswordResetLinkFailedResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Tentativas de login permitidas por minuto, por e-mail + IP.
     */
    public const LOGIN_ATTEMPTS_PER_MINUTE = 5;

    /**
     * Pedidos de link de recuperação de senha por minuto, por IP.
     */
    public const PASSWORD_RESET_REQUESTS_PER_MINUTE = 3;

    /**
     * Cadastros por hora, por IP.
     */
    public const REGISTRATIONS_PER_HOUR = 10;

    /**
     * Convites enviados/reenviados por hora, por administrador.
     */
    public const INVITES_PER_HOUR = 30;

    /**
     * Tentativas de aceitar convite por minuto, por IP.
     */
    public const INVITE_ACCEPTS_PER_MINUTE = 6;

    public function register(): void
    {
        // As rotas ficam em routes/auth.php, com URLs em português e limite em cada POST.
        Fortify::ignoreRoutes();

        $this->app->bind(FailedPasswordResetLinkRequestResponse::class, PasswordResetLinkFailedResponse::class);
    }

    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.reset-password', ['request' => $request]));

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(self::LOGIN_ATTEMPTS_PER_MINUTE)
                ->by(app(LoginRateLimiter::class)->throttleKeyFor($request));
        });

        RateLimiter::for('password-reset-link', function (Request $request) {
            return Limit::perMinute(self::PASSWORD_RESET_REQUESTS_PER_MINUTE)->by($request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(self::REGISTRATIONS_PER_HOUR)->by($request->ip());
        });

        // Envio de convites (dispara e-mail): por usuário.
        RateLimiter::for('convites', function (Request $request) {
            return Limit::perHour(self::INVITES_PER_HOUR)->by((string) $request->user()?->id);
        });

        // Aceite de convite (tentativas de token): por IP.
        RateLimiter::for('convite-aceite', function (Request $request) {
            return Limit::perMinute(self::INVITE_ACCEPTS_PER_MINUTE)->by($request->ip());
        });
    }
}
