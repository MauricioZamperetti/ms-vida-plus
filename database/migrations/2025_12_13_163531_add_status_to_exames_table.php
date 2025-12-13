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
        Schema::table('exames', function (Blueprint $table) {
            $table->integer('status')->default(1)->after('data_hora'); // 1 = agendado, 2 = finalizado, 3 = cancelado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exames', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
