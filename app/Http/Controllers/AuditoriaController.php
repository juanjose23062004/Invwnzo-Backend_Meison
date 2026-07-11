<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;

class AuditoriaController extends Controller
{
    public function index()
    {
        return Auditoria::with('usuario')
            ->where('empresa_id', auth()->user()->empresa_id)
            ->latest()
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'accion' => $a->accion,
                    'modulo' => $a->modulo,
                    'created_at' => $a->created_at,
                    'usuario' => [
                        'nombre' => optional($a->usuario)->nombre ?? '—'
                    ]
                ];
            });
    }

    public static function registrar($accion, $modulo)
    {
        if (!auth()->check()) return;

        Auditoria::create([
            'usuario_id' => auth()->id(),
            'empresa_id' => auth()->user()->empresa_id,
            'accion' => $accion,
            'modulo' => $modulo
        ]);
    }

    public function limpiar()
    {
        Auditoria::truncate();

        return response()->json([
            'message' => 'Auditorías eliminadas correctamente'
        ]);
    }
}
