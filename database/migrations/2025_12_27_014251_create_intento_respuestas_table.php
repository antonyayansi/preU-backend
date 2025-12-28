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
        Schema::create('intento_respuestas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('intento_examens_id');
            $table->foreign('intento_examens_id')->references('id')->on('intento_examens')->onDelete('cascade');
            $table->unsignedBigInteger('preguntas_id');
            $table->foreign('preguntas_id')->references('id')->on('preguntas')->onDelete('cascade');
            $table->unsignedBigInteger('pregunta_opcions_id')->nullable();
            $table->foreign('pregunta_opcions_id')->references('id')->on('pregunta_opcions')->onDelete('set null');
            $table->boolean('es_correcta')->default(false);
            $table->jsonb('orden_opciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intento_respuestas');
    }
};
