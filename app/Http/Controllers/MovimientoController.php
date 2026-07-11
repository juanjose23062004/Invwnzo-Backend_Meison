<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\Auditable;
use App\Notifications\MovimientoNotification;
use App\Models\User;

class MovimientoController extends Controller
{
    use Auditable;

    public function index()
    {
        return response()->json(
            Movimiento::with(['producto', 'producto.categoria', 'user'])
                ->where('empresa_id', auth()->user()->empresa_id)
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo'        => 'required|in:entrada,salida',
            'cantidad'    => 'required|integer|min:1',
            'observacion' => 'nullable',
        ]);

        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        if (!$user->empresa_id) {
            return response()->json(['message' => 'Usuario sin empresa asignada'], 403);
        }

        $producto = Producto::where('empresa_id', $user->empresa_id)
            ->find($request->producto_id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        if ($request->tipo === 'salida' && $producto->cantidad < $request->cantidad) {
            return response()->json(['message' => 'Stock insuficiente'], 400);
        }

        // Guardar estado anterior
        $estadoAnterior = $this->estadoStock($producto->cantidad, $producto->stock_minimo);

        // Actualizar stock 

        if ($request->tipo === 'entrada') {
            $producto->cantidad += $request->cantidad;
        } else {
            $producto->cantidad -= $request->cantidad;
        }
        $producto->save();

        // si ya NO está en estado bajo o sin stock

        $estadoActual = $this->estadoStock($producto->cantidad, $producto->stock_minimo);

        if ($estadoActual === 'normal') {

            $usuarios = User::where('empresa_id', $user->empresa_id)->get();

            foreach ($usuarios as $usuario) {

                $usuario->notifications()
                    ->whereJsonContains('data->producto_id', $producto->id)
                    ->delete();
            }
        }

        // Procesar alertas si el estado cambió 

        $estadoActual = $this->estadoStock($producto->cantidad, $producto->stock_minimo);

        if ($estadoAnterior !== $estadoActual) {
            $config = Configuracion::where('empresa_id', $user->empresa_id)->first();

            if ($config && $config->alertas_stock) {
                ProductoController::procesarAlertas($producto);
            }
        }

        // Registrar movimiento

        $movimiento = Movimiento::create([
            'producto_id' => $producto->id,
            'user_id'     => $user->id,
            'empresa_id'  => $user->empresa_id,
            'tipo'        => $request->tipo,
            'cantidad'    => $request->cantidad,
            'observacion' => $request->observacion,
        ]);

        $config = Configuracion::where(
            'empresa_id',
            $user->empresa_id
        )->first();

        if ($config && $config->movimientos) {

            $usuarios = User::where(
                'empresa_id',
                $user->empresa_id
            )->get();

            foreach ($usuarios as $usuario) {

                $usuario->notify(
                    new MovimientoNotification(
                        $movimiento->load('producto')
                    )
                );
            }
        }

        $this->registrarAuditoria(
            $request->tipo === 'entrada'
                ? 'ENTRADA DE INVENTARIO'
                : 'SALIDA DE INVENTARIO',
            'INVENTARIO'
        );

        return response()->json([
            'message'    => 'Movimiento registrado',
            'movimiento' => $movimiento->load(['producto', 'producto.categoria']),
        ], 201);
    }

    public function porProducto($id)
    {
        return response()->json(
            Movimiento::with(['producto', 'user'])
                ->where('empresa_id', auth()->user()->empresa_id)
                ->where('producto_id', $id)
                ->latest()
                ->get()
        );
    }

    private function estadoStock(int $cantidad, int $stockMinimo): string
    {
        if ($cantidad === 0) return 'cero';
        if ($cantidad <= $stockMinimo) return 'bajo';
        return 'normal';
    }

    public function indexMobile(Request $request)
{
    return response()->json(
        Movimiento::with([
            'producto',
            'producto.categoria',
            'user'
        ])
        ->where('empresa_id', auth()->user()->empresa_id)
        ->latest()
        ->paginate(
            $request->get('per_page', 5)
        )
    );  
    }   
}
