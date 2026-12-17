<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // App\Enums\Papel: admin | tecnico
            $table->string('papel', 20)->default('tecnico')->after('loja_id');
        });

        Schema::create('convites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loja_id')->constrained('lojas')->cascadeOnDelete();
            $table->foreignId('convidado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->string('email');
            $table->string('papel', 20);
            // Só o hash (sha256) do token fica no banco; o token vai apenas no e-mail.
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expira_em');
            $table->timestamps();

            $table->unique(['loja_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('convites');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('papel');
        });
    }
};
