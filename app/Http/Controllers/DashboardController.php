<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Movimiento;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        // PRODUCTOS

        $empresaId = auth()->user()->empresa_id;

        $totalProductos = Producto::where('empresa_id', $empresaId)->count();

        $productosActivos = Producto::where('empresa_id', $empresaId)
            ->where('activo', true)
            ->count();

        $stockBajo = Producto::where('empresa_id', $empresaId)
            ->whereColumn('cantidad', '<=', 'stock_minimo')
            ->count();


        // CATEGORÍAS

        $totalCategorias = Categoria::where('empresa_id', $empresaId)->count();

        // MOVIMIENTOS

        $totalEntradas = Movimiento::where('empresa_id', $empresaId)
            ->where('tipo', 'entrada')
            ->sum('cantidad');

        $totalSalidas = Movimiento::where('empresa_id', $empresaId)
            ->where('tipo', 'salida')
            ->sum('cantidad');

        $movimientosRecientes = Movimiento::with(['producto'])
            ->where('empresa_id', $empresaId)
            ->latest()
            ->take(5)
            ->get();

        // USUARIOS

        $totalUsuarios = User::where('empresa_id', $empresaId)->count();

        // ÚLTIMOS PRODUCTOS

        $ultimosProductos = Producto::where('empresa_id', $empresaId)
            ->latest()
            ->take(5)
            ->get();

        // GRÁFICA INVENTARIO MENSUAL

        $inventoryTrend = Movimiento::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mes"),
            DB::raw("SUM(cantidad) as valor")
        )
            ->where('tipo', 'entrada')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // GRÁFICA MOVIMIENTOS SEMANALES

        $movementChart = Movimiento::select(
            DB::raw("DAYOFWEEK(created_at) as dia_num"),
            DB::raw("DAYNAME(created_at) as dia"),
            DB::raw("
        SUM(CASE WHEN tipo = 'entrada' THEN cantidad ELSE 0 END) as entradas
    "),
            DB::raw("
        SUM(CASE WHEN tipo = 'salida' THEN cantidad ELSE 0 END) as salidas
    ")
        )
            ->groupBy('dia_num', 'dia')
            ->orderBy('dia_num')
            ->get();

        return response()->json([

            'productos' => [
                'total' => $totalProductos,
                'activos' => $productosActivos,
                'stock_bajo' => $stockBajo

            ],
            'categorias' => [
                'total' => $totalCategorias
            ],

            'movimientos' => [
                'entradas' => $totalEntradas,
                'salidas' => $totalSalidas,
                'recientes' => $movimientosRecientes

            ],

            'usuarios' => [
                'total' => $totalUsuarios
            ],

            'ultimos_productos' => $ultimosProductos,
            'graficas' => [

                'inventoryTrend' => $inventoryTrend,
                'movementChart' => $movementChart
            ]
        ]);
    }
}
