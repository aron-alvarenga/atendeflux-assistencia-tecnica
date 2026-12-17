<?php

namespace App\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Restringe as consultas à loja atual. Sem loja atual, não retorna nada (fail-closed).
 */
class LojaScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $lojaId = app(Tenancy::class)->id();
        $column = $model->qualifyColumn('loja_id');

        if ($lojaId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($column, $lojaId);
    }
}
