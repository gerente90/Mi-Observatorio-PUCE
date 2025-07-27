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
        Schema::create('fuentes', function (Blueprint $table) {
            $table->id('id_fuente'); // CLAVE PRIMARIA INCREMENTAL
            $table->string('nombre', 150)->nullable(false); 
            $table->string('url', 255)->nullable(false); 
            $table->string('tipo_fuente', 100)->nullable(false); 
            $table->boolean('licencia')->default(false); 
            $table->boolean('estado_activo')->default(true); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuentes');
    }
}; 
