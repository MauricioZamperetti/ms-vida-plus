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
        Schema::create('profissional_especializacao', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profissional_id');
            $table->unsignedBigInteger('especializacao_id');
            $table->timestamps();

            $table->foreign('profissional_id')->references('id')->on('profissionais')->onDelete('cascade');
            $table->foreign('especializacao_id')->references('id')->on('especializacoes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profissional_especializacao');
    }
};
