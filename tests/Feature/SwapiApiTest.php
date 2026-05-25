<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SwapiApiTest extends TestCase
{
    /**
     * Prueba 1: Simular que la API de Akabab responde con éxito
     */
    public function test_la_api_falsa_responde_con_personajes()
    {
        Http::fake([
            'akabab.github.io/starwars-api/api/all.json' => Http::response([
                [
                    'name' => 'Falso Skywalker',
                    'homeworld' => 'tatooine',
                    'image' => 'https://vignette.wikia.nocookie.net/starwars/images/2/20/LukeSkywalker.png',
                    'mass' => 77
                ]
            ], 200)
        ]);

        // Ahora evaluamos la ruta correcta donde vive la API
        $response = $this->get('/personajes');

        $response->assertStatus(200);
    }

    /**
     * Prueba 2: Simular que la API de Akabab se cae
     */
    public function test_la_aplicacion_maneja_el_error_si_la_api_se_cae()
    {
        Http::fake([
            'akabab.github.io/starwars-api/api/all.json' => Http::response(null, 500)
        ]);

        // Evaluamos la ruta correcta
        $response = $this->get('/personajes');

        $response->assertStatus(500);
    }
}
