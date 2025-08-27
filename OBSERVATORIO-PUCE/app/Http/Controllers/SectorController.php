<?php

namespace App\Http\Controllers;
use App\Models\Sector;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sectores = Sector::all();
        return view('sectores.index', compact('sectores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sectores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_sector' => 'required|unique:sectores|max:100',
            'descripcion_sector' => 'nullable|string'
        ]);

        Sector::create($request->all());
        return redirect()->route('sectores.index')->with('success', 'Se creo el sector de forma correcta');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sector $sector)
    {
        return view('sectores.show', compact('sector'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sector $sector)
    {
        return view('sectores.edit', compact('sector'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sector $sector)
    {
        $request->validate([
            'nombre_sector' => 'required|max:100|unique:sectores,nombre_sector,' . $sector->id_sector . ',id_sector',
            'descripcion_sector' => 'nullable'
        ]);
        $sector->update($request->all());
        return redirect()->route('sectores.index')->with('success', 'Se actualizo el sector de forma correcta');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sector $sector)
    {
        $sector->delete();
        return redirect()->route('sectores.index')->with('success', 'Se elimino el sector de forma correcta');
    }


}
