<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;    
class InicioController extends Controller
{
  public function index()
{
    if (auth()->check() && auth()->user()->hasRole('admin')) {
        return redirect()->route('admin');
    }

    $videojuegos = Producto::where('categoria', 'Videojuego')->get();
    $peliculas   = Producto::where('categoria', 'Película')->get();

    return view('inicio', compact('videojuegos', 'peliculas'));
}

    public function verAlquiler($id)
    {
        $producto = Producto::findOrFail($id);
        return view('alquiler.index', compact('producto'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'dias'         => 'required|integer|min:1',
            'metodo_pago'  => 'required|string',
        ]);

        $producto    = Producto::findOrFail($id);
        $dias        = $request->dias;
        $fechaInicio = $request->fecha_inicio;
        $fechaFin    = date('Y-m-d', strtotime($fechaInicio . ' + ' . $dias . ' days'));
        $total       = $producto->precio * $dias;

        Alquiler::create([
            'user_id'      => Auth::id(),
            'producto_id'  => $producto->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin'    => $fechaFin,
            'dias'         => $dias,
            'total'        => $total,
            'metodo_pago'  => $request->metodo_pago,
            'estado'       => 'pendiente',
        ]);

        Mail::to(Auth::user()->email)->send(new \App\Mail\PostCreateMail(
    userName:       Auth::user()->name,
    productoNombre: $producto->nombre,
    fechaInicio:    $fechaInicio,
    fechaFin:       $fechaFin,
    dias:           $dias,
    total:          $total,
    metodoPago:     $request->metodo_pago,
));

        return redirect()->route('perfil')->with('success', '¡Alquiler confirmado correctamente!');
    }

public function show($id)
{
    $producto    = Producto::findOrFail($id);
    $relacionados = Producto::where('categoria', $producto->categoria)
                    ->where('id', '!=', $producto->id)
                    ->take(3)
                    ->get();
 
    // NUEVO
    $resenas = $producto->resenas()->with('user')->latest()->get();
 
    return view('producto.show', compact('producto', 'relacionados', 'resenas'));
}
}