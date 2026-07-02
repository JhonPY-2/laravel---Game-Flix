@extends('layout.usuario')

@section('title', 'Alquilar — ' . $producto->nombre)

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
                @role('usuario')
                    <a href="/perfil" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                       onmouseout="this.style.background='transparent'">◎ Mi cuenta</a>
                @endrole
                <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                   style="background:#c9a84c;">Salir</a>
            @endauth
        </div>
    </div>
</nav>

<div style="background:#080808;min-height:100vh;" class="px-6 py-10">
<div class="max-w-5xl mx-auto">

    {{-- BREADCRUMB --}}
    <div class="flex items-center gap-2 mb-8 text-xs" style="color:#3a3a3a;">
        <a href="/inicio" style="color:#6b6b6b;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color='#6b6b6b'">Inicio</a>
        <span>›</span>
        <a href="/producto/{{ $producto->id }}" style="color:#6b6b6b;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color='#6b6b6b'">{{ $producto->nombre }}</a>
        <span>›</span>
        <span style="color:#c9a84c;">Alquilar</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

        {{-- POSTER + INFO --}}
        <div class="md:col-span-2 space-y-4">
            <div class="rounded-2xl overflow-hidden" style="border:1px solid rgba(201,168,76,0.15);">
                <img src="{{ $producto->imagen }}" alt="{{ $producto->nombre }}"
                     class="w-full object-cover" style="aspect-ratio:3/4;">
            </div>
            <div class="rounded-2xl p-5" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full text-black mb-3 inline-block" style="background:#c9a84c;">
                    {{ $producto->categoria }}
                </span>
                <h2 class="font-black text-white text-xl mb-1" style="font-family:'Bebas Neue',sans-serif;">
                    {{ strtoupper($producto->nombre) }}
                </h2>
                <p class="text-xs mb-3" style="color:#6b6b6b;">{{ $producto->genero }} · {{ $producto->plataforma }} · {{ $producto->year }}</p>
                <div class="flex items-center gap-2">
                    <span class="text-yellow-400 text-sm">★</span>
                    <span class="text-white text-sm font-semibold">{{ $producto->rating }}</span>
                    <span class="text-xs" style="color:#3a3a3a;">/ 5.0</span>
                </div>
            </div>
        </div>

        {{-- FORMULARIO --}}
        <div class="md:col-span-3">
            <div class="rounded-2xl p-7" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">

                <div class="flex items-center gap-3 mb-7">
                    <div class="w-1 h-6 rounded-full" style="background:#c9a84c;"></div>
                    <div>
                        <p class="text-xs tracking-widest uppercase" style="color:#3a3a3a;">Confirmar</p>
                        <h1 class="text-lg font-bold text-white">Detalles del alquiler</h1>
                    </div>
                </div>

                @if ($errors->any())
                <div class="px-4 py-3 rounded-xl mb-5 text-sm" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#f87171;">
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="/alquilar/{{ $producto->id }}" class="space-y-5">
                    @csrf

                    {{-- FECHA --}}
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">FECHA DE INICIO</label>
                        <input type="date" name="fecha_inicio" required
                            min="{{ date('Y-m-d') }}"
                            max="{{ date('Y-12-31') }}"
                            value="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color-scheme:dark;"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'"
                            oninput="validarFecha(this)"
                            onchange="validarFecha(this)">
                        @error('fecha_inicio') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- DÍAS --}}
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CANTIDAD DE DÍAS</label>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="cambiarDias(-1)"
                                class="w-10 h-10 rounded-xl flex items-center justify-center text-lg font-bold transition flex-shrink-0"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#c9a84c;"
                                onmouseover="this.style.background='rgba(201,168,76,0.08)'"
                                onmouseout="this.style.background='rgba(255,255,255,0.03)'">−</button>
                            <input type="number" name="dias" id="dias-input" value="1" min="1" max="30" required
                                class="flex-1 px-4 py-3 rounded-xl text-sm text-white text-center outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'"
                                oninput="validarDias(this)">
                            <button type="button" onclick="cambiarDias(1)"
                                class="w-10 h-10 rounded-xl flex items-center justify-center text-lg font-bold transition flex-shrink-0"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#c9a84c;"
                                onmouseover="this.style.background='rgba(201,168,76,0.08)'"
                                onmouseout="this.style.background='rgba(255,255,255,0.03)'">+</button>
                        </div>
                    </div>

                    {{-- MÉTODO DE PAGO --}}
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">MÉTODO DE PAGO</label>
                        <div class="grid grid-cols-2 gap-2" id="metodos-pago">
                            @foreach(['efectivo'=>'💵 Efectivo','tarjeta'=>'💳 Tarjeta','nequi'=>'🟣 Nequi','daviplata'=>'🔴 Daviplata','pse'=>'🏦 PSE','crypto'=>'₿ Crypto'] as $val => $label)
                            <label class="metodo-label flex items-center gap-2 px-4 py-3 rounded-xl cursor-pointer transition"
                                   style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);"
                                   onmouseover="this.style.borderColor='rgba(201,168,76,0.3)'"
                                   onmouseout="actualizarMetodo()">
                                <input type="radio" name="metodo_pago" value="{{ $val }}" class="hidden" {{ $val === 'efectivo' ? 'checked' : '' }} onchange="actualizarMetodo()">
                                <span class="text-xs font-semibold" style="color:#9a9a9a;">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- RESUMEN --}}
                    <div class="rounded-xl p-5 space-y-3" style="background:rgba(201,168,76,0.04);border:1px solid rgba(201,168,76,0.12);">
                        <div class="flex justify-between text-xs">
                            <span style="color:#6b6b6b;">Precio por día</span>
                            <span class="text-white">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs" id="fila-dias">
                            <span style="color:#6b6b6b;">Días</span>
                            <span class="text-white" id="resumen-dias">1</span>
                        </div>
                        <div class="h-px" style="background:rgba(201,168,76,0.1);"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold" style="color:#6b6b6b;">TOTAL</span>
                            <span id="total-display" class="font-black text-2xl" style="color:#c9a84c;font-family:'Bebas Neue',sans-serif;">
                                ${{ number_format($producto->precio, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-4 rounded-xl text-sm font-bold text-black transition hover:brightness-110"
                        style="background:#c9a84c;">
                        Confirmar alquiler →
                    </button>

                    <a href="/producto/{{ $producto->id }}"
                       class="w-full py-3 rounded-xl text-xs font-semibold transition flex items-center justify-center"
                       style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.08);color:#6b6b6b;"
                       onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b6b6b'">
                        ← Volver al producto
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<script>
const precioDia = {{ $producto->precio }};

function validarDias(input) {
    let valor = input.value;

    // Elimina cualquier caracter que no sea número
    valor = valor.replace(/[^0-9]/g, '');

    if (valor !== '') {
        let numero = parseInt(valor, 10);
        if (numero > 30) numero = 30;
        if (numero < 1) numero = 1;
        input.value = numero;
    } else {
        input.value = '';
    }

    calcularTotal();
}

function validarFecha(input) {
    // Mientras el usuario escribe una fecha incompleta, el valor llega vacío: no validar todavía
    if (!input.value) return;

    const minimo = input.min;
    const maximo = input.max;

    if (minimo && input.value < minimo) {
        input.value = minimo;
    } else if (maximo && input.value > maximo) {
        input.value = maximo;
    }
}

function calcularTotal() {
    const dias = Math.max(1, Math.min(30, parseInt(document.getElementById('dias-input').value) || 1));
    document.getElementById('total-display').textContent = '$' + (precioDia * dias).toLocaleString('es-CO');
    document.getElementById('resumen-dias').textContent = dias;
}

function cambiarDias(delta) {
    const input = document.getElementById('dias-input');
    const nuevo = Math.max(1, Math.min(30, (parseInt(input.value) || 1) + delta));
    input.value = nuevo;
    calcularTotal();
}

function actualizarMetodo() {
    document.querySelectorAll('.metodo-label').forEach(label => {
        const radio = label.querySelector('input[type=radio]');
        label.style.borderColor = radio.checked ? 'rgba(201,168,76,0.5)' : 'rgba(201,168,76,0.1)';
        label.style.background = radio.checked ? 'rgba(201,168,76,0.08)' : 'rgba(255,255,255,0.02)';
        label.querySelector('span').style.color = radio.checked ? '#c9a84c' : '#9a9a9a';
    });
}

// Inicializar estado de métodos de pago
actualizarMetodo();
</script>

@endsection