<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class MultimediaApiTest extends TestCase
{
    // Aquesta línia és important: neteja la base de dades de proves cada cop que s'executa un test
    // perquè no s'acumulin dades brossa.
    use RefreshDatabase;

    /**
     * Test per comprovar que la ruta pública de multimèdia funciona.
     */
    public function test_es_poden_veure_els_arxius_multimedia(): void
    {
        // Simulem una petició GET a la nostra API
        $response = $this->getJson('/api/multimedia');

        // Comprovem que ens retorna un codi 200 (OK)
        $response->assertStatus(200);
    }

    /**
     * Test per comprovar que el registre d'usuaris funciona correctament.
     */
    public function test_un_usuari_es_pot_registrar(): void
    {
        // Simulem que algun usuari envia les seves dades al registre
        $response = $this->postJson('/api/register', [
            'name' => 'Usuari Prova',
            'email' => 'prova@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Comprovem que ens retorna un codi 201 (Creat)
        $response->assertStatus(201);

        // Comprovem que l'usuari s'ha guardat realment a la base de dades
        $this->assertDatabaseHas('users', [
            'email' => 'prova@test.com',
        ]);
    }
}