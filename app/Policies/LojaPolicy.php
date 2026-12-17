<?php

namespace App\Policies;

use App\Models\Loja;
use App\Models\User;

/**
 * Configurações e plano da loja: só o administrador da própria loja.
 */
class LojaPolicy
{
    public function update(User $user, Loja $loja): bool
    {
        return $user->isAdmin() && $user->belongsToLoja($loja);
    }

    public function viewPlano(User $user, Loja $loja): bool
    {
        return $user->isAdmin() && $user->belongsToLoja($loja);
    }
}
