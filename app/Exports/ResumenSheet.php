<?php

namespace App\Exports;

use App\Models\Categoria;
use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class ResumenSheet implements FromArray, WithTitle
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function array(): array
    {
        $productos = Producto::where('empresa_id', $this->empresaId)->get();

        $totalProductos = $productos->count();

        $stockBajo = $productos->filter(function ($producto) {
            return $producto->cantidad <= $producto->stock_minimo;
        })->count();

        $totalCategorias = Categoria::where(
            'empresa_id',
            $this->empresaId
        )->count();

        $valorTotal = $productos->sum(function ($producto) {
            return $producto->precio * $producto->cantidad;
        });

        return [
            ['REPORTE GENERAL DE INVENTARIO'],
            [],
            ['Fecha', now()->format('d/m/Y H:i')],
            [],
            ['Indicador', 'Valor'],
            ['Total Productos', $totalProductos],
            ['Categorías', $totalCategorias],
            ['Productos con Stock Bajo', $stockBajo],
            ['Valor Total del Inventario', $valorTotal],
        ];
    }

    public function title(): string
    {
        return 'Resumen';
    }
}