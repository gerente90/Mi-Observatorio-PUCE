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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id('id_notificacion'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_usuario'); // CLAVE FORANEA
            $table->string('tipo', 50)->nullable(false); 
            $table->text('mensaje')->nullable(false); 
            $table->string('enlace', 255)->nullable(); 
            $table->string('estado', 20)->nullable(false); 
            $table->timestamp('fecha_envio')->useCurrent(); 

            // Definición de la clave foránea
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};
