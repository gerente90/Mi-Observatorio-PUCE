<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolesPorDefecto = ['Administrador', 'Gestor', 'Supervisor', 'PyME'];

        foreach ($rolesPorDefecto as $nombre) {
            Rol::firstOrCreate(
                ['nombre_rol' => $nombre], // evita duplicados
                ['descripcion' => 'Rol generado automáticamente'] // opcional
            );
        }
    }
}
