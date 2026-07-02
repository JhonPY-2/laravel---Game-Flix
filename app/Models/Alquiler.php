<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alquiler extends Model
{
    protected $table = 'alquileres'; // ← esto le dice el nombre correcto

    protected $fillable = [
        'user_id',
        'producto_id',
        'fecha_inicio',
        'fecha_fin',
        'dias',
        'total',
        'metodo_pago',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}