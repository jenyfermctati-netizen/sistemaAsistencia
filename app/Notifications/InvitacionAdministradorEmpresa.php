<?php

namespace App\Notifications;

use App\Models\Empresa;
use App\Support\CorreoAccesoVisual;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvitacionAdministradorEmpresa extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Empresa $empresa,
        private readonly string $token
    ) {}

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

        return CorreoAccesoVisual::construir($notifiable, [
            'asunto' => 'Bienvenido a CONNEXT: activa tu cuenta administrativa',
            'preheader' => "Activa tu acceso como administrador de {$this->empresa->razon_social}.",
            'etiqueta' => 'Invitación administrativa',
            'titulo' => 'Activa tu cuenta administrativa',
            'saludo' => 'Hola, '.$notifiable->name,
            'introduccion' => [
                'Has sido invitado como administrador de '.$this->empresa->razon_social.' en la plataforma CONNEXT.',
                'Para activar tu acceso, define una contraseña personal y segura mediante el siguiente botón.',
            ],
            'detalles' => [
                'Empresa' => $this->empresa->razon_social,
                'Correo de acceso' => $notifiable->getEmailForPasswordReset(),
                'Rol asignado' => 'Administrador de empresa',
                'Vigencia del enlace' => "{$minutos} minutos (uso único)",
            ],
            'textoBoton' => 'Definir mi contraseña',
            'url' => $url,
            'requisitos' => 'El enlace es personal, tiene vencimiento y solo puede utilizarse una vez. Tu contraseña debe incluir al menos 8 caracteres, letras y números.',
            'avisoSeguridad' => 'Si no esperabas esta invitación o no reconoces esta organización, ignora este mensaje.',
        ], $this->empresa);
    }
}
