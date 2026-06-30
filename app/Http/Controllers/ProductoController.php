<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // 1. En el método store() agrega al principio:
public function store(Request $request)
{
    if (!$request->user()->tokenCan('crear')) {
        abort(403, 'Acceso denegado: Tu token no tiene permisos de escritura (crear).');
    }

    $data = $request->validate([
        'nombre'      => 'required|string|max:150',
        'descripcion' => 'nullable|string',
        'precio'      => 'required|numeric|min:0',
        'stock'       => 'integer|min:0',
    ]);

    $producto = Producto::create($data);
    return response()->json($producto, 201);
}

// 2. En el método update() agrega al principio:
public function update(Request $request, Producto $producto)
{
    if (!$request->user()->tokenCan('editar')) {
        abort(403, 'Acceso denegado: Tu token no tiene permisos de edición.');
    }

    $data = $request->validate([
        'nombre'      => 'sometimes|required|string|max:150',
        'descripcion' => 'nullable|string',
        'precio'      => 'sometimes|required|numeric|min:0',
        'stock'       => 'sometimes|required|integer|min:0',
    ]);

    $producto->update($data);
    return response()->json($producto, 200);
}

// 3. En el método destroy() agrega al principio:
public function destroy(Request $request, Producto $producto) 
{
    // Nota: Asegúrate de agregar el "Request $request" en los parámetros si no lo tenías
    if (!$request->user()->tokenCan('eliminar')) {
        abort(403, 'Acceso denegado: Tu token no tiene permisos de eliminación.');
    }

    $producto->delete();
    return response()->json(['mensaje' => 'Eliminado'], 200);
}
}
