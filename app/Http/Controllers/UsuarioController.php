<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Configuracion;
use Illuminate\Support\Facades\Log;
use App\Traits\Auditable;

class UsuarioController extends Controller
{

    use Auditable;

    public function index()
    {
        return response()->json(
            User::where('empresa_id', auth()->user()->empresa_id)
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'   => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'rol'      => 'required|in:administrador,auxiliar'
        ]);

        $creator = $request->user();

        if (!$creator) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        if (!in_array($creator->rol, ['administrador_principal', 'administrador'])) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        if ($request->rol === 'administrador_principal') {
            return response()->json([
                'message' => 'No se puede crear otro administrador principal'
            ], 403);
        }

        if ($creator->rol === 'administrador' && $request->rol !== 'auxiliar') {
            return response()->json([
                'message' => 'El administrador solo puede crear auxiliares'
            ], 403);
        }

        $passwordPlano = $request->password;

        $user = User::create([
            'nombre'     => $request->nombre,
            'email'      => $request->email,
            'password'   => bcrypt($passwordPlano),
            'rol'        => $request->rol,
            'activo'     => true,
            'empresa_id' => $creator->empresa_id,
        ]);

        // CORREO DE BIENVENIDA al nuevo usuario
        try {
            Mail::to($user->email)->send(
                new WelcomeUserMail($user, $passwordPlano)
            );
        } catch (\Exception $e) {
            Log::error('Error enviando correo de bienvenida: ' . $e->getMessage());
        }

        $this->registrarAuditoria(
            'CREÓ USUARIO: ' . $user->nombre,
            'USUARIOS'
        );

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'user'    => $user->fresh(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::where('empresa_id', auth()->user()->empresa_id)->find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $auth = auth()->user();

        if ($user->rol === 'administrador_principal' && $auth->id !== $user->id) {
            return response()->json([
                'message' => 'Solo el administrador principal puede editar su propio perfil'
            ], 403);
        }

        $request->validate([
            'nombre' => 'required',
            'email'  => 'required|email|unique:users,email,' . $id,
            'rol'    => 'required|in:administrador_principal,administrador,auxiliar',
        ]);

        $user->update([
            'nombre' => $request->nombre,
            'email'  => $request->email,
            'rol'    => $request->rol,
        ]);

        $this->registrarAuditoria(
            'EDITÓ USUARIO: ' . $user->nombre,
            'USUARIOS'
        );

        return response()->json([
            'message' => 'Usuario actualizado',
            'user'    => $user,
        ]);
    }

    public function toggle($id)
    {
        $user = User::where('empresa_id', auth()->user()->empresa_id)->find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        if ($user->rol === 'administrador_principal') {
            return response()->json([
                'message' => 'No se puede desactivar el administrador principal'
            ], 403);
        }

        $user->activo = !$user->activo;
        $user->save();

        $this->registrarAuditoria(
            $user->activo ? 'ACTIVÓ USUARIO' : 'DESACTIVÓ USUARIO',
            'USUARIOS'
        );

        return response()->json([
            'message' => 'Estado actualizado',
            'user'    => $user,
        ]);
    }

    public function show($id)
    {
        $user = User::where('empresa_id', auth()->user()->empresa_id)->find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($user);
    }

    public function destroy($id)
    {
        $auth = auth()->user();

        $user = User::where('empresa_id', $auth->empresa_id)->find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        if ($auth->rol !== 'administrador_principal') {
            return response()->json([
                'message' => 'No tienes permisos para eliminar usuarios'
            ], 403);
        }

        if ($user->rol === 'administrador_principal') {
            return response()->json([
                'message' => 'No se puede eliminar el administrador principal'
            ], 403);
        }
        
        $this->registrarAuditoria(
            'ELIMINÓ USUARIO: ' . $user->nombre,
            'USUARIOS'
        );

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }
}
