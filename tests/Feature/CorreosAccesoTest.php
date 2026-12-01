<?php

namespace Tests\Feature;

use App\Models\Empresa;
use App\Models\Rol;
use App\Models\User;
use App\Notifications\InvitacionAdministradorEmpresa;
use App\Notifications\RestablecerContrasena;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorreosAccesoTest extends TestCase
{
    use RefreshDatabase;

    public function test_correo_restablecer_contrasena_usa_colores_del_sistema_y_vista_estructurada(): void
    {
        $rolAdmin = Rol::create([
            'codigo' => 'ADMINISTRADOR',
            'ambito' => 'EMPRESA',
            'nombre' => 'Administrador',
            'estado' => true,
        ]);

        $empresa = Empresa::create([
            'razon_social' => 'Servicios Norte & Sur S.A.C.',
            'nombre_comercial' => 'Norte & Sur',
            'ruc' => '20555555551',
            'email' => 'contacto@nortesur.test',
            'color_turquesa' => '#087F9A',
            'estado' => Empresa::ACTIVA,
            'zona_horaria' => 'America/Lima',
        ]);

        $usuario = User::create([
            'empresa_id' => $empresa->id,
            'rol_id' => $rolAdmin->id,
            'name' => 'Lucía Mendoza',
            'email' => 'lucia@nortesur.test',
            'password' => 'ClaveSegura123',
            'estado' => true,
        ]);

        $notificacion = new RestablecerContrasena('token-reset-123');
        $mensaje = $notificacion->toMail($usuario);
        $html = (string) $mensaje->render();
        $textoPlano = view($mensaje->view[1], $mensaje->viewData)->render();

        $this->assertSame('Restablece tu contraseña · CONNEXT', $mensaje->subject);
        $this->assertStringContainsString('#183844', $html);
        $this->assertStringContainsString('#087F9A', $html);
        $this->assertStringContainsString('Restablece tu contraseña', $html);
        $this->assertStringContainsString('Lucía Mendoza', $html);
        $this->assertStringContainsString('lucia@nortesur.test', $html);
        $this->assertStringContainsString('Servicios Norte &amp; Sur S.A.C.', $html);
        $this->assertStringContainsString('token-reset-123', $html);
        $this->assertStringContainsString('Aviso de seguridad:', $html);

        $this->assertStringContainsString('Servicios Norte & Sur S.A.C.', $textoPlano);
        $this->assertStringNotContainsString('&amp;', $textoPlano);
    }

    public function test_correo_invitacion_administrador_incluye_empresa_y_diseno_institucional(): void
    {
        $rolAdmin = Rol::create([
            'codigo' => 'ADMINISTRADOR',
            'ambito' => 'EMPRESA',
            'nombre' => 'Administrador',
            'estado' => true,
        ]);

        $empresa = Empresa::create([
            'razon_social' => 'Connext Demo S.A.C.',
            'nombre_comercial' => 'Connext Demo',
            'ruc' => '20555555552',
            'email' => 'hola@connextdemo.test',
            'color_turquesa' => '#00A9C7',
            'estado' => Empresa::ACTIVA,
            'zona_horaria' => 'America/Lima',
        ]);

        $usuario = User::create([
            'empresa_id' => $empresa->id,
            'rol_id' => $rolAdmin->id,
            'name' => 'Carlos Quispe',
            'email' => 'carlos@connextdemo.test',
            'password' => 'ClaveSegura123',
            'estado' => true,
        ]);

        $notificacion = new InvitacionAdministradorEmpresa($empresa, 'token-invite-456');
        $mensaje = $notificacion->toMail($usuario);
        $html = (string) $mensaje->render();

        $this->assertSame('Bienvenido a CONNEXT: activa tu cuenta administrativa', $mensaje->subject);
        $this->assertStringContainsString('#183844', $html);
        $this->assertStringContainsString('#00A9C7', $html);
        $this->assertStringContainsString('Invitación administrativa', $html);
        $this->assertStringContainsString('Activa tu cuenta administrativa', $html);
        $this->assertStringContainsString('Carlos Quispe', $html);
        $this->assertStringContainsString('Connext Demo S.A.C.', $html);
        $this->assertStringContainsString('Administrador de empresa', $html);
        $this->assertStringContainsString('Definir mi contraseña', $html);
        $this->assertStringContainsString('token-invite-456', $html);
    }
}
