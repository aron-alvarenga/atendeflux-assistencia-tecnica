<?php

namespace App\Tenancy;

use App\Models\Loja;
use Closure;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

/**
 * Sabe qual é a loja atual.
 *
 * Por padrão é a loja do usuário logado. Fora de uma requisição autenticada
 * (comandos, jobs, seeders) use run() para escolher a loja explicitamente.
 * Sem loja, os models com BelongsToLoja não leem nada e não criam nada.
 *
 * Registrado como "scoped": um valor por requisição/job.
 */
class Tenancy
{
    private ?int $lojaId = null;

    public function __construct(private readonly AuthFactory $auth) {}

    public function id(): ?int
    {
        if ($this->lojaId !== null) {
            return $this->lojaId;
        }

        // User não tem o escopo de loja, então resolver o usuário aqui não entra em recursão.
        $id = $this->auth->guard()->user()?->loja_id;

        return $id === null ? null : (int) $id;
    }

    public function has(): bool
    {
        return $this->id() !== null;
    }

    /**
     * Executa $callback como a loja informada e depois restaura a anterior.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function run(Loja|int $loja, Closure $callback): mixed
    {
        $previous = $this->lojaId;
        $this->lojaId = $loja instanceof Loja ? $loja->getKey() : $loja;

        try {
            return $callback();
        } finally {
            $this->lojaId = $previous;
        }
    }

    /**
     * ID da loja atual, ou exceção se não houver. Use em pontos que não podem seguir sem loja.
     */
    public function idOrFail(): int
    {
        return $this->id() ?? throw new MissingLojaException;
    }
}
