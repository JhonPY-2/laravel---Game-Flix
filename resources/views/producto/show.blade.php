@extends('layout.usuario')

@section('title', $producto->nombre)

@section('content')

{{-- NAVBAR --}}
<nav style="background:rgba(8,8,8,0.95);border-bottom:1px solid rgba(201,168,76,0.1);backdrop-filter:blur(20px);" class="sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/inicio" class="font-black text-2xl tracking-widest" style="font-family:'Bebas Neue',sans-serif;">
            <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
        </a>
        <div class="flex items-center gap-2">
            @auth
                <span class="text-sm mr-2" style="color:#6b6b6b;">{{ auth()->user()->name }}</span>
                @role('admin')
                    <a href="/admin" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                       onmouseout="this.style.background='transparent'">⚙ Gestión</a>
                @endrole
                @role('usuario')
                    <a href="/perfil" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                       onmouseout="this.style.background='transparent'">◎ Mi cuenta</a>
                @endrole
                <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                   style="background:#c9a84c;">Salir</a>
            @else
                <a href="/login" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                   style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                   onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                   onmouseout="this.style.background='transparent'">Ingresar</a>
                <a href="/registe" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                   style="background:#c9a84c;">Registrarse</a>
            @endauth
        </div>
    </div>
</nav>

{{-- HERO DEL PRODUCTO --}}
<div class="relative overflow-hidden" style="height:420px;background:#080808;">
    <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
         class="w-full h-full object-cover" style="opacity:0.25;">
    <div class="absolute inset-0" style="background:linear-gradient(to top,#080808 30%,transparent 100%);"></div>
    <div class="absolute inset-0" style="background:linear-gradient(to right,#080808 40%,transparent 100%);"></div>
    <div class="absolute right-32 top-1/2 -translate-y-1/2 rounded-full blur-3xl opacity-15"
         style="width:350px;height:350px;background:#c9a84c;"></div>
</div>

