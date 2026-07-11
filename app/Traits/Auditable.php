<?php

namespace App\Traits;

use App\Models\Auditoria;

trait Auditable
{
    protected function registrarAuditoria($accion, $modulo)
    {
        $user = auth()->user();

        if (!$user) return;

        Auditoria::create([
            'usuario_id' => $user->id,
            'empresa_id' => $user->empresa_id,
            'accion' => $accion,
            'modulo' => $modulo
        ]);
    }
}