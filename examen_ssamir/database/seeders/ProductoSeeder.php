<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['codigo' => 'P-001', 'nombre' => 'Laptop Lenovo IdeaPad 3', 'precio' => 15999.00, 'stock' => 10],
            ['codigo' => 'P-002', 'nombre' => 'Mouse inalámbrico Logitech M185', 'precio' => 349.50, 'stock' => 50],
            ['codigo' => 'P-003', 'nombre' => 'Teclado mecánico Redragon Kumara', 'precio' => 1199.00, 'stock' => 25],
            ['codigo' => 'P-004', 'nombre' => 'Monitor Samsung 24"', 'precio' => 3899.99, 'stock' => 15],
            ['codigo' => 'P-005', 'nombre' => 'Memoria USB Kingston 64GB', 'precio' => 225.00, 'stock' => 100],
            ['codigo' => 'P-006', 'nombre' => 'Disco SSD Kingston 480GB', 'precio' => 899.00, 'stock' => 30],
            ['codigo' => 'P-007', 'nombre' => 'Audífonos JBL Tune 510BT', 'precio' => 1450.00, 'stock' => 20],
            ['codigo' => 'P-008', 'nombre' => 'Impresora Epson L3250', 'precio' => 5299.00, 'stock' => 8],
            ['codigo' => 'P-009', 'nombre' => 'Cámara web Logitech C920', 'precio' => 1750.00, 'stock' => 12],
            ['codigo' => 'P-010', 'nombre' => 'Router TP-Link Archer C6', 'precio' => 1099.00, 'stock' => 18],
        ];

        foreach ($productos as $datos) {
            $producto = Producto::where('codigo', $datos['codigo'])->first() ?? new Producto();
            $producto->codigo = $datos['codigo'];
            $producto->nombre = $datos['nombre'];
            $producto->precio = $datos['precio'];
            $producto->stock = $datos['stock'];
            $producto->save();
        }
    }
}
