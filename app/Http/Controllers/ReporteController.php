<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Movimiento;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Exports\ProductosExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    // REPORTE GENERAL

    public function general()
    {
        $empresaId = auth()->user()->empresa_id;

        return response()->json([

            'productos_total' => Producto::where('empresa_id', $empresaId)->count(),

            'categorias_total' => Categoria::where('empresa_id', $empresaId)->count(),

            'usuarios_total' => User::where('empresa_id', $empresaId)->count(),

            'stock_bajo' => Producto::where('empresa_id', $empresaId)
                ->whereColumn('cantidad', '<=', 'stock_minimo')
                ->count(),

            'entradas_total' => Movimiento::where('empresa_id', $empresaId)
                ->where('tipo', 'entrada')
                ->sum('cantidad'),

            'salidas_total' => Movimiento::where('empresa_id', $empresaId)
                ->where('tipo', 'salida')
                ->sum('cantidad')

        ]);
    }

    // PRODUCTOS STOCK BAJO

    public function stockBajo()
    {
        return response()->json(

            Producto::where('empresa_id', auth()->user()->empresa_id)
                ->whereColumn('cantidad', '<=', 'stock_minimo')
                ->get()

        );
    }

    // MOVIMIENTOS RECIENTES

    public function movimientos()
    {
        return response()->json(

            Movimiento::with('producto')
                ->where('empresa_id', auth()->user()->empresa_id)
                ->latest()
                ->get()

        );
    }

    // PRODUCTOS MÁS MOVIMIENTOS

    public function productosPopulares()
    {
        $empresaId = auth()->user()->empresa_id;

        return response()->json(

            Movimiento::select(
                'producto_id',
                DB::raw('COUNT(*) as total_movimientos')
            )
                ->where('empresa_id', $empresaId)
                ->with('producto')
                ->groupBy('producto_id')
                ->orderByDesc('total_movimientos')
                ->take(10)
                ->get()

        );
    }


    // EXPORTAR EXCEL

    public function exportarExcel()
    {
        $empresaId = auth()->user()->empresa_id;
        $empresa = auth()->user()->empresa;

        $nombreArchivo = 'Reporte_Inventario_' .
            str_replace(' ', '_', $empresa->nombre) .
            '_' .
            now()->format('Y-m-d') .
            '.xlsx';

        return Excel::download(
            new ProductosExport($empresaId),
            $nombreArchivo
        );
    }

    // ESTADÍSTICAS MENSUALES

    public function estadisticasMensuales()
    {
        $empresaId = auth()->user()->empresa_id;

        $meses = [
            'Ene',
            'Feb',
            'Mar',
            'Abr',
            'May',
            'Jun',
            'Jul',
            'Ago',
            'Sep',
            'Oct',
            'Nov',
            'Dic'
        ];

        $valorInventario = Producto::where('empresa_id', $empresaId)
            ->select(DB::raw('SUM(precio * cantidad) as total'))
            ->value('total') ?? 0;

        $data = [];

        foreach ($meses as $mes) {
            $data[] = [
                'mes' => $mes,
                'valor' => $valorInventario
            ];
        }

        return response()->json($data);
    }

    // MOVIMIENTOS SEMANALES

    public function movimientosSemanales()
    {
        $empresaId = auth()->user()->empresa_id;

        $dias = [
            'Lun',
            'Mar',
            'Mié',
            'Jue',
            'Vie',
            'Sáb',
            'Dom'
        ];

        $inicioSemana = now()->startOfWeek();
        $data = [];

        for ($i = 0; $i < 7; $i++) {

            $fecha = $inicioSemana->copy()->addDays($i);

            $entradas = Movimiento::where('empresa_id', $empresaId)
                ->where('tipo', 'entrada')
                ->whereDate('created_at', $fecha)
                ->sum('cantidad');

            $salidas = Movimiento::where('empresa_id', $empresaId)
                ->where('tipo', 'salida')
                ->whereDate('created_at', $fecha)
                ->sum('cantidad');

            $data[] = [
                'dia' => $dias[$i],
                'entradas' => $entradas,
                'salidas' => $salidas
            ];
        }

        return response()->json($data);
    }

    public function saludInventario()
    {
        $empresaId = auth()->user()->empresa_id;

        $enStock = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', '>', DB::raw('stock_minimo'))
            ->count();

        $stockBajo = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', '>', 0)
            ->whereColumn('cantidad', '<=', 'stock_minimo')
            ->count();

        $sinStock = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', 0)
            ->count();

        return response()->json([
            'en_stock' => $enStock,
            'stock_bajo' => $stockBajo,
            'sin_stock' => $sinStock
        ]);
    }

    // RESUMEN DE STOCK PARA ANDROID

    public function resumenStockAndroid()
    {
        $empresaId = auth()->user()->empresa_id;

        $total = Producto::where('empresa_id', $empresaId)->count();

        $stockBajo = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', '>', 0)
            ->whereColumn('cantidad', '<=', 'stock_minimo')
            ->count();

        $sinStock = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', 0)
            ->count();

        $conStock = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', '>', 'stock_minimo')
            ->count();

        return response()->json([
            'total' => $total,
            'con_stock' => $conStock,
            'stock_bajo' => $stockBajo,
            'sin_stock' => $sinStock
        ]);
    }

    // DISTRIBUCIÓN POR CATEGORÍAS

    public function categorias()
    {
        $empresaId = auth()->user()->empresa_id;

        return response()->json(

            Categoria::where('empresa_id', $empresaId)
                ->withCount('productos')
                ->get()
                ->map(function ($categoria) {
                    return [
                        'categoria' => $categoria->nombre,
                        'total' => $categoria->productos_count
                    ];
                })

        );
    }

    // DASHBOARD ANDROID
    public function dashboardAndroid()
    {
        $empresaId = auth()->user()->empresa_id;

        $productosTotal = Producto::where('empresa_id', $empresaId)->count();

        $stockBajo = Producto::where('empresa_id', $empresaId)
            ->whereColumn('cantidad', '<=', 'stock_minimo')
            ->where('cantidad', '>', 0)
            ->count();

        $sinStock = Producto::where('empresa_id', $empresaId)
            ->where('cantidad', 0)
            ->count();

        $stockNormal = $productosTotal - $stockBajo - $sinStock;

        $categoriasTotal = Categoria::where('empresa_id', $empresaId)->count();

        $entradas = Movimiento::where('empresa_id', $empresaId)
            ->where('tipo', 'entrada')
            ->sum('cantidad');

        $salidas = Movimiento::where('empresa_id', $empresaId)
            ->where('tipo', 'salida')
            ->sum('cantidad');

        $movimientos = $entradas + $salidas;

        $valorTotal = Producto::where('empresa_id', $empresaId)
            ->select(DB::raw('SUM(precio * cantidad) as total'))
            ->value('total') ?? 0;

        return response()->json([
            'productos_total' => $productosTotal,
            'categorias_total' => $categoriasTotal,
            'movimientos_total' => $movimientos,
            'valor_total' => $valorTotal,

            'stock_normal' => $stockNormal,
            'stock_bajo' => $stockBajo,
            'sin_stock' => $sinStock
        ]);
    }
}
