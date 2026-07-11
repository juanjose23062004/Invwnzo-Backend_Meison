<?php

namespace App\Exports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class InventarioSheet implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithTitle,
    WithStyles,
    ShouldAutoSize,
    // WithDrawings,
    WithEvents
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
            ->get()
            ->map(function ($p) {

                $p->cantidad = $p->cantidad ?? 0;
                $p->stock_minimo = $p->stock_minimo ?? 0;
                $p->precio = $p->precio ?? 0;

                return $p;
            });
    }

    public function headings(): array
    {
        return [
            'Código',
            'Producto',
            'Categoría',
            'Precio Unitario',
            'Stock',
            'Stock Mínimo',
            'Estado',
            'Valor Total'
        ];
    }

    public function map($producto): array
    {
        $cantidad = $producto->cantidad;
        $stockMinimo = $producto->stock_minimo;
        $precio = $producto->precio;

        $cantidad = ($cantidad === null || $cantidad === '') ? 0 : (int) $cantidad;
        $stockMinimo = ($stockMinimo === null || $stockMinimo === '') ? 0 : (int) $stockMinimo;
        $precio = ($precio === null || $precio === '') ? 0 : (float) $precio;

        $estado = 'Disponible';

        if ($cantidad === 0) {
            $estado = 'Sin stock';
        } elseif ($cantidad <= $stockMinimo) {
            $estado = 'Stock bajo';
        }

        return [
            $producto->codigo ?? '0',
            $producto->nombre ?? 'Sin nombre',
            optional($producto->categoria)->nombre ?? 'Sin categoría',
            $precio ?: 0,
            $cantidad ?: 0,
            $stockMinimo ?: 0,
            $estado,
            ($precio ?: 0) * ($cantidad ?: 0),
        ];
    }

    public function title(): string
    {
        return 'Inventario';
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();

        $sheet->getStyle("A5:{$lastColumn}5")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0077B6'],
            ],
        ]);

        $sheet->getStyle("A5:{$lastColumn}{$lastRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        return [];
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;

                $sheet->insertNewRowBefore(1, 4);

                $sheet->mergeCells('C1:H1');

                $sheet->setCellValue(
                    'C1',
                    'REPORTE GENERAL DE INVENTARIO'
                );

                $sheet->mergeCells('C2:H2');

                $sheet->setCellValue(
                    'C2',
                    'Generado el ' . now()->format('d/m/Y H:i')
                );

                $sheet->getStyle('C1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18
                    ]
                ]);

                $sheet->getStyle('C2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 11
                    ]
                ]);
                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();

                // Filtros
                $sheet->setAutoFilter("A5:{$lastColumn}{$lastRow}");

                // Congelar encabezado
                $sheet->freezePane('A6');

                // Formato moneda
                $sheet->getStyle("D6:D{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('$ #,##0.00');

                $sheet->getStyle("H6:H{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('$ #,##0.00');
            }

        ];
    }
}
