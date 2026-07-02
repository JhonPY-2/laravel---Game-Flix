@extends('layout.app')

@section('title', 'Ingresar')

@section('content')

<div class="min-h-screen flex" style="background:#080808;">

    {{-- LADO IZQUIERDO --}}
    <div class="hidden md:flex w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=800&q=80"
             alt="Gaming" class="w-full h-full object-cover" style="opacity:0.3;">
        <div class="absolute inset-0" style="background:linear-gradient(to right,#080808 0%,transparent 100%);"></div>
        <div class="absolute inset-0" style="background:linear-gradient(to top,#080808 0%,transparent 60%);"></div>

        {{-- GLOW --}}
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 rounded-full blur-3xl opacity-20"
             style="width:300px;height:300px;background:#c9a84c;"></div>

        <div class="absolute bottom-12 left-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-px w-6" style="background:#c9a84c;"></div>
                <span class="text-xs tracking-widest uppercase" style="color:#c9a84c;">Acceso exclusivo</span>
            </div>
            <h2 class="font-black text-white leading-none" style="font-family:'Bebas Neue',sans-serif;font-size:52px;">
                BIENVENIDO<br>DE <span style="color:#c9a84c;">VUELTA</span>
            </h2>
            <p class="text-sm mt-3 max-w-xs" style="color:#6b6b6b;">
                Tu catálogo premium te espera. Miles de títulos listos para alquilar.
            </p>
        </div>
    </div>

    {{-- LADO DERECHO --}}
    <div class="w-full md:w-1/2 flex items-center justify-center px-8 py-12">
        <div class="w-full max-w-sm">

            <a href="/inicio" class="font-black text-2xl tracking-widest mb-10 block" style="font-family:'Bebas Neue',sans-serif;">
                <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
            </a>

            <h1 class="text-2xl font-bold text-white mb-1">Iniciar sesión</h1>
            <p class="text-sm mb-8" style="color:#6b6b6b;">Ingresa tus credenciales para continuar</p>

            @if ($errors->any())
            <div class="px-4 py-3 rounded-xl mb-5 text-sm" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#f87171;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/login" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CORREO ELECTRÓNICO</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required
                        class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CONTRASEÑA</label>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl text-sm font-bold text-black transition hover:brightness-110 mt-2"
                    style="background:#c9a84c;">
                    Ingresar →
                </button>
            </form>

            <div class="mt-6 pt-6" style="border-top:1px solid rgba(201,168,76,0.08);">
                <p class="text-sm text-center" style="color:#6b6b6b;">
                    ¿No tienes cuenta?
                    <a href="/registe" class="font-semibold ml-1 transition" style="color:#c9a84c;">Regístrate gratis</a>
                </p>
            </div>

        </div>
    </div>

</div>

@endsection