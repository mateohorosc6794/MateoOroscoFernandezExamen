<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libros = Libro::all();
        return view('libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->all();
        if ($request->hasFile('foto_portada')) {
            $datos['foto_portada'] = $request->file('foto_portada')->store('portadas','public');
        }
        Libro::create($datos);
        session()->flash('success', 'Libro registrado exitosamente.');
        return redirect()->route('admin.libros.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $libro = Libro::find($id);
        return view('admin.libros.edit', compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $libro = Libro::find($id);
        $datos = $request->all();
        if ($request->hasFile('foto_portada')) {
            $datos['foto_portada'] = $request->file('foto_portada')->store('portadas','public');
        }
        $libro->update($datos);
        session()->flash('success', 'Libro actualizado exitosamente.');
        return redirect()->route('admin.libros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Libro::find($id)->delete();
        session()->flash('success', 'Libro eliminado exitosamente.');
        return redirect()->route('admin.libros.index');
    }
}
