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
        Schema::create('simulacros', function (Blueprint $table) {
            $table->id(); 
            // universidad relacionada, carrera relacionada
            $table->unsignedBigInteger('universidades_id');
            $table->foreign('universidades_id')->references('id')->on('universidads')->onDelete('cascade');
            $table->unsignedBigInteger('carreras_id');
            $table->foreign('carreras_id')->references('id')->on('carreras')->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('duracion_minutos')->default(60);
            $table->decimal('puntaje_total', 5, 2)->default(20.00);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacros');
    }
};
