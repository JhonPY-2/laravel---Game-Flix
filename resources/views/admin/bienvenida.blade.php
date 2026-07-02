@extends('layout.admin')

@section('title', 'Inicio')

@section('content')

{{-- NAVBAR --}}
<nav style="background:rgba(8,8,8,0.98);border-bottom:1px solid rgba(201,168,76,0.12);backdrop-filter:blur(20px);" class="sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/admin/bienvenida" class="font-black text-2xl tracking-widest" style="font-family:'Bebas Neue',sans-serif;">
            <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
        </a>
        <div class="flex items-center gap-3">
            <span class="text-sm" style="color:#6b6b6b;">{{ auth()->user()->name }}</span>
            <a href="/admin" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
               style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
               onmouseover="this.style.background='rgba(201,168,76,0.1)'"
               onmouseout="this.style.background='transparent'">⚙ Panel</a>
            <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
               style="background:#c9a84c;">Salir</a>
        </div>
    </div>
</nav>

{{-- HERO CON VIDEO --}}
<div class="relative overflow-hidden" style="height:600px;background:#080808;">

    {{-- VIDEO DE FONDO --}}
    <video autoplay muted loop playsinline
           class="absolute inset-0 w-full h-full object-cover"
           style="opacity:0.55;">
        <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
    </video>

    {{-- OVERLAYS --}}
    <div class="absolute inset-0" style="background:linear-gradient(105deg,#080808 40%,transparent 100%);"></div>
    <div class="absolute inset-0" style="background:linear-gradient(to top,#080808 0%,transparent 50%);"></div>
    <div class="absolute inset-0" style="background:rgba(8,8,8,0.3);"></div>

    {{-- CÍRCULO DECORATIVO --}}
    <div class="absolute right-24 top-1/2 -translate-y-1/2 rounded-full opacity-10 blur-3xl"
         style="width:400px;height:400px;background:radial-gradient(circle,#c9a84c,transparent);"></div>

    {{-- CONTENIDO --}}
    <div class="absolute inset-0 flex flex-col justify-center px-16 max-w-4xl">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-px w-8" style="background:#c9a84c;"></div>
            <span class="text-xs font-semibold tracking-widest uppercase" style="color:#c9a84c;">Panel Administrativo</span>
        </div>
        <h1 class="font-black text-white leading-none mb-4"
            style="font-family:'Bebas Neue',sans-serif;font-size:clamp(48px,6vw,88px);">
            BIENVENIDO,<br><span style="color:#c9a84c;">{{ strtoupper(auth()->user()->name) }}</span>
        </h1>
        <p class="text-base max-w-md mb-10 leading-relaxed" style="color:#9a9a9a;">
            {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }} · GameFlix Admin
        </p>
        <div class="flex gap-3">
            <a href="/admin" class="text-xs font-bold px-7 py-3.5 rounded-xl text-black transition hover:brightness-110"
               style="background:#c9a84c;">
                Ir al panel →
            </a>
            <a href="/admin/productos/crear" class="text-xs font-semibold px-7 py-3.5 rounded-xl text-white transition"
               style="border:1px solid rgba(201,168,76,0.2);"
               onmouseover="this.style.background='rgba(201,168,76,0.05)'"
               onmouseout="this.style.background='transparent'">
                + Nuevo título
            </a>
        </div>
    </div>
</div>

{{-- STATS BAR --}}
<div style="background:#0f0f0f;border-top:1px solid rgba(201,168,76,0.08);border-bottom:1px solid rgba(201,168,76,0.08);">
    <div class="max-w-7xl mx-auto px-6 py-6 grid grid-cols-4 gap-4">
        @foreach([
            ['num' => \App\Models\Producto::count(),                              'label' => 'Títulos'],
            ['num' => \App\Models\Alquiler::where('estado','activo')->count(),     'label' => 'Alquileres activos'],
            ['num' => \App\Models\User::count(),                                  'label' => 'Usuarios'],
            ['num' => '$'.number_format(\App\Models\Alquiler::whereMonth('created_at', now()->month)->sum('total'),0,',','.'), 'label' => 'Ingresos del mes'],
        ] as $stat)
        <div class="text-center">
            <p class="font-black text-2xl" style="font-family:'Bebas Neue',sans-serif;color:#c9a84c;">
                {{ $stat['num'] }}
            </p>
            <p class="text-xs tracking-widest uppercase mt-1" style="color:#3a3a3a;">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- ACCESOS RÁPIDOS --}}
