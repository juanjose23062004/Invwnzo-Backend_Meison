<?php

namespace App\Exports;

use App\Models\Categoria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class CategoriasSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function collection()
    {
        return Categoria::withCount('productos')
            ->where('empresa_id', $this->empresaId)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Categoría',
            'Cantidad de Productos'
        ];
    }

    public function map($categoria): array
    {
        return [
            $categoria->nombre,
            $categoria->productos_count,
        ];
    }

    public function title(): string
    {
        return 'Categorías';
    }
}