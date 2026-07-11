```html
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña - Invenzo</title>
</head>

<body style="margin:0;padding:0;background:#f8fafc;font-family:'Segoe UI',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;padding:40px 0;">
        <tr>
            <td align="center">

                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,119,182,0.10);">

                    <!-- Cabecera -->
                    <tr>
                        <td style="background:#0077B6;padding:32px 40px;text-align:center;">
                            <div style="font-size:26px;font-weight:900;color:#ffffff;">
                                📦 Invenzo
                            </div>
                            <div style="color:rgba(255,255,255,0.85);font-size:14px;margin-top:6px;">
                                Sistema de gestión de inventario
                            </div>
                        </td>
                    </tr>

                    <!-- Contenido -->
                    <tr>
                        <td style="padding:36px 40px;">

                            <h2 style="margin:0 0 12px;color:#0f172a;font-size:22px;font-weight:800;">
                                Restablecer contraseña 🔐
                            </h2>

                            <p style="color:#64748b;font-size:15px;line-height:1.6;margin:0 0 20px;">
                                Hemos recibido una solicitud para restablecer la contraseña asociada a tu cuenta de
                                Invenzo.
                            </p>

                            <div
                                style="background:#f1f5f9;border-radius:10px;padding:18px 22px;margin-bottom:24px;">
                                <p style="margin:0;color:#475569;font-size:14px;line-height:1.6;">
                                    Haz clic en el siguiente botón para crear una nueva contraseña de forma segura.
                                </p>
                            </div>

                            <a href="{{ config('app.front_url') }}/auth/reset-password?token={{ $token }}&email={{ $email }}"
                                style="display:inline-block;background:#0077B6;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:700;font-size:14px;">
                                Restablecer contraseña
                            </a>

                            <p style="margin-top:24px;color:#94a3b8;font-size:12px;line-height:1.6;">
                                Este enlace expirará automáticamente después de un tiempo por motivos de seguridad.
                            </p>

                            <p style="margin-top:12px;color:#94a3b8;font-size:12px;line-height:1.6;">
                                Si no solicitaste este cambio de contraseña, puedes ignorar este mensaje.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background:#f8fafc;padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                © {{ date('Y') }} Invenzo · Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>
```
