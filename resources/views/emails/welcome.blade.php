<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bienvenido a Invenzo</title>
</head>

<body style="margin:0;padding:0;background:#f8fafc;font-family:'Segoe UI',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;padding:40px 0;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,119,182,0.10);">

                    {{-- Cabecera azul --}}
                    <tr>
                        <td style="background:#0077B6;padding:32px 40px;text-align:center;">
                            <div style="font-size:26px;font-weight:900;color:#ffffff;letter-spacing:-0.5px;">📦 Invenzo
                            </div>
                            <div style="color:rgba(255,255,255,0.85);font-size:14px;margin-top:6px;">Sistema de gestión
                                de inventario</div>
                        </td>
                    </tr>

                    {{-- Cuerpo --}}
                    <tr>
                        <td style="padding:36px 40px;">
                            <h2 style="margin:0 0 8px;color:#0f172a;font-size:20px;font-weight:800;">
                                ¡Bienvenido, {{ $user->nombre }}! 🎉
                            </h2>
                            <p style="color:#64748b;font-size:15px;line-height:1.6;margin:0 0 24px;">
                                Tu cuenta en Invenzo ha sido creada exitosamente. Ya puedes iniciar sesión y comenzar a
                                gestionar tu inventario.
                            </p>

                            {{-- Credenciales (solo cuando viene con password) --}}
                            @if (!empty($passwordPlano))
                                <div
                                    style="background:#f1f5f9;border-radius:10px;padding:20px 24px;margin-bottom:24px;">
                                    <p
                                        style="margin:0 0 10px;font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">
                                        Tus credenciales de acceso</p>
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="padding:4px 0;font-size:14px;color:#64748b;width:90px;">Correo:
                                            </td>
                                            <td style="padding:4px 0;font-size:14px;color:#0f172a;font-weight:600;">
                                                {{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:4px 0;font-size:14px;color:#64748b;">Contraseña:</td>
                                            <td style="padding:4px 0;font-size:14px;color:#0f172a;font-weight:600;">
                                                {{ $passwordPlano }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:4px 0;font-size:14px;color:#64748b;">Rol:</td>
                                            <td style="padding:4px 0;font-size:14px;color:#0f172a;font-weight:600;">
                                                {{ ucfirst(str_replace('_', ' ', $user->rol)) }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <p style="color:#94a3b8;font-size:12px;margin:0 0 24px;">
                                    🔒 Por seguridad, te recomendamos cambiar tu contraseña después de iniciar sesión.
                                </p>
                            @endif

                            <a href="{{ env('APP_URL_FRONT', 'http://localhost:5173') }}/login"
                                style="display:inline-block;background:#0077B6;color:#fff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:700;font-size:14px;">
                                Iniciar sesión
                            </a>
                        </td>
                    </tr>

                    {{-- Pie --}}
                    <tr>
                        <td
                            style="background:#f8fafc;padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                © {{ date('Y') }} Invenzo · Si no esperabas este correo, puedes ignorarlo.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
