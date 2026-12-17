<?php

namespace App\Models;

use Database\Factories\LojaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A loja (assistência técnica) é o tenant: todos os dados de negócio pertencem a uma.
 */
#[Fillable(['nome'])]
class Loja extends Model
{
    /** @use HasFactory<LojaFactory> */
    use HasFactory;

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
