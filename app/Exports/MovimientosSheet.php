<?php

namespace App\Exports;

use App\Models\Movimiento;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class MovimientosSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function collection()
    {
        return Movimiento::with('producto')
            ->where('empresa_id', $this->empresaId)
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Producto',
            'Tipo',
            'Cantidad',
            'Usuario',
            'Observación'
        ];
    }

    public function map($movimiento): array
    {
        return [
            $movimiento->created_at->format('d/m/Y H:i'),
            optional($movimiento->producto)->nombre,
            ucfirst($movimiento->tipo),
            $movimiento->cantidad,
            '-',
            $movimiento->observacion,
        ];
    }

    public function title(): string
    {
        return 'Movimientos';
    }
}
