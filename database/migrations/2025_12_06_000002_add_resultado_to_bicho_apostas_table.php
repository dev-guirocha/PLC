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
        Schema::table('bicho_apostas', function (Blueprint $table) {
            $table->string('resultado_status')->default('pendente')->after('status');
            $table->decimal('valor_ganho', 12, 2)->default(0)->after('resultado_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bicho_apostas', function (Blueprint $table) {
            $table->dropColumn(['resultado_status', 'valor_ganho']);
        });
    }
};

