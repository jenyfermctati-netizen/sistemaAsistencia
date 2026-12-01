<?php

namespace App\Support;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

class CorreoAccesoVisual
{
    private const COLOR_POR_DEFECTO = '#00A9C7';

    /**
     * Construye un MailMessage con el diseño institucional del sistema y la paleta
     * correspondiente a la empresa del destinatario cuando aplica.
     *
     * @param  array<string, mixed>  $datos
     */
    public static function construir(object $notifiable, array $datos, ?Empresa $empresa = null): MailMessage
    {
        $empresaResuelta = self::resolverEmpresa($notifiable, $empresa);
        $paleta = self::resolverPaleta($empresaResuelta?->color_turquesa);

        $vistaDatos = [
            'marca' => 'CONNEXT',
            'submarca' => 'Control de Asistencia',
            'empresaNombre' => $empresaResuelta?->nombre_comercial ?: $empresaResuelta?->razon_social,
            'paleta' => $paleta,
            'preheader' => $datos['preheader'] ?? '',
            'etiqueta' => $datos['etiqueta'] ?? '',
            'titulo' => $datos['titulo'] ?? '',
            'saludo' => $datos['saludo'] ?? '',
            'introduccion' => $datos['introduccion'] ?? [],
            'detalles' => $datos['detalles'] ?? [],
            'textoBoton' => $datos['textoBoton'] ?? '',
            'url' => $datos['url'] ?? '',
            'requisitos' => $datos['requisitos'] ?? null,
            'avisoSeguridad' => $datos['avisoSeguridad'] ?? null,
        ];

        return (new MailMessage)
            ->subject($datos['asunto'])
            ->view(['emails.acceso-seguridad', 'emails.acceso-seguridad-text'], $vistaDatos);
    }

    /** Devuelve los minutos de vigencia configurados para los enlaces de contraseña. */
    public static function minutosVigenciaToken(): int
    {
        $broker = config('auth.defaults.passwords', 'users');

        return (int) config("auth.passwords.{$broker}.expire", 60);
    }

    private static function resolverEmpresa(object $notifiable, ?Empresa $empresa): ?Empresa
    {
        if ($empresa instanceof Empresa) {
            return $empresa;
        }

        if ($notifiable instanceof User && $notifiable->empresa_id && ! $notifiable->isSuperAdmin()) {
            return $notifiable->empresa;
        }

        return null;
    }

    /** @return array{primario: string, oscuro: string, suave: string, borde: string, contraste: string} */
    private static function resolverPaleta(?string $colorEmpresa): array
    {
        $primario = is_string($colorEmpresa) && preg_match('/^#[A-Fa-f0-9]{6}$/', $colorEmpresa)
            ? strtoupper($colorEmpresa)
            : self::COLOR_POR_DEFECTO;

        [$rojo, $verde, $azul] = array_map('hexdec', str_split(substr($primario, 1), 2));
        $luminancia = (0.2126 * $rojo + 0.7152 * $verde + 0.0722 * $azul) / 255;

        return [
            'primario' => $primario,
            'oscuro' => self::mezclarHex($primario, '#183844', 0.42),
            'suave' => self::mezclarHex($primario, '#FFFFFF', 0.88),
            'borde' => self::mezclarHex($primario, '#FFFFFF', 0.65),
            'contraste' => $luminancia > 0.58 ? '#183844' : '#FFFFFF',
        ];
    }

    private static function mezclarHex(string $hexBase, string $hexObjetivo, float $pesoObjetivo): string
    {
        [$r1, $g1, $b1] = array_map('hexdec', str_split(substr($hexBase, 1), 2));
        [$r2, $g2, $b2] = array_map('hexdec', str_split(substr($hexObjetivo, 1), 2));

        $r = (int) round($r1 * (1 - $pesoObjetivo) + $r2 * $pesoObjetivo);
        $g = (int) round($g1 * (1 - $pesoObjetivo) + $g2 * $pesoObjetivo);
        $b = (int) round($b1 * (1 - $pesoObjetivo) + $b2 * $pesoObjetivo);

        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }
}
