<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientesAccessAndSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_clients_crud(): void
    {
        $cliente = Cliente::create([
            'nombre' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'telefono' => '600000000',
            'empresa' => 'Empresa de prueba',
        ]);

        $this->get(route('clientes.index'))
            ->assertRedirect(route('login'));
        $this->get(route('clientes.create'))
            ->assertRedirect(route('login'));
        $this->get(route('clientes.show', $cliente))
            ->assertRedirect(route('login'));
        $this->get(route('clientes.edit', $cliente))
            ->assertRedirect(route('login'));

        $this->post(route('clientes.store'))
            ->assertRedirect(route('login'));
        $this->put(route('clientes.update', $cliente))
            ->assertRedirect(route('login'));
        $this->delete(route('clientes.destroy', $cliente))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_search_clients_by_name_or_company(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $matchedByName = Cliente::create([
            'nombre' => 'Ana García',
            'email' => 'ana@example.com',
            'telefono' => '600000001',
            'empresa' => 'Acme',
        ]);
        $matchedByCompany = Cliente::create([
            'nombre' => 'Luis Pérez',
            'email' => 'luis@example.com',
            'telefono' => '600000002',
            'empresa' => 'Globex',
        ]);
        Cliente::create([
            'nombre' => 'Marta Ruiz',
            'email' => 'marta@example.com',
            'telefono' => '600000003',
            'empresa' => 'Initech',
        ]);

        $this->get(route('clientes.index', ['buscar' => 'Ana']))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee($matchedByName->nombre)
            ->assertDontSee($matchedByCompany->nombre);

        $this->get(route('clientes.index', ['buscar' => 'Globex']))
            ->assertOk()
            ->assertSee($matchedByCompany->nombre)
            ->assertDontSee($matchedByName->nombre);
    }
}
