<?php

namespace App\Tenancy;

use App\Models\Loja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Para todo model de negócio (tabela com coluna loja_id):
 *
 * - consultas só enxergam a loja atual (LojaScope);
 * - ao criar, loja_id é preenchido com a loja atual (sem loja: exceção);
 * - um registro não pode ser movido para outra loja.
 *
 * Não coloque loja_id no fillable. Para tarefas administrativas que precisam
 * ver todas as lojas, use Model::withoutGlobalScope(LojaScope::class) de forma explícita.
 *
 * @mixin Model
 */
trait BelongsToLoja
{
    public static function bootBelongsToLoja(): void
    {
        static::addGlobalScope(new LojaScope);

        static::creating(function (Model $model) {
            $current = app(Tenancy::class)->idOrFail();

            if ($model->getAttribute('loja_id') === null) {
                $model->setAttribute('loja_id', $current);
            } elseif ((int) $model->getAttribute('loja_id') !== $current) {
                throw new CrossLojaWriteException;
            }
        });

        static::updating(function (Model $model) {
            if ($model->isDirty('loja_id')) {
                throw new CrossLojaWriteException('Um registro não pode mudar de loja.');
            }
        });
    }

    /**
     * @return BelongsTo<Loja, $this>
     */
    public function loja(): BelongsTo
    {
        return $this->belongsTo(Loja::class);
    }
}
