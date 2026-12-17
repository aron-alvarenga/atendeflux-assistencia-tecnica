<?php

namespace App\Policies;

use App\Models\User;

/**
 * Gestão da equipe: só administradores, e só dentro da própria loja.
 *
 * Ninguém altera o próprio papel nem remove a si mesmo: assim a loja
 * nunca fica sem administrador (quem age é sempre um admin que permanece).
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function invite(User $user): bool
    {
        return $user->isAdmin();
    }

    public function updatePapel(User $user, User $target): bool
    {
        return $user->isAdmin()
            && $target->belongsToLoja($user->loja_id)
            && ! $target->is($user);
    }

    public function delete(User $user, User $target): bool
    {
        return $this->updatePapel($user, $target);
    }
}
