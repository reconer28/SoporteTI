<?php

namespace Tests\Feature;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SupportSystemTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $changes = []): array
    {
        return array_replace(['title' => 'No funciona el monitor', 'description' => 'La pantalla no enciende.',
            'category' => 'hardware', 'priority' => 'alta', 'status' => 'pendiente'], $changes);
    }

    private function ticket(User $user, array $changes = []): SupportTicket
    {
        return $user->tickets()->create($this->data($changes));
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_registration_hashes_password_and_ignores_admin_role(): void
    {
        $this->post('/register', ['name' => 'Ana', 'email' => 'ana@example.test', 'password' => 'Clave12345',
            'password_confirmation' => 'Clave12345', 'role' => 'admin'])
            ->assertRedirect('/tickets');
        $user = User::firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Clave12345', $user->password));
    }

    public function test_registration_validates_required_unique_and_confirmed_fields(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
        $user = User::factory()->create();
        $this->post('/register', ['name' => 'Ana', 'email' => $user->email, 'password' => '123',
            'password_confirmation' => 'different'])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_login_rejects_wrong_password_accepts_correct_one_and_logs_out(): void
    {
        $user = User::factory()->create(['password' => 'Clave12345']);
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'Clave12345'])->assertRedirect('/tickets');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_guests_cannot_access_any_private_action(): void
    {
        $ticket = $this->ticket(User::factory()->create());
        foreach (['/tickets', '/tickets/create', "/tickets/$ticket->id", "/tickets/$ticket->id/edit", '/admin/tickets', "/admin/tickets/$ticket->id"] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/tickets', $this->data())->assertRedirect('/login');
        $this->put("/tickets/$ticket->id", $this->data())->assertRedirect('/login');
        $this->delete("/tickets/$ticket->id")->assertRedirect('/login');
        $this->patch("/admin/tickets/$ticket->id/status", ['status' => 'resuelto'])->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_user_can_complete_crud_only_with_own_tickets(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $hidden = $this->ticket($other, ['title' => 'Solicitud privada ajena']);
        $this->actingAs($user)->get('/tickets/create')->assertOk();
        $this->post('/tickets', $this->data(['user_id' => $other->id]))->assertRedirect();
        $ticket = $user->tickets()->firstOrFail();
        $this->assertSame($user->id, $ticket->user_id);
        $this->get('/tickets')->assertOk()->assertSee($ticket->title)->assertDontSee($hidden->title);
        $this->get("/tickets/$ticket->id")->assertOk();
        $this->get("/tickets/$ticket->id/edit")->assertOk();
        $this->put("/tickets/$ticket->id", $this->data(['title' => 'Título cambiado', 'user_id' => $other->id, 'status' => 'en proceso']))->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'user_id' => $user->id, 'title' => 'Título cambiado', 'status' => 'en proceso']);
        $this->delete("/tickets/$ticket->id")->assertRedirect('/tickets');
        $this->assertDatabaseMissing('support_tickets', ['id' => $ticket->id]);
        $this->assertDatabaseHas('support_tickets', ['id' => $hidden->id]);
    }

    public function test_url_manipulation_does_not_grant_access_to_other_users_ticket(): void
    {
        $ticket = $this->ticket(User::factory()->create());
        $this->actingAs(User::factory()->create());
        $this->get("/tickets/$ticket->id")->assertForbidden();
        $this->get("/tickets/$ticket->id/edit")->assertForbidden();
        $this->put("/tickets/$ticket->id", $this->data(['title' => 'Ataque']))->assertForbidden();
        $this->delete("/tickets/$ticket->id")->assertForbidden();
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'title' => $ticket->title]);
    }

    public function test_user_cannot_access_admin_actions(): void
    {
        $user = User::factory()->create();
        $ticket = $this->ticket($user);
        $this->actingAs($user)->get('/admin/tickets')->assertForbidden();
        $this->get("/admin/tickets/$ticket->id")->assertForbidden();
        $this->patch("/admin/tickets/$ticket->id/status", ['status' => 'resuelto'])->assertForbidden();
        $this->assertSame('pendiente', $ticket->fresh()->status);
    }

    public function test_ticket_validation_rejects_invalid_values_without_writing(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/tickets', [])->assertSessionHasErrors(['title', 'description', 'category', 'priority', 'status']);
        $this->post('/tickets', $this->data(['category' => 'ilegal', 'priority' => 'urgente', 'status' => 'cerrado', 'title' => str_repeat('x', 256)]))
            ->assertSessionHasErrors(['category', 'priority', 'status', 'title']);
        $this->assertDatabaseCount('support_tickets', 0);
        $ticket = $this->ticket($user);
        $this->put("/tickets/$ticket->id", $this->data(['status' => 'ilegal']))->assertSessionHasErrors('status');
        $this->assertSame('pendiente', $ticket->fresh()->status);
    }

    public function test_admin_sees_users_filters_counts_and_can_update_only_status(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $owner = User::factory()->create();
        $pending = $this->ticket($owner, ['title' => 'Caso pendiente']);
        $this->ticket($owner, ['title' => 'Caso en proceso', 'status' => 'en proceso']);
        $this->ticket(User::factory()->create(), ['title' => 'Caso resuelto', 'status' => 'resuelto']);
        $this->actingAs($admin)->get('/admin/tickets')->assertOk()->assertSee($owner->name)->assertSee($owner->email)
            ->assertViewHas('counts', fn ($counts) => $counts['pendiente'] === 1 && $counts['en proceso'] === 1 && $counts['resuelto'] === 1);
        $this->get('/admin/tickets?status=pendiente')->assertOk()->assertSee('Caso pendiente')->assertDontSee('Caso resuelto')
            ->assertViewHas('tickets', fn ($tickets) => $tickets->total() === 1);
        $this->get("/admin/tickets/$pending->id")->assertOk()->assertSee($pending->description)->assertSee($owner->email);
        $this->patch("/admin/tickets/$pending->id/status", ['status' => 'resuelto', 'title' => 'Ataque', 'user_id' => $admin->id])->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $pending->id, 'status' => 'resuelto', 'title' => 'Caso pendiente', 'user_id' => $owner->id]);
        $this->patch("/admin/tickets/$pending->id/status", ['status' => 'incorrecto'])->assertSessionHasErrors('status');
        $this->get('/admin/tickets?status=incorrecto')->assertSessionHasErrors('status');
    }

    public function test_relations_and_foreign_key_cascade(): void
    {
        $user = User::factory()->create();
        $ticket = $this->ticket($user);
        $this->assertTrue($ticket->user->is($user));
        $this->assertTrue($user->tickets->first()->is($ticket));
        $user->delete();
        $this->assertDatabaseMissing('support_tickets', ['id' => $ticket->id]);
    }

    public function test_blade_escapes_user_content(): void
    {
        $user = User::factory()->create();
        $ticket = $this->ticket($user, ['title' => '<script>alert(1)</script>']);
        $this->actingAs($user)->get("/tickets/$ticket->id")->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }
}
