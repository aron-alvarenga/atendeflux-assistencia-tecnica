<?php

namespace App\Tenancy;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

/**
 * Regras de validação restritas à loja atual. Use sempre estas no lugar de
 * Rule::exists()/Rule::unique() (ou 'exists:'/'unique:') em tabelas com loja_id:
 * as regras padrão consultam o banco direto e ignoram o escopo do Eloquent.
 *
 *   'cliente_id' => ['required', LojaRule::exists('clientes')],
 *   'cpf' => [LojaRule::unique('clientes', 'cpf')->ignore($cliente)],
 */
class LojaRule
{
    public static function exists(string $table, string $column = 'id'): Exists
    {
        return Rule::exists($table, $column)->where('loja_id', self::lojaId());
    }

    public static function unique(string $table, string $column = 'NULL'): Unique
    {
        return Rule::unique($table, $column)->where('loja_id', self::lojaId());
    }

    private static function lojaId(): int
    {
        return app(Tenancy::class)->idOrFail();
    }
}
