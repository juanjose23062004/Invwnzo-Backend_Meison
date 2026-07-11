<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    // Listar notificaciones del usuario autenticado.

    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->whereNull('read_at')      // solo no leídas
            ->latest()
            ->get()
            ->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'data'       => $n->data,
                    'read_at'    => $n->read_at,
                    'created_at' => $n->created_at,
                    'tipo'       => $n->data['tipo'] ?? null,
                ];
            });

        return response()->json($notifications);
    }

    // Marcar una notificación como leída.

    public function read(Request $request, $id)
    {
        $notification = $request->user()
            ->notifications()
            ->find($id);

        if (!$notification) {
            return response()->json([
                'message' => 'Notificación no encontrada'
            ], 404);
        }

        $notification->markAsRead();

        return response()->json([
            'message' => 'Notificación leída'
        ]);
    }

    // Marcar TODAS las notificaciones del usuario como leídas.
    
    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'message' => 'Todas leídas'
        ]);
    }
}