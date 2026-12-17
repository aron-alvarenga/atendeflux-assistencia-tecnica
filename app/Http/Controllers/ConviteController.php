<?php

namespace App\Http\Controllers;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\User;
use App\Notifications\ConviteNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Convites da equipe (lado do administrador).
 */
class ConviteController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('invite', User::class);

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'email' => [
                'required', 'email', 'max:255',
                // E-mail é único no sistema todo (veja #5).
                Rule::unique('users', 'email'),
            ],
            'papel' => ['required', Rule::enum(Papel::class)],
        ], [
            'email.unique' => 'Este e-mail já tem uma conta no '.config('app.name').'.',
        ]);

        // Reenviar para o mesmo e-mail renova o convite em vez de duplicar.
        $convite = Convite::firstOrNew(['email' => $validated['email']]);
        $convite->papel = Papel::from($validated['papel']);
        $convite->convidado_por = $request->user()->id;
        $token = $convite->gerarToken();
        $convite->save();

        $this->send($convite, $token);

        return back()->with('success', "Convite enviado para {$convite->email}.");
    }

    public function resend(Convite $convite): RedirectResponse
    {
        Gate::authorize('resend', $convite);

        $token = $convite->gerarToken();
        $convite->save();

        $this->send($convite, $token);

        return back()->with('success', "Convite reenviado para {$convite->email}.");
    }

    public function destroy(Convite $convite): RedirectResponse
    {
        Gate::authorize('delete', $convite);

        $convite->delete();

        return back()->with('success', "Convite para {$convite->email} cancelado.");
    }

    private function send(Convite $convite, string $token): void
    {
        Notification::route('mail', $convite->email)->notify(new ConviteNotification($convite, $token));
    }
}
