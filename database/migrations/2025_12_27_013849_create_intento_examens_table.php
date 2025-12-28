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
        Schema::create('intento_examens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('users_id');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('simulacros_id');
            $table->foreign('simulacros_id')->references('id')->on('simulacros')->onDelete('cascade');
            $table->datetime('iniciado_en')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('finalizado_en')->nullable();
            $table->float('puntaje_obtenido')->default(0);
            $table->integer('correctas')->default(0);
            $table->integer('incorrectas')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intento_examens');
    }
};
