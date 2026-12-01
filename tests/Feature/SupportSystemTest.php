<?php

namespace Tests\Feature;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class SupportSystemTest extends TestCase
{
    private function datosSolicitud(array $cambios = []): array
    {
        return array_replace(['title' => 'No funciona el monitor', 'description' => 'La pantalla no enciende.',
            'category' => 'hardware', 'priority' => 'alta', 'status' => 'pendiente'], $cambios);
    }

    private function crearSolicitud(User $usuario, array $cambios = []): SupportTicket
    {
        return $usuario->tickets()->create($this->datosSolicitud($cambios));
    }

    public function test_paginas_publicas_disponibles(): void
    {
        foreach (['/', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_administrador_utiliza_exclusivamente_su_panel(): void
    {
        $administrador = User::factory()->create();
        $administrador->role = 'admin';
        $administrador->save();

        $this->actingAs($administrador)->get('/')->assertRedirect('/admin/tickets');
        $this->get('/tickets')->assertRedirect('/admin/tickets');
        $this->postJson('/tickets', [])->assertForbidden();
        $this->get('/admin/tickets')->assertOk()->assertDontSee('Mis solicitudes');
    }

    public function test_registro_protege_contrasena_y_rol(): void
    {
        $correo = 'prueba-'.Str::uuid().'@example.test';
        $this->post('/register', ['name' => 'Ana', 'email' => $correo, 'password' => 'Clave12345',
            'password_confirmation' => 'Clave12345', 'role' => 'admin'])
            ->assertRedirect('/tickets');
        $usuario = User::where('email', $correo)->firstOrFail();
        $this->assertAuthenticatedAs($usuario);
        $this->assertSame('user', $usuario->role);
        $this->assertTrue(Hash::check('Clave12345', $usuario->password));
    }

    public function test_registro_valida_campos_y_correo(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
        $usuario = User::factory()->create();
        $this->post('/register', ['name' => 'Ana', 'email' => $usuario->email, 'password' => '123',
            'password_confirmation' => 'different'])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_ingreso_y_cierre_de_sesion(): void
    {
        $usuario = User::factory()->create(['password' => 'Clave12345']);
        $this->post('/login', ['email' => $usuario->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $usuario->email, 'password' => 'Clave12345'])->assertRedirect('/tickets');
        $this->assertAuthenticatedAs($usuario);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_visitantes_no_acceden_a_operaciones_privadas(): void
    {
        $solicitud = $this->crearSolicitud(User::factory()->create());
        foreach (['/tickets', '/tickets/create', "/tickets/$solicitud->id", "/tickets/$solicitud->id/edit", '/admin/tickets', "/admin/tickets/$solicitud->id"] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/tickets', $this->datosSolicitud())->assertRedirect('/login');
        $this->put("/tickets/$solicitud->id", $this->datosSolicitud())->assertRedirect('/login');
        $this->delete("/tickets/$solicitud->id")->assertRedirect('/login');
        $this->patch("/admin/tickets/$solicitud->id/status", ['status' => 'resuelto'])->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_usuario_administra_solicitudes_propias(): void
    {
        $usuario = User::factory()->create();
        $otroUsuario = User::factory()->create();
        $ajena = $this->crearSolicitud($otroUsuario, ['title' => 'Solicitud privada ajena']);
        $this->actingAs($usuario)->get('/tickets/create')->assertOk();
        $this->post('/tickets', $this->datosSolicitud(['user_id' => $otroUsuario->id]))->assertRedirect();
        $solicitud = $usuario->tickets()->firstOrFail();
        $this->assertSame($usuario->id, $solicitud->user_id);
        $this->get('/tickets')->assertOk()->assertSee($solicitud->title)->assertDontSee($ajena->title);
        $this->get("/tickets/$solicitud->id")->assertOk();
        $this->get("/tickets/$solicitud->id/edit")->assertOk();
        $this->put("/tickets/$solicitud->id", $this->datosSolicitud(['title' => 'Título cambiado', 'user_id' => $otroUsuario->id, 'status' => 'en proceso']))->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $solicitud->id, 'user_id' => $usuario->id, 'title' => 'Título cambiado', 'status' => 'pendiente']);
        $this->delete("/tickets/$solicitud->id")->assertRedirect('/tickets');
        $this->assertDatabaseMissing('support_tickets', ['id' => $solicitud->id]);
        $this->assertDatabaseHas('support_tickets', ['id' => $ajena->id]);
    }

    public function test_identificadores_ajenos_no_conceden_acceso(): void
    {
        $solicitud = $this->crearSolicitud(User::factory()->create());
        $this->actingAs(User::factory()->create());
        $this->get("/tickets/$solicitud->id")->assertForbidden();
        $this->get("/tickets/$solicitud->id/edit")->assertForbidden();
        $this->put("/tickets/$solicitud->id", $this->datosSolicitud(['title' => 'Ataque']))->assertForbidden();
        $this->delete("/tickets/$solicitud->id")->assertForbidden();
        $this->assertDatabaseHas('support_tickets', ['id' => $solicitud->id, 'title' => $solicitud->title]);
    }

    public function test_usuario_no_accede_al_panel_administrativo(): void
    {
        $usuario = User::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);
        $this->actingAs($usuario)->get('/admin/tickets')->assertForbidden();
        $this->get("/admin/tickets/$solicitud->id")->assertForbidden();
        $this->patch("/admin/tickets/$solicitud->id/status", ['status' => 'resuelto'])->assertForbidden();
        $this->assertSame('pendiente', $solicitud->fresh()->status);
    }

    public function test_validaciones_conservan_datos_existentes(): void
    {
        $cantidadAnterior = SupportTicket::count();
        $usuario = User::factory()->create();
        $this->actingAs($usuario)->post('/tickets', [])->assertSessionHasErrors(['title', 'description', 'category', 'priority']);
        $this->post('/tickets', $this->datosSolicitud(['category' => 'ilegal', 'priority' => 'urgente', 'status' => 'cerrado', 'title' => str_repeat('x', 256)]))
            ->assertSessionHasErrors(['category', 'priority', 'title']);
        $this->assertSame($cantidadAnterior, SupportTicket::count());
        $solicitud = $this->crearSolicitud($usuario);
        $this->put("/tickets/$solicitud->id", $this->datosSolicitud(['status' => 'ilegal']))->assertRedirect();
        $this->assertSame('pendiente', $solicitud->fresh()->status);
    }

    public function test_administrador_filtra_y_cuenta_sin_suponer_base_vacia(): void
    {
        $anteriores = SupportTicket::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $cantidadAnterior = SupportTicket::count();
        $administrador = User::factory()->create();
        $administrador->role = 'admin';
        $administrador->save();
        $propietario = User::factory()->create();
        $pendiente = $this->crearSolicitud($propietario, ['title' => 'Caso pendiente temporal']);
        $this->crearSolicitud($propietario, ['title' => 'Caso en proceso temporal', 'status' => 'en proceso']);
        $this->crearSolicitud(User::factory()->create(), ['title' => 'Caso resuelto temporal', 'status' => 'resuelto']);

        $respuesta = $this->actingAs($administrador)->getJson('/admin/tickets/datos')->assertOk();
        $this->assertCount($cantidadAnterior + 3, $respuesta->json('data'));
        foreach (SupportTicket::STATUSES as $estado) {
            $this->assertEquals(($anteriores[$estado] ?? 0) + 1, $respuesta->json('counts')[$estado]);
            $filtrada = $this->getJson('/admin/tickets/datos?'.http_build_query(['status' => $estado]))->assertOk();
            $this->assertCount(($anteriores[$estado] ?? 0) + 1, $filtrada->json('data'));
            $this->assertSame($respuesta->json('counts'), $filtrada->json('counts'));
        }
        $this->get('/admin/tickets')->assertOk();
        $this->getJson("/admin/tickets/$pendiente->id")->assertOk()->assertJsonPath('ticket.user.email', $propietario->email);
        $this->patchJson("/admin/tickets/$pendiente->id/status", ['status' => 'resuelto', 'title' => 'Cambio indebido', 'user_id' => $administrador->id])->assertSuccessful();
        $this->assertDatabaseHas('support_tickets', ['id' => $pendiente->id, 'status' => 'resuelto', 'title' => 'Caso pendiente temporal', 'user_id' => $propietario->id]);
        $this->patchJson("/admin/tickets/$pendiente->id/status", ['status' => 'incorrecto'])->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->getJson('/admin/tickets/datos?status=incorrecto')->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_relaciones_y_cascada_solo_con_datos_temporales(): void
    {
        $usuario = User::factory()->create();
        $solicitud = $this->crearSolicitud($usuario);
        $this->assertTrue($solicitud->user->is($usuario));
        $this->assertTrue($usuario->tickets->first()->is($solicitud));
        $usuario->delete();
        $this->assertDatabaseMissing('support_tickets', ['id' => $solicitud->id]);
    }

    public function test_blade_escapa_contenido_del_usuario(): void
    {
        $usuario = User::factory()->create();
        $solicitud = $this->crearSolicitud($usuario, ['title' => '<script>alert(1)</script>']);
        $this->actingAs($usuario)->get("/tickets/$solicitud->id")->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