{{-- CONTENIDO PRINCIPAL --}}
<div style="background:#080808;" class="px-6 pb-16">
<div class="max-w-7xl mx-auto">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 -mt-48 relative z-10">

        {{-- POSTER --}}
        <div class="md:col-span-1">
            <div class="rounded-2xl overflow-hidden shadow-2xl sticky top-24"
                 style="border:1px solid rgba(201,168,76,0.15);">
                <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
                     class="w-full object-cover" style="aspect-ratio:3/4;">
            </div>
        </div>

        {{-- INFO --}}
        <div class="md:col-span-2 pt-48 md:pt-0 flex flex-col justify-end pb-4">

            {{-- BADGES --}}
            <div class="flex items-center gap-2 mb-4 flex-wrap">
                <span class="text-xs font-bold px-3 py-1 rounded-full text-black" style="background:#c9a84c;">
                    {{ $producto->categoria }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                      style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                    {{ $producto->plataforma }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                      style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                    {{ $producto->genero }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                      style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                    {{ $producto->year }}
                </span>
            </div>

            {{-- TÍTULO --}}
            <h1 class="font-black text-white leading-none mb-4"
                style="font-family:'Bebas Neue',sans-serif;font-size:clamp(40px,5vw,72px);">
                {{ strtoupper($producto->nombre) }}
            </h1>

            {{-- RATING --}}
            <div class="flex items-center gap-3 mb-6">
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl"
                     style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);">
                    <span class="text-yellow-400">★</span>
                    <span class="font-bold text-white text-sm">{{ $producto->rating }}</span>
                    <span class="text-xs" style="color:#6b6b6b;">/ 5.0</span>
                </div>
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl"
                     style="background:{{ $producto->stock > 0 ? 'rgba(22,163,74,0.1)' : 'rgba(239,68,68,0.1)' }};
                            border:1px solid {{ $producto->stock > 0 ? 'rgba(22,163,74,0.2)' : 'rgba(239,68,68,0.2)' }};">
                    <span class="w-1.5 h-1.5 rounded-full"
                          style="background:{{ $producto->stock > 0 ? '#4ade80' : '#f87171' }};"></span>
                    <span class="text-xs font-semibold"
                          style="color:{{ $producto->stock > 0 ? '#4ade80' : '#f87171' }};">
                        {{ $producto->stock > 0 ? 'Disponible' : 'Sin stock' }}
                    </span>
                </div>
                {{-- PROMEDIO RESEÑAS --}}
                @if($resenas->count() > 0)
                <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl"
                     style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.1);">
                    <span class="text-yellow-400 text-xs">★</span>
                    <span class="text-xs font-semibold text-white">{{ number_format($resenas->avg('puntuacion'), 1) }}</span>
                    <span class="text-xs" style="color:#3a3a3a;">({{ $resenas->count() }} {{ $resenas->count() === 1 ? 'reseña' : 'reseñas' }})</span>
                </div>
                @endif
            </div>

            {{-- PRECIO --}}
            <div class="flex items-end gap-2 mb-8">
                <p class="font-black text-4xl" style="color:#c9a84c;font-family:'Bebas Neue',sans-serif;">
                    ${{ number_format($producto->precio, 0, ',', '.') }}
                </p>
                <p class="text-sm mb-1" style="color:#6b6b6b;">COP / día</p>
            </div>

            {{-- BOTONES ALQUILAR Y FAVORITO --}}
            @auth
                @role('usuario')
                @if($producto->stock > 0)
                <a href="/alquilar/{{ $producto->id }}"
                   class="inline-flex items-center gap-3 px-8 py-4 rounded-xl text-sm font-bold text-black transition hover:brightness-110 mb-3"
                   style="background:#c9a84c;">
                    Alquilar ahora →
                </a>
                @else
                <div class="rounded-2xl p-6 mb-3 text-center"
                     style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.15);">
                    <p class="text-sm font-semibold" style="color:#f87171;">Este título no está disponible actualmente.</p>
                </div>
                @endif

                {{-- BOTÓN FAVORITO --}}
                <form method="POST" action="{{ route('favoritos.toggle', $producto->id) }}" class="mb-6">
                    @csrf
                    @php $esFavorito = auth()->user()->productosFavoritos->contains($producto->id); @endphp
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold transition"
                        style="border:1px solid {{ $esFavorito ? 'rgba(239,68,68,0.3)' : 'rgba(201,168,76,0.2)' }};
                               color:{{ $esFavorito ? '#f87171' : '#c9a84c' }};"
                        onmouseover="this.style.background='{{ $esFavorito ? 'rgba(239,68,68,0.08)' : 'rgba(201,168,76,0.08)' }}'"
                        onmouseout="this.style.background='transparent'">
                        {{ $esFavorito ? '♥ Guardado en favoritos' : '♡ Guardar en favoritos' }}
                    </button>
                </form>
                @endrole
            @else
            <div class="rounded-2xl p-6 mb-6 flex items-center justify-between gap-4"
                 style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">
                <div>
                    <p class="text-sm font-semibold text-white mb-1">¿Quieres alquilar este título?</p>
                    <p class="text-xs" style="color:#6b6b6b;">Inicia sesión o crea una cuenta gratis.</p>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <a href="/login" class="text-xs font-semibold px-4 py-2.5 rounded-xl transition"
                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                       onmouseover="this.style.background='rgba(201,168,76,0.08)'"
                       onmouseout="this.style.background='transparent'">Ingresar</a>
                    <a href="/registe" class="text-xs font-bold px-4 py-2.5 rounded-xl text-black transition hover:brightness-110"
                       style="background:#c9a84c;">Registrarse</a>
                </div>
            </div>
            @endauth

            {{-- DETALLES EXTRA --}}
            <div class="grid grid-cols-3 gap-3">
                @foreach([
                    ['label'=>'Tipo', 'value'=>$producto->tipo],
                    ['label'=>'Género', 'value'=>$producto->genero],
                    ['label'=>'Año', 'value'=>$producto->year],
                ] as $d)
                <div class="rounded-xl px-4 py-3 text-center"
                     style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.08);">
                    <p class="text-xs mb-1" style="color:#3a3a3a;">{{ $d['label'] }}</p>
                    <p class="text-xs font-semibold text-white">{{ $d['value'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ======================== RESEÑAS ======================== --}}
    <div class="mt-16">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-1 h-7 rounded-full" style="background:#c9a84c;"></div>
            <h2 class="font-black text-2xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                RESEÑAS
            </h2>
            @if($resenas->count() > 0)
            <span class="text-xs px-3 py-1 rounded-full font-semibold"
                  style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);color:#c9a84c;">
                {{ $resenas->count() }} {{ $resenas->count() === 1 ? 'reseña' : 'reseñas' }}
            </span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- FORMULARIO NUEVA RESEÑA --}}
            @auth
            @role('usuario')
            @php $miResena = $resenas->firstWhere('user_id', auth()->id()); @endphp
            <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                    <p class="text-sm font-bold text-white">
                        {{ $miResena ? 'Tu reseña' : 'Dejar una reseña' }}
                    </p>
                </div>

                @if(session('resena_success'))
                <div class="px-4 py-3 rounded-xl mb-4 text-xs"
                     style="background:rgba(22,163,74,0.08);border:1px solid rgba(22,163,74,0.2);color:#4ade80;">
                    {{ session('resena_success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('resenas.store', $producto->id) }}">
                    @csrf
                    {{-- ESTRELLAS --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold tracking-wide mb-3" style="color:#6b6b6b;">PUNTUACIÓN</label>
                        <div class="flex gap-2" id="stars">
                            @for($i = 1; $i <= 5; $i++)
                            <button type="button" onclick="setPuntuacion({{ $i }})"
                                class="star-btn text-2xl transition"
                                data-value="{{ $i }}"
                                style="color:{{ $miResena && $miResena->puntuacion >= $i ? '#c9a84c' : '#3a3a3a' }};">
                                ★
                            </button>
                            @endfor
                        </div>
                        <input type="hidden" name="puntuacion" id="puntuacion-input"
                               value="{{ $miResena->puntuacion ?? '' }}">
                        @error('puntuacion')
                        <p class="text-xs mt-1" style="color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- COMENTARIO --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">COMENTARIO (opcional)</label>
                        <textarea name="comentario" rows="3" placeholder="¿Qué te pareció este título?"
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition resize-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">{{ $miResena->comentario ?? '' }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-3 rounded-xl text-xs font-bold text-black transition hover:brightness-110"
                        style="background:#c9a84c;">
                        {{ $miResena ? 'Actualizar reseña' : '✓ Publicar reseña' }}
                    </button>
                </form>
            </div>
            @endrole
            @endauth

            {{-- LISTA DE RESEÑAS --}}
            <div class="space-y-4 {{ auth()->check() && auth()->user()->hasRole('usuario') ? '' : 'md:col-span-2' }}">
                @forelse($resenas as $resena)
                <div class="rounded-2xl p-5 transition"
                     style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.08);"
                     onmouseover="this.style.borderColor='rgba(201,168,76,0.15)'"
                     onmouseout="this.style.borderColor='rgba(201,168,76,0.08)'">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3">
                            {{-- Avatar --}}
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black text-black flex-shrink-0"
                                 style="background:#c9a84c;">
                                {{ strtoupper(substr($resena->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $resena->user->name }}</p>
                                <p class="text-xs" style="color:#3a3a3a;">{{ $resena->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            {{-- Estrellas --}}
                            <div class="flex gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                <span class="text-sm" style="color:{{ $i <= $resena->puntuacion ? '#c9a84c' : '#3a3a3a' }};">★</span>
                                @endfor
                            </div>
                            {{-- Botón eliminar (dueño o admin) --}}
                            @auth
                            @if(auth()->id() === $resena->user_id || auth()->user()->hasRole('admin'))
                            <form method="POST" action="{{ route('resenas.destroy', $resena->id) }}">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-xs px-2 py-1 rounded-lg transition ml-2"
                                    style="color:#f87171;border:1px solid rgba(239,68,68,0.2);"
                                    onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                    onmouseout="this.style.background='transparent'">
                                    ✕
                                </button>
                            </form>
                            @endif
                            @endauth
                        </div>
                    </div>
                    @if($resena->comentario)
                    <p class="text-sm leading-relaxed" style="color:#6b6b6b;">{{ $resena->comentario }}</p>
                    @endif
                </div>
                @empty
                <div class="rounded-2xl p-10 text-center"
                     style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.08);">
                    <p class="text-2xl mb-3">★</p>
                    <p class="text-sm" style="color:#3a3a3a;">Sé el primero en dejar una reseña.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RELACIONADOS --}}
    @if($relacionados->count() > 0)
    <div class="mt-16">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-1 h-7 rounded-full" style="background:#c9a84c;"></div>
            <h2 class="font-black text-2xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                TAMBIÉN TE PUEDE GUSTAR
            </h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @foreach($relacionados as $r)
            <a href="/producto/{{ $r->id }}"
               class="group rounded-2xl overflow-hidden transition gold-glow"
               style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $r->imagen }}" alt="{{ $r->nombre }}"
                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(8,8,8,0.8) 0%,transparent 60%);"></div>
                    <div class="absolute top-2.5 right-2.5 flex items-center gap-1 px-2 py-1 rounded-full"
                         style="background:rgba(0,0,0,0.6);backdrop-filter:blur(8px);">
                        <span class="text-yellow-400 text-xs">★</span>
                        <span class="text-white text-xs font-semibold">{{ $r->rating }}</span>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-xs mb-1" style="color:#3a3a3a;">{{ $r->genero }}</p>
                    <p class="text-sm font-semibold text-white truncate mb-2">{{ $r->nombre }}</p>
                    <p class="text-xs font-bold" style="color:#c9a84c;">
                        ${{ number_format($r->precio, 0, ',', '.') }}<span class="font-normal" style="color:#3a3a3a;">/día</span>
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
</div>

<script>
function setPuntuacion(valor) {
    document.getElementById('puntuacion-input').value = valor;
    document.querySelectorAll('.star-btn').forEach(btn => {
        btn.style.color = btn.dataset.value <= valor ? '#c9a84c' : '#3a3a3a';
    });
}
</script>

@endsection