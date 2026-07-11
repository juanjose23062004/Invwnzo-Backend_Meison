<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Producto Sin Stock</title>
</head>

<body style="margin:0;padding:0;background:#f8fafc;font-family:'Segoe UI',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;padding:40px 0;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

                    {{-- Cabecera roja --}}
                    <tr>
                        <td style="background:#EF4444;padding:28px 40px;text-align:center;">
                            <div style="font-size:36px;margin-bottom:8px;">🔴</div>
                            <div style="font-size:20px;font-weight:900;color:#ffffff;">Producto Sin Stock</div>
                            <div style="color:rgba(255,255,255,0.9);font-size:13px;margin-top:4px;">Invenzo · Sistema de
                                Inventario</div>
                        </td>
                    </tr>

                    {{-- Cuerpo --}}
                    <tr>
                        <td style="padding:32px 40px;">
                            <p style="color:#64748b;font-size:15px;line-height:1.6;margin:0 0 24px;">
                                El siguiente producto ha llegado a <strong>cero unidades</strong> y necesita reposición
                                urgente:
                            </p>

                            <div
                                style="background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #EF4444;border-radius:10px;padding:20px 24px;margin-bottom:24px;">
                                <div style="font-size:17px;font-weight:800;color:#0f172a;margin-bottom:12px;">
                                    📦 {{ $producto->nombre }}
                                </div>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding:4px 0;font-size:14px;color:#64748b;width:130px;">Código:</td>
                                        <td style="padding:4px 0;font-size:14px;color:#0f172a;font-weight:600;">
                                            {{ $producto->codigo }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0;font-size:14px;color:#64748b;">Stock actual:</td>
                                        <td style="padding:4px 0;font-size:14px;color:#DC2626;font-weight:700;">0
                                            unidades</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0;font-size:14px;color:#64748b;">Stock mínimo:</td>
                                        <td style="padding:4px 0;font-size:14px;color:#0f172a;font-weight:600;">
                                            {{ $producto->stock_minimo }} unidades</td>
                                    </tr>
                                </table>
                            </div>

                            <a href="{{ env('APP_URL_FRONT', 'http://localhost:5173') }}/productos"
                                style="display:inline-block;background:#EF4444;color:#fff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:700;font-size:14px;">
                                Reponer stock ahora
                            </a>
                        </td>
                    </tr>

                    {{-- Pie --}}
                    <tr>
                        <td
                            style="background:#f8fafc;padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                © {{ date('Y') }} Invenzo · Este correo se envió automáticamente por el sistema de
                                alertas.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
