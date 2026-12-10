<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'precio_min' => ['nullable', 'numeric', 'min:0'],
            'precio_max' => array_filter(['nullable', 'numeric', 'min:0', $request->filled('precio_min') ? 'gte:precio_min' : null]),
            'stock_min' => ['nullable', 'integer', 'min:0'],
            'stock_max' => array_filter(['nullable', 'integer', 'min:0', $request->filled('stock_min') ? 'gte:stock_min' : null]),
            'ordenar' => ['nullable', Rule::in(['id', 'codigo', 'nombre', 'precio', 'stock', 'created_at'])],
            'direccion' => ['nullable', Rule::in(['asc', 'desc'])],
            'por_pagina' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $consulta = Producto::query();

        if (!empty($filtros['buscar'])) {
            $texto = $filtros['buscar'];
            $consulta->where(function ($q) use ($texto) {
                $q->where('codigo', 'like', "%{$texto}%")
                  ->orWhere('nombre', 'like', "%{$texto}%");
            });
        }

  
        if (isset($filtros['precio_min'])) {
            $consulta->where('precio', '>=', $filtros['precio_min']);
        }
        if (isset($filtros['precio_max'])) {
            $consulta->where('precio', '<=', $filtros['precio_max']);
        }
        if (isset($filtros['stock_min'])) {
            $consulta->where('stock', '>=', $filtros['stock_min']);
        }
        if (isset($filtros['stock_max'])) {
            $consulta->where('stock', '<=', $filtros['stock_max']);
        }


        $consulta->orderBy($filtros['ordenar'] ?? 'id', $filtros['direccion'] ?? 'asc');

    
        $productos = $consulta->paginate($filtros['por_pagina'] ?? 10)->withQueryString();

        return response()->json($productos, 200);
    }

    public function show(int $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json($producto, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:productos,codigo'],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $producto = new Producto();
        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto->save();

        return response()->json($producto, 201);
    }

    public function update(Request $request, int $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:20', Rule::unique('productos', 'codigo')->ignore($producto->id)],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto->save();

        return response()->json($producto, 200);
    }

    public function destroy(int $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return response()->json(['message' => 'Producto eliminado correctamente.'], 200);
    }
}
