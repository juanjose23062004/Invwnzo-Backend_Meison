<?php

namespace App\Exports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class StockBajoSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function collection()
    {
        return Producto::with('categoria')
            ->where('empresa_id', $this->empresaId)
            ->whereColumn('cantidad', '<=', 'stock_minimo')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Código',
            'Producto',
            'Categoría',
            'Stock Actual',
            'Stock Mínimo',
            'Estado'
        ];
    }

    public function map($producto): array
    {
        return [
            $producto->codigo,
            $producto->nombre,
            optional($producto->categoria)->nombre ?? 'Sin categoría',
            $producto->cantidad,
            $producto->stock_minimo,
            $producto->cantidad == 0 ? 'Sin stock' : 'Stock bajo',
        ];
    }

    public function title(): string
    {
        return 'Stock Bajo';
    }
}