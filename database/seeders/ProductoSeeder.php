<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre'    => 'God of War Ragnarök',
                'categoria' => 'Videojuego',
                'genero'    => 'Acción / Aventura',
                'plataforma'=> 'PS5',
                'tipo'      => 'game',
                'rating'    => 4.9,
                'year'      => 2022,
                'precio'    => 8000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=400&q=80',
            ],
            [
                'nombre'    => 'Spider-Man 2',
                'categoria' => 'Videojuego',
                'genero'    => 'Acción / Superhéroes',
                'plataforma'=> 'PS5',
                'tipo'      => 'new',
                'rating'    => 4.8,
                'year'      => 2023,
                'precio'    => 9000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1627856013091-fed6dc2ef3b7?w=400&q=80',
            ],
            [
                'nombre'    => 'Halo Infinite',
                'categoria' => 'Videojuego',
                'genero'    => 'FPS / Ciencia Ficción',
                'plataforma'=> 'Xbox',
                'tipo'      => 'game',
                'rating'    => 4.5,
                'year'      => 2021,
                'precio'    => 7000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=400&q=80',
            ],
            [
                'nombre'    => 'Final Fantasy XVI',
                'categoria' => 'Videojuego',
                'genero'    => 'RPG / Fantasía',
                'plataforma'=> 'PS5',
                'tipo'      => 'game',
                'rating'    => 4.7,
                'year'      => 2023,
                'precio'    => 8500,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1601784551446-20c9e07cdbdb?w=400&q=80',
            ],
            [
                'nombre'    => 'Dune: Parte Dos',
                'categoria' => 'Película',
                'genero'    => 'Ciencia Ficción / Épica',
                'plataforma'=> '4K',
                'tipo'      => 'movie',
                'rating'    => 4.8,
                'year'      => 2024,
                'precio'    => 5000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400&q=80',
            ],
            [
                'nombre'    => 'Oppenheimer',
                'categoria' => 'Película',
                'genero'    => 'Drama / Historia',
                'plataforma'=> '4K',
                'tipo'      => 'movie',
                'rating'    => 4.9,
                'year'      => 2023,
                'precio'    => 5000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?w=400&q=80',
            ],
            [
                'nombre'    => 'Poor Things',
                'categoria' => 'Película',
                'genero'    => 'Drama / Fantasía',
                'plataforma'=> 'HD',
                'tipo'      => 'movie',
                'rating'    => 4.6,
                'year'      => 2023,
                'precio'    => 4500,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=400&q=80',
            ],
            [
                'nombre'    => 'Killers of the Flower Moon',
                'categoria' => 'Película',
                'genero'    => 'Drama / Crimen',
                'plataforma'=> '4K',
                'tipo'      => 'movie',
                'rating'    => 4.7,
                'year'      => 2023,
                'precio'    => 5000,
                'stock'     => 5,
                'imagen'    => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=400&q=80',
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}