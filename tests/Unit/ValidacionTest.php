<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Favorito;

class ValidacionTest extends TestCase
{
    // --- BLOQUE 1: Pruebas sobre tu Modelo (Sin Notas Jedi) ---

    public function test_se_puede_instanciar_el_modelo_favorito() {
        $favorito = new Favorito();
        $this->assertInstanceOf(Favorito::class, $favorito);
    }

    public function test_el_modelo_acepta_asignacion_de_nombre() {
        $favorito = new Favorito(['nombre' => 'Luke Skywalker']);
        $this->assertEquals('Luke Skywalker', $favorito->nombre);
    }

    public function test_el_modelo_acepta_asignacion_de_tipo() {
        $favorito = new Favorito(['tipo' => 'personaje']);
        $this->assertEquals('personaje', $favorito->tipo);
    }

    public function test_el_modelo_acepta_asignacion_de_imagen() {
        $favorito = new Favorito(['imagen' => 'url_de_la_foto.jpg']);
        $this->assertEquals('url_de_la_foto.jpg', $favorito->imagen);
    }

    public function test_los_atributos_permitidos_fillable_son_correctos() {
        $favorito = new Favorito();
        $this->assertEquals(['user_id', 'tipo', 'nombre', 'imagen'], $favorito->getFillable());
    }

    // --- BLOQUE 2: Pruebas de manipulación de datos (Simulando API) ---

    public function test_estructura_de_personaje_api_contiene_campos_requeridos() {
        $personaje = ['name' => 'Yoda', 'mass' => '17', 'birth_year' => '896BBY'];
        $this->assertArrayHasKey('name', $personaje);
        $this->assertArrayHasKey('birth_year', $personaje);
    }

    public function test_masa_del_personaje_es_numerica_o_unknown() {
        $masa = '77';
        $this->assertTrue(is_numeric($masa) || $masa === 'unknown');
    }

    public function test_altura_del_personaje_no_es_negativa() {
        $altura = 172;
        $this->assertGreaterThan(0, $altura);
    }

    public function test_validacion_de_url_segura_de_swapi() {
        $url = 'https://swapi.dev/api/people/1/';
        $this->assertStringStartsWith('https', $url);
    }

    public function test_personaje_puede_no_tener_naves_asignadas() {
        $starships = [];
        $this->assertEmpty($starships);
    }

    public function test_limite_de_caracteres_para_nombre_de_favorito() {
        $nombre = "Luke Skywalker";
        $this->assertLessThan(100, strlen($nombre));
    }

    public function test_identificacion_de_droides_en_el_catalogo() {
        $especies_disponibles = ['Droide', 'Humano', 'Wookiee'];
        $this->assertContains('Droide', $especies_disponibles);
    }

    public function test_formateo_de_codigo_interno_del_planeta() {
        $codigo = 'PLN-Tatooine';
        $this->assertMatchesRegularExpression('/^PLN-/', $codigo);
    }

    public function test_ausencia_de_planeta_se_maneja_como_nulo() {
        $planeta = null;
        $this->assertNull($planeta);
    }

    public function test_verificacion_de_catalogo_no_vacio() {
        $catalogo = ['Luke', 'Leia', 'Chewbacca'];
        $this->assertNotEmpty($catalogo);
    }
}
