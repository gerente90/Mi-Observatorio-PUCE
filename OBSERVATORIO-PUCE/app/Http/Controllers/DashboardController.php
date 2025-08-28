<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Datos de ejemplo (sin modelo ni base de datos todavía)
        $noticias = [
            [
                'titulo' => 'PYMES acceden a nuevos créditos',
                'contenido' => 'El gobierno anunció nuevas líneas de crédito para PYMES con tasas preferenciales.',
                'fecha' => '2025-08-20',
                'fuente' => 'Ministerio de Producción',
            ],
            [
                'titulo' => 'Innovación tecnológica en MiPymes',
                'contenido' => 'Se implementan plataformas digitales para fortalecer la competitividad de las MiPymes.',
                'fecha' => '2025-08-22',
                'fuente' => 'El Comercio',
            ],
            [
                'titulo' => 'Reformas legales para emprendedores',
                'contenido' => 'Se aprueban reformas que facilitan la creación de nuevas empresas.',
                'fecha' => '2025-08-25',
                'fuente' => 'Asamblea Nacional',
            ],
        ];

        return view('dashboard.dashboard', compact('noticias'));
    }
}
