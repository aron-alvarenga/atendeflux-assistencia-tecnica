<?php

namespace Tests\Support;

use App\Tenancy\BelongsToLoja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Model de negócio fictício, só para testar o isolamento entre lojas.
 */
class TenantItem extends Model
{
    use BelongsToLoja;

    protected $table = 'tenant_items';

    protected $fillable = ['nome', 'codigo'];

    public static function createTable(): void
    {
        Schema::create('tenant_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loja_id')->constrained('lojas');
            $table->string('nome');
            $table->string('codigo')->nullable();
            $table->timestamps();
        });
    }
}
