<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sector;

class SectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sectoresPorDefecto = [
            'ACUACULTURA',
            'AGROINDUSTRIA',
            'ALIMENTOS PROCESADOS',
            'ARTESANÍAS',
            'AUTOMOTRIZ',
            // Agrega aquí todos los sectores que aparecen en tu formulario
        ];

        foreach ($sectoresPorDefecto as $nombre) {
            Sector::firstOrCreate(
                ['nombre_sector' => $nombre],
                ['descripcion_sector' => 'Sector generado automáticamente']
            );
        }
    }
}
