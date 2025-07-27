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
        Schema::create('noticias', function (Blueprint $table) {
            $table->id('id_noticia'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_fuente'); // CLAVE FORANEA
            $table->string('titulo', 255)->nullable(false); 
            $table->text('descripcion')->nullable(); 
            $table->string('url', 255)->nullable(false); 
            $table->timestamp('fecha_publicacion')->nullable(false); 
            $table->unsignedBigInteger('id_sector')->nullable();
            $table->jsonb('datos_extra')->nullable(); 

            // Definición de la clave foránea
            $table->foreign('id_fuente')->references('id_fuente')->on('fuentes')->onDelete('cascade');

            $table->foreign('id_sector')->references('id_sector')->on('sectores')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
}; 
