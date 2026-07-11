<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Movimiento;
use App\Models\User;
use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->rol !== 'administrador_principal') {
            return response()->json([
                'message' => 'No autorizado'
            ], 403);
        }

        $empresaId = $user->empresa_id;

        // 1. Obtener usuarios
        $usuarios = User::where('empresa_id', $empresaId)->get();

        // 2. Obtener productos (IMPORTANTE)
        $productos = \App\Models\Producto::where('empresa_id', $empresaId)->get();

        // 3. Eliminar fotos de productos
        foreach ($productos as $p) {
            if ($p->foto) {
                Storage::disk('public')->delete($p->foto);
            }
        }

        // 4. Eliminar fotos de usuarios
        foreach ($usuarios as $u) {
            if ($u->foto) {
                Storage::disk('public')->delete($u->foto);
            }
        }

        // 5. Eliminar productos
        \App\Models\Producto::where('empresa_id', $empresaId)->delete();

        // 6. Eliminar movimientos
        Movimiento::where('empresa_id', $empresaId)->delete();

        // 7. Eliminar auditorías
        Auditoria::whereIn('usuario_id', $usuarios->pluck('id'))->delete();

        // 8. Eliminar usuarios
        $usuarios->each->delete();

        // 9. Eliminar empresa
        Empresa::where('id', $empresaId)->delete();

        return response()->json([
            'message' => 'Empresa eliminada completamente'
        ]);
    }
}
