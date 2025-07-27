<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('informacion_entorno', function (Blueprint $table) {
            $table->id('id_info'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_usuario'); // CLAVE FORANEA
            $table->string('tipo', 50)->nullable(false); 
            $table->text('descripcion')->nullable(); 
            $table->timestamp('fecha_registro')->useCurrent(); 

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
        Schema::dropIfExists('informacion_entorno');
    }
};
