<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alquiler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PefilAlquilere;
use Maatwebsite\Excel\Facades\Excel;

class PerfilController extends Controller
{
public function index()
{
    $user            = Auth::user();
    $alquileres      = Alquiler::with('producto')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();
    $totalAlquileres = $alquileres->count();
    $activos         = $alquileres->where('estado', 'activo')->count();
    $gastado         = $alquileres->sum('total');

    // NUEVO
    $favoritos       = $user->productosFavoritos()->get();
    $totalFavoritos  = $favoritos->count();

    return view('user.perfil', compact(
        'alquileres',
        'totalAlquileres',
        'activos',
        'gastado',
        'favoritos',      // NUEVO
        'totalFavoritos'  // NUEVO
    ));
}    public function actualizar(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
        ]);

        Auth::user()->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('perfil_success', 'Datos actualizados correctamente.');
    }

    public function cambiarPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta.']);
        }

        Auth::user()->update([
            'password' => bcrypt($request->password),
        ]);

        return back()->with('perfil_success', 'Contraseña cambiada correctamente.');
    }

    public function cancelarAlquiler($id)
    {
        $alquiler = Alquiler::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $alquiler->update(['estado' => 'cancelado']);

        return back()->with('success', 'Alquiler cancelado correctamente.');
    }


      public function exportarPdf()
{
    $user       = Auth::user();
    $alquileres = Alquiler::with('producto')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.alquileres-pdf', compact('user', 'alquileres'));

    return $pdf->download('mis-alquileres-' . now()->format('Y-m-d') . '.pdf');
}

public function exportarExcel()
{
    return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\AlquileresExport(Auth::id()),
        'mis-alquileres-' . now()->format('Y-m-d') . '.xlsx'
    );
}



}