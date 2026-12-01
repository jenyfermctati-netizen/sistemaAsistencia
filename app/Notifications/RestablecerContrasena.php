<?php

namespace App\Notifications;

use App\Support\CorreoAccesoVisual;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RestablecerContrasena extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $minutos = CorreoAccesoVisual::minutosVigenciaToken();
        $organizacion = $notifiable->empresa?->razon_social ?? 'Plataforma CONNEXT';

        return CorreoAccesoVisual::construir($notifiable, [
            'asunto' => 'Restablece tu contraseña · CONNEXT',
            'preheader' => "Usa este enlace en los próximos {$minutos} minutos para definir una nueva contraseña.",
            'etiqueta' => 'Recuperación de acceso',
            'titulo' => 'Restablece tu contraseña',
            'saludo' => 'Hola, '.$notifiable->name,
            'introduccion' => [
                'Recibimos una solicitud para restablecer la contraseña de tu cuenta en el sistema de control de asistencia.',
                'Haz clic en el siguiente botón para elegir una nueva contraseña y recuperar el acceso de forma segura.',
            ],
            'detalles' => [
                'Cuenta' => $notifiable->getEmailForPasswordReset(),
                'Organización' => $organizacion,
                'Vigencia del enlace' => "{$minutos} minutos (uso único)",
            ],
            'textoBoton' => 'Restablecer contraseña',
            'url' => $url,
            'requisitos' => 'Tu nueva contraseña debe tener al menos 8 caracteres, combinando letras y números.',
            'avisoSeguridad' => 'Si no solicitaste restablecer tu contraseña, puedes ignorar este mensaje; tu clave actual permanecerá sin cambios.',
        ]);
    }
}
