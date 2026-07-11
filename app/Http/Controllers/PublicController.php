<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class PublicController extends Controller
{
    public function estadisticas()
    {
        $productos = Producto::where('activo', 1)->get();

        $total = $productos->count();

        $bajo = $productos->filter(function ($p) {
            return $p->cantidad <= $p->stock_minimo;
        })->count();

        $valor = $productos->sum(function ($p) {
            return $p->precio * $p->cantidad;
        });

        return response()->json([
            'total' => $total,
            'bajo' => $bajo,
            'valor' => $valor,
            'movimientos' => 0
        ]);
    }
}