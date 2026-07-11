<?php

namespace App\Exports;

use App\Models\Movimiento;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ValorMensualSheet implements FromArray, WithHeadings, WithTitle
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function headings(): array
    {
        return [
            'Mes',
            'Entradas',
            'Salidas'
        ];
    }

    public function array(): array
    {
        $movimientos = Movimiento::where('empresa_id', $this->empresaId)
            ->selectRaw("
                DATE_FORMAT(created_at,'%Y-%m') as mes,
                SUM(CASE WHEN tipo='entrada' THEN cantidad ELSE 0 END) as entradas,
                SUM(CASE WHEN tipo='salida' THEN cantidad ELSE 0 END) as salidas
            ")
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return $movimientos->map(function ($m) {
            return [
                $m->mes,
                $m->entradas,
                $m->salidas,
            ];
        })->toArray();
    }

    public function title(): string
    {
        return 'Valor Mensual';
    }
}