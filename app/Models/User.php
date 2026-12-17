<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Papel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * loja_id e papel ficam fora do fillable de propósito: só são definidos
 * explicitamente (cadastro, aceite de convite, troca de papel pelo admin).
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * O usuário não usa o escopo BelongsToLoja: o login precisa achá-lo antes
     * de existir uma loja atual. Para listar a equipe, use o escopo daLoja().
     *
     * @return BelongsTo<Loja, $this>
     */
    public function loja(): BelongsTo
    {
        return $this->belongsTo(Loja::class);
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeDaLoja(Builder $query, Loja|int $loja): void
    {
        $query->where('loja_id', $loja instanceof Loja ? $loja->getKey() : $loja);
    }

    public function isAdmin(): bool
    {
        return $this->papel === Papel::Admin;
    }

    public function belongsToLoja(Loja|int $loja): bool
    {
        return $this->loja_id === ($loja instanceof Loja ? $loja->getKey() : $loja);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'papel' => Papel::class,
        ];
    }
}
