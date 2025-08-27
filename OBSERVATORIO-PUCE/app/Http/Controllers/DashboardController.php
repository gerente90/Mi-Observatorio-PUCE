<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Formulario;
use App\Models\Noticia;
use App\Models\EventoNegocio;
use App\Models\Competidor;
use App\Models\Sector;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function kpis()
    {
        $sectores = Sector::pluck('nombre_sector', 'id_sector')->toArray();
        return view('dashboard.kpis', compact('sectores'));
    }

    // Devuelve datos filtrados en JSON
    public function kpisData(Request $request)
    {
        $sector_id = $request->sector_id;
        $fecha_inicio = $request->fecha_inicio;
        $fecha_fin = $request->fecha_fin;

        $usuariosQuery = Usuario::query();
        // $formulariosQuery = Formulario::query();
        // $noticiasQuery = Noticia::query();
        // $eventosQuery = EventoNegocio::query();
        // $competidoresQuery = Competidor::query();

        if($sector_id){
            $usuariosQuery->where('id_sector', $sector_id);
            // $formulariosQuery->whereHas('usuario', fn($q) => $q->where('id_sector', $sector_id));
            // $noticiasQuery->where('id_sector', $sector_id);
            // $eventosQuery->where('id_sector', $sector_id);
            // $competidoresQuery->where('id_sector', $sector_id);
        }

        if($fecha_inicio && $fecha_fin){
            $usuariosQuery->whereBetween('fecha_registro', [$fecha_inicio, $fecha_fin]);
            // $formulariosQuery->whereBetween('created_at', [$fecha_inicio, $fecha_fin]);
            // $noticiasQuery->whereBetween('fecha_publicacion', [$fecha_inicio, $fecha_fin]);
            // $eventosQuery->whereBetween('fecha', [$fecha_inicio, $fecha_fin]);
            // $competidoresQuery->whereBetween('created_at', [$fecha_inicio, $fecha_fin]);
        }

        // Clientes por mes
        $clientesPorMes = $usuariosQuery
            ->select(DB::raw("TO_CHAR(fecha_registro, 'Month') as mes"), DB::raw('COUNT(*) as total'))
            ->groupBy('mes')
            ->orderByRaw("MIN(fecha_registro)")
            ->pluck('total','mes');

        // Ratio de formularios con alerta
        // $totalFormularios = $formulariosQuery->count();
        // $alertaActivada = $formulariosQuery->where('alerta_activada', true)->count();
        // $noAlerta = $totalFormularios - $alertaActivada;
        // $balanceRatio = $totalFormularios > 0 ? [
        //     'Alerta Activada' => round(($alertaActivada / $totalFormularios) * 100,2),
        //     'No Activada' => round(($noAlerta / $totalFormularios) * 100,2)
        // ] : ['Alerta Activada' => 0, 'No Activada' => 0];

        // Noticias por sector
        $sectores = Sector::pluck('nombre_sector', 'id_sector')->toArray();
        // $noticiasPorSector = $noticiasQuery->select('id_sector', DB::raw('COUNT(*) as total'))
            // ->groupBy('id_sector')
            // ->pluck('total','id_sector')->toArray();
        foreach($sectores as $id => $nombre){ if(!isset($noticiasPorSector[$id])) $noticiasPorSector[$id] = 0; }

        // Eventos por sector
        // $eventosPorSector = $eventosQuery->select('id_sector', DB::raw('COUNT(*) as total'))
            // ->groupBy('id_sector')
            // ->pluck('total','id_sector')->toArray();
        foreach($sectores as $id => $nombre){ if(!isset($eventosPorSector[$id])) $eventosPorSector[$id] = 0; }

        // Competidores por sector
        // $competidoresPorSector = $competidoresQuery->select('id_sector', DB::raw('COUNT(*) as total'))
        //     ->groupBy('id_sector')
        //     ->pluck('total','id_sector')->toArray();
        foreach($sectores as $id => $nombre){ if(!isset($competidoresPorSector[$id])) $competidoresPorSector[$id] = 0; }

        return response()->json([
            'clientesPorMes' => $clientesPorMes,
            // 'balanceRatio' => $balanceRatio,
            'sectores' => array_values($sectores),
            'noticiasPorSector' => array_values($noticiasPorSector),
            'eventosPorSector' => array_values($eventosPorSector),
            'competidoresPorSector' => array_values($competidoresPorSector)
        ]);
    }
}
