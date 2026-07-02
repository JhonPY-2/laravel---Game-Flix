<?php

namespace App\Http\Controllers;

use App\Models\Resena;
use App\Models\Producto;
use Illuminate\Http\Request;

class ResenaController extends Controller
{
    public function store(Request $request, $productoId)
    {
        $request->validate([
            'puntuacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500',
        ]);

        Producto::findOrFail($productoId);

        // Una reseña por usuario por producto
        Resena::updateOrCreate(
            ['user_id' => auth()->id(), 'producto_id' => $productoId],
            ['puntuacion' => $request->puntuacion, 'comentario' => $request->comentario]
        );

        return back()->with('resena_success', 'Reseña guardada correctamente.');
    }

    public function destroy($id)
    {
        $resena = Resena::findOrFail($id);

        // Solo el dueño o admin puede eliminar
        if (auth()->id() !== $resena->user_id && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $resena->delete();
        return back()->with('success', 'Reseña eliminada.');
    }
}