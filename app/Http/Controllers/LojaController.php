<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Configurações e plano da loja do usuário logado. Só administradores.
 */
class LojaController extends Controller
{
    public function edit(Request $request): View
    {
        $loja = $request->user()->loja;
        Gate::authorize('update', $loja);

        return view('loja.configuracoes', ['loja' => $loja]);
    }

    public function update(Request $request): RedirectResponse
    {
        $loja = $request->user()->loja;
        Gate::authorize('update', $loja);

        $loja->update($request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]));

        return back()->with('success', 'Configurações salvas.');
    }

    public function plano(Request $request): View
    {
        $loja = $request->user()->loja;
        Gate::authorize('viewPlano', $loja);

        return view('loja.plano', [
            'loja' => $loja,
            'usuarios' => $loja->users()->count(),
        ]);
    }
}
