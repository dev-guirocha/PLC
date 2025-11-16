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
        Schema::create('bicho_resultados', function (Blueprint $table) {
            $table->id();
            $table->date('data_resultado');
            $table->time('hora_resultado');
            $table->string('tipo_sorteio')->nullable(); // PPT, PTM, PT, PTV, PTN, FEDERAL, CORUJA
            
            // Resultado 1º
            $table->integer('resultado_1_lugar')->default(1);
            $table->string('resultado_1_numero', 20);
            $table->string('resultado_1_animal', 50);
            
            // Resultado 2º
            $table->integer('resultado_2_lugar')->default(2);
            $table->string('resultado_2_numero', 20);
            $table->string('resultado_2_animal', 50);
            
            // Resultado 3º
            $table->integer('resultado_3_lugar')->default(3);
            $table->string('resultado_3_numero', 20);
            $table->string('resultado_3_animal', 50);
            
            // Resultado 4º
            $table->integer('resultado_4_lugar')->default(4);
            $table->string('resultado_4_numero', 20);
            $table->string('resultado_4_animal', 50);
            
            // Resultado 5º
            $table->integer('resultado_5_lugar')->default(5);
            $table->string('resultado_5_numero', 20);
            $table->string('resultado_5_animal', 50);
            
            // Resultado 6º
            $table->integer('resultado_6_lugar')->default(6);
            $table->string('resultado_6_numero', 20);
            $table->string('resultado_6_animal', 50);
            
            // Resultado 7º
            $table->integer('resultado_7_lugar')->default(7);
            $table->string('resultado_7_numero', 20);
            $table->string('resultado_7_animal', 50);
            
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index('data_resultado', 'idx_bicho_data');
            $table->index('hora_resultado', 'idx_bicho_hora');
            $table->index(['data_resultado', 'hora_resultado', 'tipo_sorteio'], 'idx_bicho_data_hora_tipo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bicho_resultados');
    }
};
