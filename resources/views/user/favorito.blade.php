@extends('layout.usuario')

@section('title', 'Mis Favoritos')

@section('content')

{{-- NAVBAR --}}
<nav style="background:rgba(8,8,8,0.95);border-bottom:1px solid rgba(201,168,76,0.1);backdrop-filter:blur(20px);" class="sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/inicio" class="font-black text-2xl tracking-widest" style="font-family:'Bebas Neue',sans-serif;">
            <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="text-sm mr-2" style="color:#6b6b6b;">{{ auth()->user()->name }}</span>
            <a href="/perfil" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
               style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
               onmouseover="this.style.background='rgba(201,168,76,0.1)'"
               onmouseout="this.style.background='transparent'">
               ◎ Mi cuenta
            </a>
            <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
               style="background:#c9a84c;">
                Salir
            </a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<div style="background:#080808;border-bottom:1px solid rgba(201,168,76,0.08);" class="px-6 py-10">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center gap-3 mb-1">
            <div class="h-px w-6" style="background:#c9a84c;"></div>
            <span class="text-xs tracking-widest uppercase" style="color:#c9a84c;">Mi colección</span>
        </div>
        <div class="flex items-end justify-between">
            <h1 class="font-black text-4xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                MIS <span style="color:#c9a84c;">FAVORITOS</span>
            </h1>
            <span class="text-sm" style="color:#3a3a3a;">{{ $favoritos->count() }} {{ $favoritos->count() === 1 ? 'título' : 'títulos' }}</span>
        </div>
    </div>
</div>

{{-- CONTENIDO --}}
<div style="background:#080808;min-height:80vh;" class="px-6 py-10">
    <div class="max-w-7xl mx-auto">

        @if(session('success'))
        <div class="px-4 py-3 rounded-xl mb-6 text-sm"
             style="background:rgba(22,163,74,0.08);border:1px solid rgba(22,163,74,0.2);color:#4ade80;">
            {{ session('success') }}
        </div>
        @endif

        @forelse($favoritos as $producto)

        {{-- Separador de categoría --}}
        @if($loop->first || $favoritos[$loop->index - 1]->categoria !== $producto->categoria)
        <div class="flex items-center gap-4 {{ $loop->first ? '' : 'mt-12' }} mb-6">
            <div class="w-1 h-7 rounded-full" style="background:#c9a84c;"></div>
            <h2 class="font-black text-2xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                {{ strtoupper($producto->categoria === 'Videojuego' ? '🎮 Videojuegos' : '🎬 Películas') }}
            </h2>
            <div class="flex-1 h-px" style="background:rgba(201,168,76,0.08);"></div>
        </div>
        @endif

        @if($loop->first || $favoritos[$loop->index - 1]->categoria !== $producto->categoria)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-4" id="grid-{{ $producto->categoria }}">
        @endif

            <div class="group relative rounded-2xl overflow-hidden transition-all duration-300"
                 style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">

                {{-- Botón quitar favorito --}}
                <form method="POST" action="{{ route('favoritos.toggle', $producto->id) }}"
                      class="absolute top-2.5 right-2.5 z-10">
                    @csrf
                    <button type="submit"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-sm transition"
                        style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);color:#c9a84c;border:1px solid rgba(201,168,76,0.3);"
                        title="Quitar de favoritos"
                        onmouseover="this.style.background='rgba(239,68,68,0.2)';this.style.color='#f87171'"
                        onmouseout="this.style.background='rgba(0,0,0,0.7)';this.style.color='#c9a84c'">
                        ♥
                    </button>
                </form>

                <div class="relative h-72 overflow-hidden">
                    <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(8,8,8,0.9) 0%,transparent 60%);"></div>
                    <span class="absolute top-2.5 left-2.5 text-xs font-bold px-2.5 py-1 rounded-full"
                          style="background:#c9a84c;color:#000;">
                        {{ $producto->plataforma }}
                    </span>
                    <div class="absolute bottom-2.5 left-2.5 flex items-center gap-1 px-2 py-1 rounded-full"
                         style="background:rgba(0,0,0,0.6);backdrop-filter:blur(8px);">
                        <span class="text-yellow-400 text-xs">★</span>
                        <span class="text-white text-xs font-semibold">{{ $producto->rating }}</span>
                    </div>
                </div>

                <div class="p-4">
                    <p class="text-xs mb-1" style="color:#3a3a3a;">{{ $producto->genero }}</p>
                    <p class="font-semibold text-white text-sm mb-3 truncate">{{ $producto->nombre }}</p>
                    <div class="flex items-center justify-between">
                        <p class="font-black text-base" style="color:#c9a84c;">
                            ${{ number_format($producto->precio, 0, ',', '.') }}
                            <span class="text-xs font-normal" style="color:#3a3a3a;">/día</span>
                        </p>
                        <a href="/producto/{{ $producto->id }}"
                           class="text-xs font-bold px-3 py-1.5 rounded-lg text-black transition hover:brightness-110"
                           style="background:#c9a84c;">
                            Ver
                        </a>
                    </div>

                    {{-- Estado stock --}}
                    <div class="mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full"
                              style="background:{{ $producto->stock > 0 ? '#4ade80' : '#f87171' }};"></span>
                        <span class="text-xs" style="color:{{ $producto->stock > 0 ? '#4ade80' : '#f87171' }};">
                            {{ $producto->stock > 0 ? 'Disponible' : 'Sin stock' }}
                        </span>
                    </div>
                </div>
            </div>

        {{-- Cerrar grid cuando cambia categoría o es el último --}}
        @if($loop->last || $favoritos[$loop->index + 1]->categoria !== $producto->categoria)
        </div>
        @endif

        @empty
        {{-- ESTADO VACÍO --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <p class="text-5xl mb-6">♡</p>
            <h2 class="font-black text-2xl text-white mb-2" style="font-family:'Bebas Neue',sans-serif;">
                AÚN NO TIENES FAVORITOS
            </h2>
            <p class="text-sm mb-8" style="color:#3a3a3a;">
                Guarda tus títulos favoritos para encontrarlos fácilmente.
            </p>
            <a href="/inicio"
               class="text-xs font-bold px-7 py-3.5 rounded-xl text-black transition hover:brightness-110"
               style="background:#c9a84c;">
                Explorar catálogo →
            </a>
        </div>
        @endforelse

    </div>
</div>

@endsection