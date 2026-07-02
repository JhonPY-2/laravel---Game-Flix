<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alquiler;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Resena;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\AlquileresExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
 public function index()
{
    $totalUsuarios   = User::count();
    $totalProductos  = Producto::count();
    $totalAlquileres = Alquiler::count();
    $ingresos        = Alquiler::sum('total');
    $alquileres      = Alquiler::with(['user', 'producto'])->latest()->take(10)->get();
    $productos       = Producto::all();
    $usuarios        = User::withCount('alquileres')->get();
    $todosAlquileres = Alquiler::with(['user', 'producto'])->latest()->get();
    $totalResenas  = Resena::count();
    $todasResenas  = Resena::with(['user', 'producto'])->latest()->get();

    return view('admin.admin', compact(
        'totalUsuarios',
        'totalProductos',
        'totalAlquileres',
        'ingresos',
        'alquileres',
        'productos',
        'usuarios',
        'todosAlquileres',
          'totalResenas',   // NUEVO
        'todasResenas'    // NUEVO
    ));
}

  public function storeProducto(Request $request)
{
    $request->validate([
        'nombre'    => 'required|string|max:255',
        'categoria' => 'required|string',
        'genero'    => 'required|string',
        'plataforma'=> 'required|string',
        'tipo'      => 'required|string',
        'rating'    => 'required|numeric|min:0|max:5',
        'year'      => 'required|integer',
        'precio'    => 'required|integer',
        'stock'     => 'required|integer',
        'imagen'    => 'nullable',
        'imagen_file' => 'nullable|image|max:2048',
    ]);

    $imagenPath = null;

    if ($request->hasFile('imagen_file')) {
        $imagenPath = $request->file('imagen_file')->store('productos', 'public');
        $imagenPath = asset('storage/' . $imagenPath);
    } elseif ($request->imagen) {
        $imagenPath = $request->imagen;
    }

    Producto::create([
        'nombre'    => $request->nombre,
        'categoria' => $request->categoria,
        'genero'    => $request->genero,
        'plataforma'=> $request->plataforma,
        'tipo'      => $request->tipo,
        'rating'    => $request->rating,
        'year'      => $request->year,
        'precio'    => $request->precio,
        'stock'     => $request->stock,
        'imagen'    => $imagenPath,
    ]);

    return back()->with('success', 'Producto agregado correctamente.');
}

   public function editProducto($id)
{
    $producto = Producto::findOrFail($id);
    return view('admin.productos.editar', compact('producto'));
}

   public function updateProducto(Request $request, $id)
{
    $request->validate([
        'nombre'    => 'required|string|max:255',
        'categoria' => 'required|string',
        'genero'    => 'required|string',
        'plataforma'=> 'required|string',
        'tipo'      => 'required|string',
        'rating'    => 'required|numeric|min:0|max:5',
        'year'      => 'required|integer',
        'precio'    => 'required|integer',
        'stock'     => 'required|integer',
        'imagen'    => 'nullable',
        'imagen_file' => 'nullable|image|max:2048',
    ]);

    $producto = Producto::findOrFail($id);
    $imagenPath = $producto->imagen;

    if ($request->hasFile('imagen_file')) {
        $imagenPath = $request->file('imagen_file')->store('productos', 'public');
        $imagenPath = asset('storage/' . $imagenPath);
    } elseif ($request->imagen) {
        $imagenPath = $request->imagen;
    }

    $producto->update([
        'nombre'    => $request->nombre,
        'categoria' => $request->categoria,
        'genero'    => $request->genero,
        'plataforma'=> $request->plataforma,
        'tipo'      => $request->tipo,
        'rating'    => $request->rating,
        'year'      => $request->year,
        'precio'    => $request->precio,
        'stock'     => $request->stock,
        'imagen'    => $imagenPath,
    ]);

    return redirect()->route('admin')->with('success', 'Producto actualizado correctamente.');
}
    public function destroyProducto($id)
    {
        Producto::findOrFail($id)->delete();
        return back()->with('success', 'Producto eliminado correctamente.');
    }

    public function cancelarAlquiler($id)
    {
        Alquiler::findOrFail($id)->update(['estado' => 'cancelado']);
        return back()->with('success', 'Alquiler cancelado correctamente.');
    }

    public function destroyUsuario($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Usuario eliminado correctamente.');
    }

    public function createProducto()
{
    return view('admin.productos.crear');
}

public function bienvenida()
{
    return view('admin.bienvenida');
}



public function descargarPdf($id)
{
    $alquiler = \App\Models\Alquiler::with('user', 'producto')->findOrFail($id);
    $pdf = Pdf::loadView('pdf.alquiler-pdf', compact('alquiler'));
    return $pdf->download('alquiler-#' . $alquiler->id . '.pdf');
}




public function exportarExcel()
{
    return Excel::download(new AlquileresExport, 'alquileres.xlsx');
}
}