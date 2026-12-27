<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_access_and_project_changes(): void
    {
        $inventory = tempnam(sys_get_temp_dir(), 'inventory');
        file_put_contents($inventory, json_encode([
            'provider' => 'Proveedor de prueba', 'review' => '2026-01-01', 'auto' => true,
            'contracts' => [['Dominio', 'example.org', '2099-01-01']], 'plans' => [], 'email' => [],
            'conclusion' => 'Evaluación de capacidad',
        ]));
        $this->beforeApplicationDestroyed(fn () => unlink($inventory));
        config(['panel' => ['inventory' => $inventory]]);
        $this->get('/admin')->assertOk()->assertSee('Iniciar sesión')->assertDontSee('Asistencia Pro');
        $this->post('/admin/proyectos')->assertForbidden();
        $user = User::factory()->create();
        $this->actingAs($user)->post('/admin/proyectos/1')->assertForbidden();
        $user->name = 'paneltest';
        $user->is_admin = true;
        $user->save();
        $this->post('/admin/salir');
        $this->post('/admin/ingresar', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Asistencia Pro')->assertSee('Sin configurar')
            ->assertSee('Proveedor de prueba')->assertSee('01/01/2099')->assertSee('Transparencia')
            ->assertSee('Municipios registrados');
        config(['panel.inventory' => null]);
        $this->get('/admin')->assertOk()->assertSee('No hay un informe');
        $data = ['name' => 'Municipio', 'category' => 'Ayuntamiento', 'status' => 'Activo'];
        $this->post('/admin/proyectos', $data + ['url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $data['url'] = 'https://example.org';
        $this->post('/admin/proyectos', $data)->assertRedirect('/admin');
        $this->assertDatabaseHas('projects', $data);
        $data['status'] = 'Archivado';
        $this->post('/admin/proyectos/6', $data)->assertRedirect('/admin');
        $this->assertDatabaseHas('projects', $data);
        $this->post('/admin/salir');
        $this->get('/admin')->assertDontSee('Asistencia Pro');
        $this->post('/admin/ingresar', ['email' => 'paneltest', 'password' => 'password'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }
}
