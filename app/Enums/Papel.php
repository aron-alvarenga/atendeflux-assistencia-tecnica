<?php

namespace App\Enums;

/**
 * Papel do usuário dentro da loja.
 *
 * - Admin: tudo, inclusive equipe, configurações da loja e plano.
 * - Técnico: o dia a dia (clientes, aparelhos, OS, estoque), sem administração.
 */
enum Papel: string
{
    case Admin = 'admin';
    case Tecnico = 'tecnico';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Tecnico => 'Técnico',
        };
    }

    /**
     * Variante do <x-badge>.
     */
    public function badge(): string
    {
        return match ($this) {
            self::Admin => 'info',
            self::Tecnico => 'neutral',
        };
    }

    /**
     * @return array<string, string> [valor => rótulo], para <x-select>.
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $papel) => [$papel->value => $papel->label()])->all();
    }
}
