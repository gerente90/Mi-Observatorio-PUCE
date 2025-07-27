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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario'); // CLAVE PRIMARIA INCREMENTAL
            $table->string('nombre_empresa', 150)->nullable(false);
            $table->string('correo', 255)->unique()->nullable(false);
            $table->string('contrasena_hash', 255)->nullable(false);
            $table->unsignedBigInteger('id_rol'); // CLAVE FORANEA (unsignedBigInteger para coincidir con id() de Roles)
            $table->unsignedBigInteger('id_sector')->nullable();
            $table->timestamp('fecha_registro')->useCurrent(); // FECHA NO NULO, con valor por defecto la fecha actual
            $table->jsonb('configuracion')->nullable(false);
            $table->timestamp('ultima_actividad')->useCurrent();
            $table->boolean('estado_verificacion_correo')->default(false);

            // Definición de la clave foránea
            $table->foreign('id_rol')->references('id_rol')->on('roles')->onDelete('restrict');

            $table->foreign('id_sector')->references('id_sector')->on('sectores')->onDelete('set null'); 

            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
