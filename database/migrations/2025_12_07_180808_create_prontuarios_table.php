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
        Schema::create('prontuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained()->onDelete('cascade');
            $table->foreignId('consulta_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('profissional_id')->constrained('profissionais')->onDelete('cascade');
            $table->text('queixa_principal')->nullable();
            $table->text('historia_doenca_atual')->nullable();
            $table->text('exame_fisico')->nullable();
            $table->text('hipotese_diagnostica')->nullable();
            $table->text('conduta')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prontuarios');
    }
};
