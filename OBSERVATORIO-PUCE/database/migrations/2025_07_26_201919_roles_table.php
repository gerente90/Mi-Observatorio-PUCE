<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration {
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_rol'); // CLAVE PRIMARIA INCREMENTAL
            $table->string('nombre_rol', 50)->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
        //creacion de restriccion en nombre_rol
        DB::statement("ALTER TABLE roles ADD CONSTRAINT chk_nombre_rol CHECK (nombre_rol IN ('Administrador', 'Gestor', 'Supervisor', 'PyME'))");

    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE roles DROP CONSTRAINT IF EXISTS chk_nombre_rol");
        Schema::dropIfExists('roles');
    }
};
