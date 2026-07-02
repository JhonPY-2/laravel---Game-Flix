@extends('layout.usuario')

@section('title', 'Inicio')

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
                           onmouseout="this.style.background='transparent'">
                           ⚙ Gestión
                        </a>
                    @endrole
                    @role('usuario')
                        <a href="{{ route('favoritos.index') }}"
                           class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                           style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                           onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                           onmouseout="this.style.background='transparent'">
                           ♥ Favoritos
                        </a>
                        <a href="/perfil" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                           style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                           onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                           onmouseout="this.style.background='transparent'">
                           ◎ Mi cuenta
                        </a>
                    @endrole
                    <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                       style="background:#c9a84c;">
                        Salir
                    </a>
                @else
                    <a href="/login" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                       onmouseout="this.style.background='transparent'">
                       Ingresar
                    </a>
                    <a href="/registe" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                       style="background:#c9a84c;">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO CON VIDEO --}}
    <div class="relative overflow-hidden" style="height:600px;background:#080808;">
        <video autoplay muted loop playsinline
               class="absolute inset-0 w-full h-full object-cover"
               style="opacity:0.55;">
            <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0" style="background:linear-gradient(105deg,#080808 40%,transparent 100%);"></div>
        <div class="absolute inset-0" style="background:linear-gradient(to top,#080808 0%,transparent 50%);"></div>
        <div class="absolute inset-0" style="background:rgba(8,8,8,0.3);"></div>
        <div class="absolute right-24 top-1/2 -translate-y-1/2 rounded-full opacity-10 blur-3xl"
             style="width:400px;height:400px;background:radial-gradient(circle,#c9a84c,transparent);"></div>
        <div class="absolute inset-0 flex flex-col justify-center px-16 max-w-4xl">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-px w-8" style="background:#c9a84c;"></div>
                <span class="text-xs font-semibold tracking-widest uppercase" style="color:#c9a84c;">Catálogo Premium 2026</span>
            </div>
            <h1 class="font-black text-white leading-none mb-6"
                style="font-family:'Bebas Neue',sans-serif;font-size:clamp(56px,7vw,100px);">
                EL LUJO DE<br><span style="color:#c9a84c;-webkit-text-stroke:1px #c9a84c;">JUGAR</span>
            </h1>
            <p class="text-base max-w-md mb-10 leading-relaxed" style="color:#9a9a9a;">
                Accede al catálogo más exclusivo de videojuegos y películas. Experiencias premium al alcance de tu mano.
            </p>
            <div class="flex gap-3">
                <a href="#catalogo"
                   class="text-xs font-bold px-7 py-3.5 rounded-xl text-black transition hover:brightness-110"
                   style="background:#c9a84c;">
                    Explorar catálogo
                </a>
                <a href="/registe"
                   class="text-xs font-semibold px-7 py-3.5 rounded-xl text-white transition"
                   style="border:1px solid rgba(201,168,76,0.2);"
                   onmouseover="this.style.background='rgba(201,168,76,0.05)'"
                   onmouseout="this.style.background='transparent'">
                    Crear cuenta gratis
                </a>
            </div>
        </div>
    </div>

    {{-- STATS BAR --}}
    <div style="background:#0f0f0f;border-top:1px solid rgba(201,168,76,0.08);border-bottom:1px solid rgba(201,168,76,0.08);">
        <div class="max-w-7xl mx-auto px-6 py-6 grid grid-cols-4 gap-4">
            @foreach([
                ['num' => $videojuegos->count() + $peliculas->count(), 'label' => 'Títulos'],
                ['num' => $videojuegos->count(), 'label' => 'Videojuegos'],
                ['num' => $peliculas->count(), 'label' => 'Películas'],
                ['num' => '24/7', 'label' => 'Disponible'],
            ] as $stat)
            <div class="text-center">
                <p class="font-black text-2xl" style="font-family:'Bebas Neue',sans-serif;color:#c9a84c;">
                    +{{ $stat['num'] }}
                </p>
                <p class="text-xs tracking-widest uppercase mt-1" style="color:#3a3a3a;">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="sticky top-16 z-40" style="background:rgba(8,8,8,0.98);border-bottom:1px solid rgba(201,168,76,0.08);backdrop-filter:blur(20px);">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center gap-2">
            <button onclick="filtrar('todos')" id="btn-todos"
                class="filtro-btn text-xs font-semibold px-5 py-2 rounded-full transition"
                style="background:#c9a84c;color:#000;">
                Todos
            </button>
            <button onclick="filtrar('Videojuego')" id="btn-Videojuego"
                class="filtro-btn text-xs font-semibold px-5 py-2 rounded-full transition"
                style="background:transparent;color:#6b6b6b;border:1px solid rgba(201,168,76,0.15);">
                🎮 Videojuegos
            </button>
            <button onclick="filtrar('Película')" id="btn-Película"
                class="filtro-btn text-xs font-semibold px-5 py-2 rounded-full transition"
                style="background:transparent;color:#6b6b6b;border:1px solid rgba(201,168,76,0.15);">
                🎬 Películas
            </button>
        </div>
    </div>

    {{-- CATÁLOGO --}}
    <div style="background:#080808;" class="py-14 px-6" id="catalogo">
        <div class="max-w-7xl mx-auto">

            {{-- VIDEOJUEGOS --}}
            <div class="mb-16">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-1 h-8 rounded-full" style="background:#c9a84c;"></div>
                        <div>
                            <p class="text-xs tracking-widest uppercase mb-0.5" style="color:#3a3a3a;">Colección</p>
                            <h2 class="font-black text-3xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                                VIDEOJUEGOS
                            </h2>
                        </div>
                    </div>
                    <a href="#" class="text-xs tracking-widest uppercase font-semibold" style="color:#c9a84c;">Ver todos →</a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($videojuegos as $producto)
                    <div class="producto-card group relative rounded-2xl overflow-hidden transition-all duration-300 gold-glow cursor-pointer"
                         data-categoria="Videojuego"
                         style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                        <div class="relative overflow-hidden" style="height:280px;">
                            <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
                                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(8,8,8,0.97) 0%,rgba(8,8,8,0.3) 50%,transparent 100%);"></div>
                            <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-full" style="background:#c9a84c;color:#000;">
                                {{ $producto->plataforma }}
                            </span>
                            <div class="absolute top-3 right-3 flex items-center gap-1 px-2 py-1 rounded-full" style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);">
                                <span class="text-yellow-400 text-xs">★</span>
                                <span class="text-white text-xs font-semibold">{{ $producto->rating }}</span>
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-3">
                                <p class="text-xs mb-0.5" style="color:#9a9a9a;">{{ $producto->genero }}</p>
                                <p class="font-bold text-white text-sm truncate">{{ $producto->nombre }}</p>
                            </div>
                        </div>
                        <div class="p-3 flex items-center justify-between">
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
                    </div>
                    @empty
                    <p style="color:#3a3a3a;">No hay videojuegos disponibles.</p>
                    @endforelse
                </div>
            </div>

            {{-- SEPARADOR --}}
            <div class="mb-16 flex items-center gap-4">
                <div class="flex-1 h-px" style="background:rgba(201,168,76,0.1);"></div>
                <span class="text-xs tracking-widest uppercase" style="color:#3a3a3a;">✦</span>
                <div class="flex-1 h-px" style="background:rgba(201,168,76,0.1);"></div>
            </div>

            {{-- PELÍCULAS --}}
            <div>
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-1 h-8 rounded-full" style="background:#c9a84c;"></div>
                        <div>
                            <p class="text-xs tracking-widest uppercase mb-0.5" style="color:#3a3a3a;">Colección</p>
                            <h2 class="font-black text-3xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                                PELÍCULAS
                            </h2>
                        </div>
                    </div>
                    <a href="#" class="text-xs tracking-widest uppercase font-semibold" style="color:#c9a84c;">Ver todas →</a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($peliculas as $producto)
                    <div class="producto-card group relative rounded-2xl overflow-hidden transition-all duration-300 gold-glow cursor-pointer"
                         data-categoria="Película"
                         style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                        <div class="relative overflow-hidden" style="height:280px;">
                            <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
                                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(8,8,8,0.97) 0%,rgba(8,8,8,0.3) 50%,transparent 100%);"></div>
                            <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-full" style="background:#c9a84c;color:#000;">
                                {{ $producto->plataforma }}
                            </span>
                            <div class="absolute top-3 right-3 flex items-center gap-1 px-2 py-1 rounded-full" style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);">
                                <span class="text-yellow-400 text-xs">★</span>
                                <span class="text-white text-xs font-semibold">{{ $producto->rating }}</span>
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 p-3">
                                <p class="text-xs mb-0.5" style="color:#9a9a9a;">{{ $producto->genero }}</p>
                                <p class="font-bold text-white text-sm truncate">{{ $producto->nombre }}</p>
                            </div>
                        </div>
                        <div class="p-3 flex items-center justify-between">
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
                    </div>
                    @empty
                    <p style="color:#3a3a3a;">No hay películas disponibles.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        function filtrar(categoria) {
            const cards = document.querySelectorAll('.producto-card');
            document.querySelectorAll('.filtro-btn').forEach(btn => {
                btn.style.background = 'transparent';
                btn.style.color = '#6b6b6b';
            });
            const btn = document.getElementById('btn-' + categoria);
            if (btn) { btn.style.background = '#c9a84c'; btn.style.color = '#000'; }
            cards.forEach(card => {
                card.style.display = (categoria === 'todos' || card.dataset.categoria === categoria) ? 'block' : 'none';
            });
        }

        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.opacity = '1';
                    e.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.05 });

        document.querySelectorAll('.producto-card').forEach((el, i) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = `opacity 0.5s ease ${i * 0.05}s, transform 0.5s ease ${i * 0.05}s`;
            observer.observe(el);
        });
    </script>

@endsection