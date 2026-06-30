<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    // GET /api/categorias
    public function index()
    {
        return response()->json(Categoria::all(), 200);
    }

    // POST /api/categorias
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|unique:categorias|max:100',
        ]);

        // Generamos automáticamente el slug a partir del nombre
        $data['slug'] = Str::slug($request->nombre);

        $categoria = Categoria::create($data);
        return response()->json($categoria, 201);
    }

    // GET /api/categorias/{categoria}
    public function show(Categoria $categoria)
    {
        return response()->json($categoria, 200);
    }

    // PUT/PATCH /api/categorias/{categoria}
    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre,' . $categoria->id,
        ]);

        $data['slug'] = Str::slug($request->nombre);

        $categoria->update($data);
        return response()->json($categoria, 200);
    }

    // DELETE /api/categorias/{categoria}
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return response()->json(['mensaje' => 'Categoría eliminada con éxito'], 200);
    }
}