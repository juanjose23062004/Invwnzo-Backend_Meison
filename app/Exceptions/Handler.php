<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        // LOGS INTERNOS (SIEMPRE SE GUARDAN)
        $this->reportable(function (Throwable $e) {

            Log::error('Error capturado por Handler', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        });

        // RESPUESTA CONTROLADA AL CLIENTE
        $this->renderable(function (Throwable $e, Request $request) {

            // Si es API (JSON)
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error interno del servidor'
                ], 500);
            }

            // Si es web (Blade)
            return response()->view('errors.500', [], 500);
        });
    }
}