<?php

namespace App\Http\Controllers;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Equipe da loja: lista, troca de papel e remoção. Só administradores.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $loja = $request->user()->loja;

        return view('users.index', [
            'users' => User::daLoja($loja)->orderBy('name')->get(),
            'convites' => Convite::pendentes()->with('convidadoPor')->latest()->get(),
            'papeis' => Papel::options(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureSameLoja($request, $user);
        Gate::authorize('updatePapel', $user);

        $validated = $request->validate([
            'papel' => ['required', Rule::enum(Papel::class)],
        ]);

        $user->papel = Papel::from($validated['papel']);
        $user->save();

        return back()->with('success', "Papel de {$user->name} alterado para {$user->papel->label()}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->ensureSameLoja($request, $user);
        Gate::authorize('delete', $user);

        $user->delete();

        return back()->with('success', "{$user->name} foi removido da equipe.");
    }

    /**
     * User não tem escopo de loja: usuário de outra loja vira 404, não 403,
     * para não revelar que o ID existe.
     */
    private function ensureSameLoja(Request $request, User $user): void
    {
        abort_unless($user->belongsToLoja($request->user()->loja_id), 404);
    }
}
