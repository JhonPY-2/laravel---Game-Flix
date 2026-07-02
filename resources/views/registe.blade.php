@extends('layout.app')

@section('title', 'Crear cuenta')

@section('content')

<div class="min-h-screen flex" style="background:#080808;">

    {{-- LADO IZQUIERDO --}}
    <div class="hidden md:flex w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=800&q=80"
             alt="Gaming" class="w-full h-full object-cover" style="opacity:0.25;">
        <div class="absolute inset-0" style="background:linear-gradient(to right,#080808 0%,transparent 100%);"></div>
        <div class="absolute inset-0" style="background:linear-gradient(to top,#080808 0%,transparent 60%);"></div>

        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 rounded-full blur-3xl opacity-20"
             style="width:300px;height:300px;background:#c9a84c;"></div>

        <div class="absolute bottom-12 left-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-px w-6" style="background:#c9a84c;"></div>
                <span class="text-xs tracking-widest uppercase" style="color:#c9a84c;">Únete hoy</span>
            </div>
            <h2 class="font-black text-white leading-none" style="font-family:'Bebas Neue',sans-serif;font-size:52px;">
                ACCESO<br><span style="color:#c9a84c;">PREMIUM</span>
            </h2>
            <p class="text-sm mt-3 max-w-xs" style="color:#6b6b6b;">
                Crea tu cuenta y accede al catálogo más exclusivo de videojuegos y películas.
            </p>

            {{-- BENEFICIOS --}}
            <div class="mt-6 space-y-2">
                @foreach(['Catálogo completo de títulos', 'Alquiler flexible por días', 'Cancelación en cualquier momento'] as $b)
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold" style="color:#c9a84c;">✓</span>
                    <span class="text-xs" style="color:#6b6b6b;">{{ $b }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- LADO DERECHO --}}
    <div class="w-full md:w-1/2 flex items-center justify-center px-8 py-12">
        <div class="w-full max-w-sm">

            <a href="/inicio" class="font-black text-2xl tracking-widest mb-10 block" style="font-family:'Bebas Neue',sans-serif;">
                <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
            </a>

            <h1 class="text-2xl font-bold text-white mb-1">Crear cuenta</h1>
            <p class="text-sm mb-8" style="color:#6b6b6b;">Completa tus datos para comenzar</p>

            @if ($errors->any())
            <div class="px-4 py-3 rounded-xl mb-5 text-sm" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#f87171;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/registe" class="space-y-4" id="form-registro">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">NOMBRE</label>
                        <input type="text" name="name" placeholder="Juan" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">APELLIDO</label>
                        <input type="text" name="lastname" placeholder="Pérez" value="{{ old('lastname') }}"
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CORREO ELECTRÓNICO</label>
                    <input type="email" name="email" placeholder="tucorreo@ejemplo.com" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">
                        TELÉFONO <span style="color:#3a3a3a;">(opcional)</span>
                    </label>
                    <input type="tel" name="phone" placeholder="+57 300 000 0000" value="{{ old('phone') }}"
                        class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CONTRASEÑA</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror

                        <ul id="password-requisitos" class="mt-2 space-y-1" style="list-style:none;padding:0;">
                            <li id="req-length"  class="req-item">Mínimo 8 caracteres</li>
                            <li id="req-mayus"   class="req-item">Al menos una mayúscula</li>
                            <li id="req-minus"   class="req-item">Al menos una minúscula</li>
                            <li id="req-numero"  class="req-item">Al menos un número</li>
                            <li id="req-simbolo" class="req-item">Al menos un carácter especial (@#$%...)</li>
                        </ul>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CONFIRMAR</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">

                        <p id="req-match" class="req-item mt-2">Las contraseñas coinciden</p>
                    </div>
                </div>

                <button type="submit" id="btn-submit"
                    class="w-full py-3 rounded-xl text-sm font-bold text-black transition mt-2"
                    style="background:#c9a84c;">
                    Crear cuenta →
                </button>
            </form>

            <div class="mt-6 pt-6" style="border-top:1px solid rgba(201,168,76,0.08);">
                <p class="text-sm text-center" style="color:#6b6b6b;">
                    ¿Ya tienes cuenta?
                    <a href="/login" class="font-semibold ml-1" style="color:#c9a84c;">Inicia sesión</a>
                </p>
            </div>

        </div>
    </div>

</div>

<style>
    .req-item {
        font-size: 12px;
        color: #6b6b6b;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .req-item::before {
        content: "○";
        font-size: 10px;
    }
    .req-item.cumplido {
        color: #c9a84c;
    }
    .req-item.cumplido::before {
        content: "✓";
        color: #c9a84c;
        font-weight: bold;
    }

    #btn-submit:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
    #btn-submit:not(:disabled):hover {
        filter: brightness(1.1);
    }
</style>

<script>
    const passwordInput = document.getElementById('password');
    const confirmInput  = document.getElementById('password_confirmation');
    const btnSubmit     = document.getElementById('btn-submit');

    const requisitos = {
        length:  { regex: /.{8,}/,        el: document.getElementById('req-length') },
        mayus:   { regex: /[A-Z]/,        el: document.getElementById('req-mayus') },
        minus:   { regex: /[a-z]/,        el: document.getElementById('req-minus') },
        numero:  { regex: /[0-9]/,        el: document.getElementById('req-numero') },
        simbolo: { regex: /[^A-Za-z0-9]/, el: document.getElementById('req-simbolo') },
    };

    function marcarCumplido(el, cumplido) {
        el.classList.toggle('cumplido', cumplido);
    }

    function validarTodo() {
        const valor = passwordInput.value;
        let todosCumplidos = true;

        for (const key in requisitos) {
            const { regex, el } = requisitos[key];
            const cumple = regex.test(valor);
            marcarCumplido(el, cumple);
            if (!cumple) todosCumplidos = false;
        }

        const coincide = validarCoincidencia();

        btnSubmit.disabled = !(todosCumplidos && coincide);
    }

    function validarCoincidencia() {
        const reqMatch = document.getElementById('req-match');
        const coincide = passwordInput.value.length > 0 &&
                          passwordInput.value === confirmInput.value;
        marcarCumplido(reqMatch, coincide);
        return coincide;
    }

    passwordInput.addEventListener('input', validarTodo);
    confirmInput.addEventListener('input', validarTodo);

    // Estado inicial: botón deshabilitado hasta que se cumplan los requisitos
    btnSubmit.disabled = true;
</script>
@endsection