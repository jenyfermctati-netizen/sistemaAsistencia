<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $titulo }}</title>
</head>

<body style="margin:0;padding:0;background-color:#edf7f8;font-family:Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;color:#294555;-webkit-font-smoothing:antialiased;">
    @if(!empty($preheader))
        <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#edf7f8;opacity:0;">
            {{ $preheader }}
        </div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#edf7f8;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background-color:#ffffff;border:1px solid #cfe4ea;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(24,56,68,0.08);">
                    {{-- Cabecera institucional con paleta petróleo + acento turquesa --}}
                    <tr>
                        <td style="background-color:#183844;background:linear-gradient(135deg,#183844 0%,#204c5b 62%,#285968 100%);padding:24px 32px;border-bottom:4px solid {{ $paleta['primario'] }};">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td valign="middle">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" valign="middle" width="42" height="42" style="width:42px;height:42px;border-radius:10px;background-color:{{ $paleta['primario'] }};color:{{ $paleta['contraste'] }};font-size:16px;font-weight:700;letter-spacing:0.5px;">
                                                    CA
                                                </td>
                                                <td style="padding-left:12px;" valign="middle">
                                                    <div style="font-size:17px;font-weight:700;color:#ffffff;letter-spacing:0.4px;line-height:1.2;">
                                                        {{ $marca }}
                                                    </div>
                                                    <div style="font-size:12px;color:#b6eaf4;line-height:1.3;margin-top:2px;">
                                                        {{ $submarca }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    @if(!empty($empresaNombre))
                                        <td align="right" valign="middle">
                                            <span style="display:inline-block;padding:5px 10px;border-radius:999px;background-color:rgba(255,255,255,0.12);border:1px solid rgba(182,234,244,0.35);color:#e3f3f6;font-size:11px;font-weight:600;">
                                                {{ $empresaNombre }}
                                            </span>
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Cuerpo principal --}}
                    <tr>
                        <td style="padding:32px 32px 24px 32px;">
                            @if(!empty($etiqueta))
                                <div style="margin-bottom:14px;">
                                    <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:{{ $paleta['suave'] }};border:1px solid {{ $paleta['borde'] }};color:{{ $paleta['oscuro'] }};font-size:11px;font-weight:700;letter-spacing:0.6px;text-transform:uppercase;">
                                        {{ $etiqueta }}
                                    </span>
                                </div>
                            @endif

                            <h1 style="margin:0 0 14px 0;font-size:22px;line-height:1.3;font-weight:700;color:#183844;">
                                {{ $titulo }}
                            </h1>

                            <p style="margin:0 0 12px 0;font-size:15px;line-height:1.6;font-weight:600;color:#183844;">
                                {{ $saludo }}
                            </p>

                            @foreach($introduccion as $parrafo)
                                <p style="margin:0 0 14px 0;font-size:15px;line-height:1.6;color:#294555;">
                                    {{ $parrafo }}
                                </p>
                            @endforeach

                            {{-- Tarjeta ordenada de resumen / detalles --}}
                            @if(!empty($detalles))
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0 24px 0;background-color:#f4fbfc;border:1px solid #d8e3e8;border-left:4px solid {{ $paleta['primario'] }};border-radius:10px;">
                                    <tr>
                                        <td style="padding:14px 18px;">
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                                @foreach($detalles as $campo => $valor)
                                                    <tr>
                                                        <td style="padding:5px 0;font-size:13px;color:#58727b;width:40%;vertical-align:top;">
                                                            {{ $campo }}
                                                        </td>
                                                        <td style="padding:5px 0;font-size:13px;font-weight:600;color:#183844;vertical-align:top;word-break:break-word;">
                                                            {{ $valor }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Botón de acción principal --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 18px 0;">
                                <tr>
                                    <td align="center">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" bgcolor="{{ $paleta['primario'] }}" style="border-radius:10px;background-color:{{ $paleta['primario'] }};">
                                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:14px 28px;font-size:15px;font-weight:700;color:{{ $paleta['contraste'] }};text-decoration:none;border-radius:10px;line-height:1.2;">
                                                        {{ $textoBoton }}
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if(!empty($requisitos))
                                <p style="margin:0 0 20px 0;text-align:center;font-size:12px;line-height:1.5;color:#58727b;">
                                    {{ $requisitos }}
                                </p>
                            @endif

                            {{-- Aviso de seguridad --}}
                            @if(!empty($avisoSeguridad))
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0 20px 0;background-color:#fbf2e4;border:1px solid #ead4ad;border-radius:10px;">
                                    <tr>
                                        <td style="padding:12px 16px;font-size:13px;line-height:1.5;color:#7f5d2e;">
                                            <strong style="color:#6d4e24;">Aviso de seguridad:</strong> {{ $avisoSeguridad }}
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            {{-- Respaldo de enlace directo --}}
                            <div style="border-top:1px solid #e1eef2;padding-top:16px;margin-top:8px;">
                                <p style="margin:0 0 6px 0;font-size:12px;line-height:1.5;color:#58727b;">
                                    Si el botón no funciona, copia y pega el siguiente enlace en tu navegador:
                                </p>
                                <p style="margin:0;font-size:12px;line-height:1.5;word-break:break-all;">
                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="color:{{ $paleta['oscuro'] }};text-decoration:underline;">
                                        {{ $url }}
                                    </a>
                                </p>
                            </div>
                        </td>
                    </tr>

                    {{-- Pie institucional --}}
                    <tr>
                        <td style="background-color:#f7fbfc;border-top:1px solid #e1eef2;padding:18px 32px;text-align:center;">
                            <p style="margin:0 0 4px 0;font-size:12px;font-weight:600;color:#204c5b;">
                                {{ $marca }} · {{ $submarca }}
                            </p>
                            <p style="margin:0;font-size:11px;line-height:1.5;color:#78919a;">
                                Correo automático de seguridad. Por favor, no respondas a este mensaje.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
