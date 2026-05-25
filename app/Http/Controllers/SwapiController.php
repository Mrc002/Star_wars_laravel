<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator; // Importamos el Paginador

class SwapiController extends Controller
{
    // 1. Mostrar Catálogo de Personajes (Akabab API - Paginado de 12 en 12)
    public function personajes(Request $request)
    {
        // Traemos todos los personajes
        $respuesta = Http::withoutVerifying()->get('https://akabab.github.io/starwars-api/api/all.json');
        $datos = $respuesta->json();

        // Configuración matemática de la paginación
        $paginaActual = $request->input('page', 1);
        $porPagina = 12;

        // Cortamos el arreglo para sacar solo los 12 que corresponden a la página actual
        $items = array_slice($datos, ($paginaActual - 1) * $porPagina, $porPagina);

        // Armamos el paginador para enviarlo a la vista
        $personajes = new LengthAwarePaginator(
            $items, count($datos), $porPagina, $paginaActual,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('personajes', compact('personajes'));
    }

    // 2. Mostrar Catálogo de Planetas (SWAPI API - Paginado nativo de 10 en 10)
    public function planetas(Request $request)
    {
        $paginaActual = $request->input('page', 1);

        // SWAPI es distinta, ya nos da los planetas paginados desde su servidor
        $respuesta = Http::withoutVerifying()->get('https://swapi.dev/api/planets/?page=' . $paginaActual);
        $datos = $respuesta->json();

        $planetas = new LengthAwarePaginator(
            $datos['results'], $datos['count'], 10, $paginaActual,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('planetas', compact('planetas'));
    }
}
