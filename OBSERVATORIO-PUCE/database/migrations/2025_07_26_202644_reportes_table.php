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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id('id_reporte'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_analista')->nullable();
            $table->string('titulo', 255)->nullable(false);
            $table->text('contenido')->nullable(); // TEXTO (puede ser nulo)
            $table->string('estado', 20)->nullable(false); 
            $table->timestamp('fecha_generacion')->useCurrent(); 
            $table->string('archivo_pdf', 255)->nullable();
            $table->jsonb('observaciones')->nullable(); 

            $table->foreign('id_analista')->references('id_usuario')->on('usuarios')->onDelete('set null'); // 'set null' si se borra el analista, el reporte queda con id_analista nulo

            $table->timestamps();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