<div style="background:#080808;" class="py-14 px-6">
    <div class="max-w-7xl mx-auto">

        <div class="flex items-center gap-4 mb-8">
            <div class="w-1 h-8 rounded-full" style="background:#c9a84c;"></div>
            <div>
                <p class="text-xs tracking-widest uppercase mb-0.5" style="color:#3a3a3a;">Gestión</p>
                <h2 class="font-black text-3xl text-white" style="font-family:'Bebas Neue',sans-serif;">ACCESOS RÁPIDOS</h2>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-14">
            @foreach([
                ['icon'=>'◈', 'label'=>'Ver panel',       'sub'=>'Visión general',      'href'=>'/admin'],
                ['icon'=>'+', 'label'=>'Nuevo título',     'sub'=>'Agregar al catálogo', 'href'=>'/admin/productos/crear'],
                ['icon'=>'◳', 'label'=>'Alquileres',       'sub'=>'Gestionar alquileres','href'=>'/admin#alquileres'],
                ['icon'=>'◎', 'label'=>'Usuarios',         'sub'=>'Ver todos',           'href'=>'/admin#usuarios'],
            ] as $q)
            <a href="{{ $q['href'] }}"
               class="rounded-2xl p-6 transition gold-glow"
               style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                <span class="text-2xl mb-4 block" style="color:#c9a84c;">{{ $q['icon'] }}</span>
                <p class="text-sm font-bold text-white mb-1">{{ $q['label'] }}</p>
                <p class="text-xs" style="color:#3a3a3a;">{{ $q['sub'] }}</p>
            </a>
            @endforeach
        </div>

        {{-- ÚLTIMOS ALQUILERES --}}
        <div class="flex items-center gap-4 mb-6">
            <div class="w-1 h-8 rounded-full" style="background:#c9a84c;"></div>
            <h2 class="font-black text-3xl text-white" style="font-family:'Bebas Neue',sans-serif;">ACTIVIDAD RECIENTE</h2>
        </div>

        <div class="rounded-2xl overflow-hidden" style="border:1px solid rgba(201,168,76,0.1);">
            <table class="w-full">
                <thead>
                    <tr style="background:rgba(255,255,255,0.02);border-bottom:1px solid rgba(201,168,76,0.1);">
                        <th class="text-left text-xs font-semibold tracking-widest uppercase px-5 py-3.5" style="color:#3a3a3a;">Usuario</th>
                        <th class="text-left text-xs font-semibold tracking-widest uppercase px-4 py-3.5" style="color:#3a3a3a;">Producto</th>
                        <th class="text-left text-xs font-semibold tracking-widest uppercase px-4 py-3.5" style="color:#3a3a3a;">Total</th>
                        <th class="text-left text-xs font-semibold tracking-widest uppercase px-4 py-3.5" style="color:#3a3a3a;">Fecha</th>
                        <th class="text-left text-xs font-semibold tracking-widest uppercase px-4 py-3.5" style="color:#3a3a3a;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Alquiler::with(['user','producto'])->latest()->take(8)->get() as $a)
                    @php
                        $sc = ['activo'=>'#4ade80','pendiente'=>'#c9a84c','vencido'=>'#f87171','cancelado'=>'#f87171'];
                        $color = $sc[$a->estado] ?? '#6b6b6b';
                    @endphp
                    <tr class="border-b transition"
                        style="border-color:rgba(201,168,76,0.06);"
                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                        onmouseout="this.style.background='transparent'">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black text-black flex-shrink-0"
                                     style="background:#c9a84c;">
                                    {{ strtoupper(substr($a->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <p class="text-xs font-semibold text-white">{{ $a->user->name ?? '—' }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-white">{{ $a->producto->nombre ?? '—' }}</td>
                        <td class="px-4 py-3.5 text-xs font-bold" style="color:#c9a84c;">${{ number_format($a->total ?? 0,0,',','.') }}</td>
                        <td class="px-4 py-3.5 text-xs" style="color:#6b6b6b;">{{ $a->fecha_inicio ?? '—' }}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full" style="background:{{ $color }};"></span>
                                <span class="text-xs font-semibold" style="color:{{ $color }};">{{ ucfirst($a->estado) }}</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-16 text-xs" style="color:#3a3a3a;">Sin actividad reciente.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection