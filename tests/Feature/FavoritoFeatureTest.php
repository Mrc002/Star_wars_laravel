<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class FavoritoFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_de_favoritos_carga_correctamente_para_usuarios()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/favoritos');

        $response->assertStatus(200);
    }

    public function test_el_usuario_puede_guardar_un_favorito()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/favoritos', [
            'tipo' => 'personaje',
            'nombre' => 'Han Solo',
            'imagen' => 'url_de_foto.jpg'
        ]);

        $this->assertContains($response->status(), [200, 302]);

        $this->assertDatabaseHas('favoritos', [
            'user_id' => $user->id,
            'nombre' => 'Han Solo',
            'tipo' => 'personaje'
        ]);
    }

    /**
     * Prueba 3 (NUEVA): Evitar duplicados en favoritos
     */
    public function test_el_usuario_no_puede_guardar_un_favorito_duplicado()
    {
        $user = User::factory()->create();

        // 1. Guardamos a Han Solo por primera vez
        $this->actingAs($user)->post('/favoritos', [
            'tipo' => 'personaje',
            'nombre' => 'Han Solo',
            'imagen' => 'url_de_foto.jpg'
        ]);

        // 2. Intentamos guardar exactamente a Han Solo otra vez
        $this->actingAs($user)->post('/favoritos', [
            'tipo' => 'personaje',
            'nombre' => 'Han Solo',
            'imagen' => 'url_de_foto.jpg'
        ]);

        // 3. Verificamos que la base de datos haya bloqueado el segundo intento
        // y solo exista 1 registro en total, no 2.
        $this->assertDatabaseCount('favoritos', 1);
    }
}
