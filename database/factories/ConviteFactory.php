<?php

namespace Database\Factories;

use App\Enums\Papel;
use App\Models\Convite;
use App\Models\Loja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Crie sempre dentro de uma loja: Tenancy::run($loja, fn () => Convite::factory()->create()),
 * ou passe loja_id explicitamente com forLoja().
 *
 * @extends Factory<Convite>
 */
class ConviteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'papel' => Papel::Tecnico,
            'token_hash' => Convite::hashToken(fake()->unique()->sha256()),
            'expira_em' => now()->addDays(Convite::VALIDADE_EM_DIAS),
        ];
    }

    public function forLoja(Loja $loja): static
    {
        return $this->state(['loja_id' => $loja->getKey()]);
    }

    public function expirado(): static
    {
        return $this->state(['expira_em' => now()->subMinute()]);
    }
}
