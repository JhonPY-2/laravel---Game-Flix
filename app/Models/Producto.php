<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'categoria',
        'genero',
        'plataforma',
        'tipo',
        'rating',
        'year',
        'precio',
        'stock',
        'imagen',
    ];

    public function alquileres()
    {
        return $this->hasMany(Alquiler::class);
    }
    public function resenas()
{
    return $this->hasMany(Resena::class, 'producto_id');
}
}