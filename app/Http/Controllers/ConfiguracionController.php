<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function show()
    {
        $config = Configuracion::firstOrCreate([
            'empresa_id' => auth()->user()->empresa_id
        ], [
            'alertas_stock' => true,
            'movimientos' => false,
            'productos_nuevos' => true,
            'correo_alertas' => true,
            'correo_movimientos' => false
        ]);

        return response()->json($config);
    }

    public function update(Request $request)
    {
        $config = Configuracion::firstOrCreate([
            'empresa_id' => auth()->user()->empresa_id
        ]);

        $config->update($request->only([
            'alertas_stock',
            'movimientos',
            'productos_nuevos',
            'correo_alertas',
            'correo_movimientos'
        ]));

        return response()->json([
            'message' => 'Configuración actualizada',
            'configuracion' => $config
        ]);
    }
}