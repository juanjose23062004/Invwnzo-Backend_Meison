<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombre'  => 'required',
            'email'   => 'required|email|unique:users',
            'password' => 'required|min:6',
            'empresa' => 'required'
        ]);

        // CREAR EMPRESA
        $empresa = Empresa::create([
            'nombre' => $request->empresa
        ]);

        // CREAR USUARIO ADMINISTRADOR PRINCIPAL
        $user = User::create([
            'nombre'     => $request->nombre,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'rol'        => 'administrador_principal',
            'empresa_id' => $empresa->id,
            'activo'     => true,
        ]);

        // CORREO DE BIENVENIDA al administrador principal
        try {
            Mail::to($user->email)->send(new WelcomeUserMail($user));
        } catch (\Exception $e) {
            // No bloquear el registro si el correo falla
            Log::error('Error enviando correo de bienvenida: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Negocio registrado',
            'empresa' => $empresa,
            'user'    => $user,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        if (!$user->activo) {
            return response()->json([
                'message' => 'Usuario desactivado'
            ], 403);
        }

        $token = $user->createToken('invenzo_token')->plainTextToken;

        return response()->json([
            'message' => 'Login exitoso',
            'token'   => $token,
            'user'    => $user->load('empresa')
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout exitoso']);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        // No existe el correo
        if (!$user) {
            return response()->json([
                'message' => 'Este correo no está registrado en Invenzo'
            ], 404);
        }

        // Usuario inactivo
        if (!$user->activo) {
            return response()->json([
                'message' => 'Este usuario está inactivo en Invenzo'
            ], 403);
        }

        // Generar token
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        // Enviar correo
        Mail::to($request->email)->send(
            new ResetPasswordMail($token, $request->email)
        );

        return response()->json([
            'message' => 'Se envió el enlace de recuperación a tu correo'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'token'    => 'required',
            'password' => 'required|min:6'
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (
            !$record ||
            Carbon::parse($record->created_at)->addMinutes(60)->isPast()
        ) {

            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            return response()->json([
                'message' => 'Este enlace ya fue utilizado o ha expirado. Solicita uno nuevo.'
            ], 400);
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return response()->json(['message' => 'Contraseña actualizada']);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6'
        ]);

        $user = $request->user();

        // Verificar contraseña actual
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'La contraseña actual es incorrecta'
            ], 400);
        }

        // Evitar que use la misma contraseña
        if (Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'La nueva contraseña debe ser diferente a la actual'
            ], 400);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }
}
