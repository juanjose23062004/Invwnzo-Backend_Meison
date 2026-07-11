<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProductosExport implements WithMultipleSheets
{
    protected $empresaId;

    public function __construct($empresaId)
    {
        $this->empresaId = $empresaId;
    }

    public function sheets(): array
    {
        return [
            new ResumenSheet($this->empresaId),
            new InventarioSheet($this->empresaId),
            new StockBajoSheet($this->empresaId),
            new CategoriasSheet($this->empresaId),
            new MovimientosSheet($this->empresaId),
            new ValorMensualSheet($this->empresaId),
        ];
    }
}