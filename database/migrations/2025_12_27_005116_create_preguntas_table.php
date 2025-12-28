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
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cursos_id');
            $table->foreign('cursos_id')->references('id')->on('cursos')->onDelete('cascade');
            $table->unsignedBigInteger('curso_temas_id');
            $table->foreign('curso_temas_id')->references('id')->on('curso_temas')->onDelete('cascade');
            $table->unsignedBigInteger('curso_sub_temas_id');
            $table->foreign('curso_sub_temas_id')->references('id')->on('curso_sub_temas')->onDelete('cascade');
            $table->string('tipo_enunciado')->default('texto');
            $table->text('enunciado');
            $table->text('explicacion_basica')->nullable();
            $table->text('explicacion_premium')->nullable();
            $table->string('dificultad')->default('facil');
            $table->string('fuente')->nullable();
            $table->unsignedBigInteger('users_id')->nullable();
            $table->foreign('users_id')->references('id')->on('users')->onDelete('set null');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
};
