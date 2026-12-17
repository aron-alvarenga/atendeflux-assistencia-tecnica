<?php

namespace App\Policies;

use App\Models\Convite;
use App\Models\User;

class ConvitePolicy
{
    public function delete(User $user, Convite $convite): bool
    {
        return $user->isAdmin() && $user->belongsToLoja($convite->loja_id);
    }

    public function resend(User $user, Convite $convite): bool
    {
        return $this->delete($user, $convite);
    }
}
