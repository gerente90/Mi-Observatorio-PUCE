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
        Schema::create('formularios', function (Blueprint $table) {
            $table->id('id_formulario'); // CLAVE PRIMARIA INCREMENTAL
            $table->unsignedBigInteger('id_usuario'); // CLAVE FORANEA
            $table->string('nombre_campo', 100)->nullable(false);
            $table->string('tipo_dato', 50)->nullable(false);
            $table->string('valor_actual', 255)->nullable(false);
            $table->string('valor_limite', 255)->nullable(false);
            $table->boolean('alerta_activada')->default(false); 
            $table->string('nivel_alerta', 20)->nullable(false); 
            // Definición de la clave foránea
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade'); // 'cascade' si al borrar un usuario, se borran sus formularios

            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formularios');
    }
};
