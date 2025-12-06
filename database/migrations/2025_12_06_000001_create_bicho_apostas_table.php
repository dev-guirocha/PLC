<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            throw new \RuntimeException("A tabela 'users' não existe. Rode as migrations padrão antes desta (2014_10_12_000000_create_users_table).");
        }

        Schema::create('bicho_apostas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('origem');
            $table->string('tipo_sorteio');
            $table->string('tipo_aposta');
            $table->string('premio');
            $table->string('horario')->nullable();
            $table->json('numeros');
            $table->string('tipo_valor');
            $table->decimal('valor', 12, 2);
            $table->decimal('valor_por_numero', 12, 2);
            $table->decimal('valor_total', 12, 2);
            $table->string('status')->default('pago');
            $table->string('comprovante_code')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bicho_apostas');
    }
};

