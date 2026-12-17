<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lojas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->timestamps();
        });

        // Todo usuário pertence a uma loja. As tabelas de negócio seguem o mesmo
        // padrão: $table->foreignId('loja_id')->constrained('lojas') + trait BelongsToLoja.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('loja_id')->after('id')->constrained('lojas')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('loja_id');
        });

        Schema::dropIfExists('lojas');
    }
};
