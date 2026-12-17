<?php

namespace App\Models;

use App\Enums\Papel;
use App\Tenancy\BelongsToLoja;
use App\Tenancy\LojaScope;
use Database\Factories\ConviteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Convite para entrar na equipe de uma loja. O token só existe no e-mail;
 * no banco fica o hash.
 */
#[Fillable(['email', 'papel'])]
class Convite extends Model
{
    /** @use HasFactory<ConviteFactory> */
    use BelongsToLoja, HasFactory;

    public const VALIDADE_EM_DIAS = 7;

    /**
     * Gera um novo token, guarda o hash e renova a validade. Devolve o token em texto.
     */
    public function gerarToken(): string
    {
        $token = Str::random(64);

        $this->token_hash = self::hashToken($token);
        $this->expira_em = now()->addDays(self::VALIDADE_EM_DIAS);

        return $token;
    }

    /**
     * Busca um convite válido pelo token, em qualquer loja (quem aceita ainda não tem loja).
     */
    public static function findValidoPorToken(string $token): ?self
    {
        return static::withoutGlobalScope(LojaScope::class)
            ->where('token_hash', self::hashToken($token))
            ->where('expira_em', '>', now())
            ->first();
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * @param  Builder<Convite>  $query
     */
    public function scopePendentes(Builder $query): void
    {
        $query->where('expira_em', '>', now());
    }

    public function expirado(): bool
    {
        return $this->expira_em->isPast();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function convidadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'convidado_por');
    }

    protected function casts(): array
    {
        return [
            'papel' => Papel::class,
            'expira_em' => 'datetime',
        ];
    }
}
