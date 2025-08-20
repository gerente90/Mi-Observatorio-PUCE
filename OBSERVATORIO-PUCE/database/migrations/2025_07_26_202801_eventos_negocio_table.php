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
        Schema::create('eventos_negocio', function (Blueprint $table) {
            $table->id('id_evento'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_usuario'); // CLAVE FORANEA
            $table->string('titulo', 255)->nullable(false); 
            $table->text('descripcion')->nullable(); 
            $table->unsignedBigInteger('id_sector')->nullable();
            $table->timestamp('fecha')->nullable(); 

            // Definición de la clave foránea
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');

            $table->foreign('id_sector')->references('id_sector')->on('sectores')->onDelete('set null');


            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_negocio');
    }
};
