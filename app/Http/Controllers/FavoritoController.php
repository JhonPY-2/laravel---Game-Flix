<?php

namespace App\Http\Controllers;

use App\Models\Favorito;
use App\Models\Producto;
use Illuminate\Http\Request;

class FavoritoController extends Controller
{
    public function index()
    {
        $favoritos = auth()->user()
            ->productosFavoritos()
            ->get();

        return view('user.favorito', compact('favoritos'));
    }

    public function toggle($productoId)
    {
        $user = auth()->user();
        $producto = Producto::findOrFail($productoId);

        $favorito = Favorito::where('user_id', $user->id)
            ->where('producto_id', $productoId)
            ->first();

        if ($favorito) {
            $favorito->delete();
            $mensaje = 'Eliminado de favoritos.';
        } else {
            Favorito::create([
                'user_id'     => $user->id,
                'producto_id' => $productoId,
            ]);
            $mensaje = 'Añadido a favoritos.';
        }

        return back()->with('success', $mensaje);
    }
}