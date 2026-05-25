<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorito;

class FavoritoController extends Controller
{
    // Mostrar los favoritos privados del usuario logueado
    public function index()
    {
        // Buscamos solo los registros que pertenezcan al ID del usuario actual
        $favoritos = Favorito::where('user_id', auth()->id())->get();

        return view('favoritos', [
            'notas' => $favoritos
        ]);
    }

    // Guardar un nuevo favorito desde los catálogos de la API
    // Guardar un nuevo favorito desde los catálogos de la API
    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:personaje,planeta',
            'nombre' => 'required|string',
        ]);

        // REGLA NUEVA: Buscamos si el usuario ya tiene este nombre guardado
        $yaExiste = Favorito::where('user_id', auth()->id())
            ->where('nombre', $request->nombre)
            ->exists();

        // Si ya existe, detenemos la ejecución y regresamos a la página
        if ($yaExiste) {
            return redirect()->back();
        }

        // Si no existe, lo creamos normalmente
        Favorito::create([
            'user_id' => auth()->id(),
            'tipo' => $request->tipo,
            'nombre' => $request->nombre,
            'imagen' => $request->imagen,
        ]);

        return redirect()->back();
    }

    // Borrar de favoritos
    public function destroy($id)
    {
        // Aseguramos que el usuario solo pueda borrar un favorito si realmente le pertenece
        $favorito = Favorito::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $favorito->delete();

        return redirect()->back();
    }
}
