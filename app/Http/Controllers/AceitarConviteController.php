<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\Convite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Aceite do convite (lado de quem foi convidado, ainda sem conta).
 */
class AceitarConviteController extends Controller
{
    use PasswordValidationRules;

    public function show(string $token): View
    {
        $convite = Convite::findValidoPorToken($token);

        return $convite
            ? view('convites.aceitar', ['convite' => $convite, 'token' => $token])
            : view('convites.invalido');
    }

    public function store(Request $request, string $token): RedirectResponse|View
    {
        $convite = Convite::findValidoPorToken($token);

        if (! $convite) {
            return view('convites.invalido');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => $this->passwordRules(),
        ]);

        // Alguém pode ter criado conta com este e-mail depois do convite.
        if (User::where('email', $convite->email)->exists()) {
            $convite->delete();

            return redirect()->route('login')
                ->with('warning', 'Este e-mail já tem uma conta. Entre com ela.');
        }

        $user = DB::transaction(function () use ($convite, $validated) {
            $user = new User([
                'name' => $validated['name'],
                'email' => $convite->email,
                'password' => $validated['password'],
            ]);
            $user->loja_id = $convite->loja_id;
            $user->papel = $convite->papel;
            $user->email_verified_at = now(); // o link chegou pelo e-mail
            $user->save();

            $convite->delete();

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', "Bem-vindo à equipe da {$user->loja->nome}!");
    }
}
