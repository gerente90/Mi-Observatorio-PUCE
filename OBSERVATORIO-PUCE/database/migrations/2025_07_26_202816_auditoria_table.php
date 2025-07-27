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
        Schema::create('auditoria', function (Blueprint $table) {
            $table->id('id_auditoria'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_usuario')->nullable(); // CLAVE FORANEA 
            $table->string('accion', 100)->nullable(false); 
            $table->string('tabla_afectada', 100)->nullable(false); 
            $table->jsonb('detalles')->nullable(); 
            $table->timestamp('fecha_hora')->useCurrent(); 

            // Definición de la clave foránea (puede ser nula)
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('set null');

            $table->timestamps();
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria');
    }
};
