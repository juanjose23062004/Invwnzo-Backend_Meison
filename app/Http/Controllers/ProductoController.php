<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use App\Models\Configuracion;
use App\Models\User;
use App\Notifications\StockBajoNotification;
use App\Notifications\StockCeroNotification;
use App\Mail\StockBajoMail;
use App\Mail\StockCeroMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Auditoria;
use App\Traits\Auditable;
use App\Notifications\ProductoNuevoNotification;


class ProductoController extends Controller
{
    use Auditable;

    public function index()
    {
        return response()->json(
            Producto::with('categoria')
                ->where('empresa_id', auth()->user()->empresa_id)
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required',
            'codigo'       => 'required|unique:productos,codigo',
            'categoria_id' => 'required|exists:categorias,id',
            'precio'       => 'required|numeric',
            'cantidad'     => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('productos', 'public');
        }

        $producto = Producto::create([
            'empresa_id'   => auth()->user()->empresa_id,
            'nombre'       => $request->nombre,
            'codigo'       => $request->codigo,
            'categoria_id' => $request->categoria_id,
            'cantidad' => (int) $request->cantidad,
            'stock_minimo' => (int) $request->stock_minimo,
            'precio' => (float) $request->precio,
            'activo'       => true,
            'foto'         => $foto,
        ]);

        $config = Configuracion::where(
            'empresa_id',
            auth()->user()->empresa_id
        )->first();

        if ($config && $config->productos_nuevos) {

            $usuarios = User::where(
                'empresa_id',
                auth()->user()->empresa_id
            )->get();

            foreach ($usuarios as $usuario) {
                $usuario->notify(
                    new ProductoNuevoNotification($producto)
                );
            }
        }

        Movimiento::create([
            'producto_id' => $producto->id,
            'user_id'     => auth()->id(),
            'empresa_id'  => auth()->user()->empresa_id,
            'tipo'        => 'entrada',
            'cantidad'    => $request->cantidad,
            'observacion' => 'Creación de producto',
        ]);

        $this->registrarAuditoria('CREÓ PRODUCTO', 'PRODUCTOS');

        return response()->json([
            'message'  => 'Producto creado correctamente',
            'producto' => $producto->load('categoria'),
        ], 201);
        
    }

  

    public function update(Request $request, $id)
    {
        $producto = Producto::where('empresa_id', auth()->user()->empresa_id)->find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        // Toggle activo/inactivo
        if ($request->has('activo')) {
            $producto->load('categoria');

            if (
                filter_var($request->activo, FILTER_VALIDATE_BOOLEAN) === true &&
                !$producto->categoria->activa
            ) {
                return response()->json([
                    'message' => 'No puedes activar este producto porque su categoría está inactiva'
                ], 422);
            }

            $producto->update([
                'activo' => filter_var($request->activo, FILTER_VALIDATE_BOOLEAN)
            ]);

            $this->registrarAuditoria(
                $producto->activo ? 'ACTIVÓ PRODUCTO' : 'DESACTIVÓ PRODUCTO',
                'PRODUCTOS'
            );

            return response()->json([
                'message'  => 'Estado actualizado',
                'producto' => $producto->load('categoria'),
            ]);
        }

        $request->validate([
            'nombre'       => 'required',
            'codigo'       => 'required',
            'categoria_id' => 'required|exists:categorias,id',
            'precio'       => 'required|numeric',
            'cantidad'     => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:1',
        ]);

        $foto = $producto->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('productos', 'public');
        }

        $producto->update([
            'nombre'       => $request->nombre,
            'codigo'       => $request->codigo,
            'categoria_id' => $request->categoria_id,
            'precio'       => $request->precio,
            'cantidad'     => $request->cantidad,
            'stock_minimo' => $request->stock_minimo,
            'foto'         => $foto,
        ]);

        $config = Configuracion::where('empresa_id', $producto->empresa_id)->first();

        if ($config && $config->alertas_stock) {
            $this->procesarAlertas($producto);
        }

        $this->registrarAuditoria('EDITÓ PRODUCTO', 'PRODUCTOS');

        return response()->json([
            'message'  => 'Producto actualizado',
            'producto' => $producto->load('categoria'),
        ]);
    }

    public function destroy($id)
    {
        $producto = Producto::where('empresa_id', auth()->user()->empresa_id)->find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        // Limpiar notificaciones del producto
        DB::table('notifications')
            ->where('data->producto_id', $producto->id)
            ->delete();

        $this->registrarAuditoria('ELIMINÓ PRODUCTO', 'PRODUCTOS');

        $producto->delete();

        return response()->json(['message' => 'Producto eliminado']);
    }

    public function show($id)
    {
        $producto = Producto::with('categoria')
            ->where('empresa_id', auth()->user()->empresa_id)
            ->find($id);

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        return response()->json(
            $producto,
        );
    }

    // LÓGICA CENTRALIZADA DE ALERTAS

    // Procesa las notificaciones y correos de stock para un producto.
    // Notificación en BD - todos los usuarios de la empresa
    // Correo             - solo administrador_principal

    public static function procesarAlertas(Producto $producto): void
    {
        $todosUsuarios = User::where('empresa_id', $producto->empresa_id)->get();

        $admins = $todosUsuarios->whereIn('rol', [
            'administrador_principal',
            'administrador',
        ]);

        if ($producto->cantidad == 0) {

            // SIN STOCK

            foreach ($todosUsuarios as $usuario) {
                $ya = DB::table('notifications')
                    ->where('notifiable_id', $usuario->id)
                    ->where('type', 'App\\Notifications\\StockCeroNotification')
                    ->where('data->producto_id', $producto->id)
                    ->whereNull('read_at')
                    ->exists();

                if (!$ya) {
                    $usuario->notify(new StockCeroNotification($producto));
                }
            }

            // Correo solo a admins
            foreach ($admins as $admin) {
                try {
                    Mail::to($admin->email)->send(new StockCeroMail($producto));
                } catch (\Exception $e) {
                    Log::error('Error correo sin_stock: ' . $e->getMessage());
                }
            }
        } elseif ($producto->cantidad <= $producto->stock_minimo) {

            // STOCK BAJO
            foreach ($todosUsuarios as $usuario) {
                $ya = DB::table('notifications')
                    ->where('notifiable_id', $usuario->id)
                    ->where('type', 'App\\Notifications\\StockBajoNotification')
                    ->where('data->producto_id', $producto->id)
                    ->whereNull('read_at')
                    ->exists();

                if (!$ya) {
                    $usuario->notify(new StockBajoNotification($producto));
                }
            }

            // Correo solo a admins
            foreach ($admins as $admin) {
                try {
                    Mail::to($admin->email)->send(new StockBajoMail($producto));
                } catch (\Exception $e) {
                    Log::error('Error correo stock_bajo: ' . $e->getMessage());
                }
            }
        } else {

            // STOCK VOLVIÓ A NORMAL - limpiar notificaciones pendientes
            DB::table('notifications')
                ->whereIn('notifiable_id', $todosUsuarios->pluck('id'))
                ->where('data->producto_id', $producto->id)
                ->whereNull('read_at')
                ->delete();
        }
    }

    public function allProducts()
    {
        return response()->json(
            \App\Models\Producto::latest()->get()
        );
    }

    public function resumenStock()
{
    $productos = Producto::where('empresa_id', auth()->user()->empresa_id)
        ->with('categoria')
        ->select(
            'id',
            'nombre',
            'cantidad',
            'stock_minimo'
        )
        ->orderBy('nombre')
        ->get();

    return response()->json($productos);
}
}

