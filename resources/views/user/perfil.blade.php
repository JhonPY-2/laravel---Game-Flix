@extends('layout.usuario')

@section('title', 'Mi Cuenta')

@section('content')

    {{-- NAVBAR --}}
    <nav style="background:rgba(8,8,8,0.95);border-bottom:1px solid rgba(201,168,76,0.1);backdrop-filter:blur(20px);" class="sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/inicio" class="font-black text-2xl tracking-widest" style="font-family:'Bebas Neue',sans-serif;">
                <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
            </a>
            <div class="flex items-center gap-2">
                <span class="text-sm mr-2" style="color:#6b6b6b;">{{ auth()->user()->name }}</span>
                <a href="/inicio" class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                   style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                   onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                   onmouseout="this.style.background='transparent'">
                   Catálogo
                </a>
                <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                   style="background:#c9a84c;">
                    Salir
                </a>
            </div>
        </div>
    </nav>

    <div style="background:#080808;min-height:100vh;" class="px-6 py-10">
        <div class="max-w-5xl mx-auto">

            {{-- HEADER --}}
            <div class="rounded-2xl p-6 mb-6"
                 style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">
                <div class="flex items-center gap-6 mb-6">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-black text-black flex-shrink-0"
                         style="background:#c9a84c;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h1 class="text-lg font-bold text-white">{{ auth()->user()->name }}</h1>
                        <p class="text-sm" style="color:#6b6b6b;">{{ auth()->user()->email }}</p>
                        <p class="text-xs mt-1" style="color:#3a3a3a;">Miembro desde {{ auth()->user()->created_at->format('F Y') }}</p>
                    </div>
                </div>

                {{-- STATS --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach([
                        ['icon'=>'📦', 'value'=>$totalAlquileres, 'label'=>'Alquileres'],
                        ['icon'=>'✅', 'value'=>$activos, 'label'=>'Activos'],
                        ['icon'=>'💰', 'value'=>'$'.number_format($gastado,0,',','.'), 'label'=>'Total gastado'],
                        ['icon'=>'♥', 'value'=>$totalFavoritos, 'label'=>'Favoritos'],
                    ] as $stat)
                    <div class="rounded-xl p-4 text-center"
                         style="background:rgba(201,168,76,0.04);border:1px solid rgba(201,168,76,0.1);">
                        <p class="text-xl mb-1">{{ $stat['icon'] }}</p>
                        <p class="font-black text-lg text-white" style="font-family:'Bebas Neue',sans-serif;">{{ $stat['value'] }}</p>
                        <p class="text-xs tracking-widest uppercase" style="color:#3a3a3a;">{{ $stat['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- TABS --}}
            <div class="flex gap-1 mb-6 p-1 rounded-xl w-fit" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                @foreach([
                    ['id'=>'alquileres','label'=>'Mis Alquileres'],
                    ['id'=>'favoritos','label'=>'♥ Favoritos'],
                    ['id'=>'perfil','label'=>'Editar Cuenta'],
                ] as $tab)
                <button onclick="showTab('{{ $tab['id'] }}', this)"
                    class="tab-btn text-xs font-semibold px-5 py-2.5 rounded-lg transition"
                    style="{{ $tab['id'] === 'alquileres' ? 'background:#c9a84c;color:#000;' : 'color:#6b6b6b;' }}">
                    {{ $tab['label'] }}
                </button>
                @endforeach
            </div>

            {{-- MIS ALQUILERES --}}
            <div id="tab-alquileres" class="tab-content">

                {{-- BOTONES EXPORTAR --}}
                <div class="flex gap-3 mb-5">
                    <a href="{{ route('perfil.exportar.pdf') }}"
                       class="flex items-center gap-2 text-xs font-bold px-4 py-2.5 rounded-xl transition"
                       style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                       onmouseover="this.style.background='rgba(239,68,68,0.15)'"
                       onmouseout="this.style.background='rgba(239,68,68,0.1)'">
                        ↓ Exportar PDF
                    </a>
                    <a href="{{ route('perfil.exportar.excel') }}"
                       class="flex items-center gap-2 text-xs font-bold px-4 py-2.5 rounded-xl transition"
                       style="background:rgba(22,163,74,0.1);border:1px solid rgba(22,163,74,0.2);color:#4ade80;"
                       onmouseover="this.style.background='rgba(22,163,74,0.15)'"
                       onmouseout="this.style.background='rgba(22,163,74,0.1)'">
                        ↓ Exportar Excel
                    </a>
                </div>

                {{-- FILTROS --}}
                <div class="flex gap-3 mb-5">
                    <select class="text-xs px-4 py-2.5 rounded-xl outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                        <option>Todos los estados</option>
                        <option>Activo</option>
                        <option>Vencido</option>
                        <option>Pendiente</option>
                    </select>
                    <input type="text" placeholder="Buscar producto..."
                        class="flex-1 text-xs px-4 py-2.5 rounded-xl outline-none text-white"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.4)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    <button class="text-xs font-bold px-5 py-2.5 rounded-xl text-black" style="background:#c9a84c;">
                        Buscar
                    </button>
                </div>

                <div class="grid gap-3">
                    @forelse($alquileres as $alquiler)
                    <div class="rounded-2xl overflow-hidden grid transition gold-glow"
                         style="grid-template-columns:130px 1fr;background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                        <div class="overflow-hidden">
                            <img src="{{ $alquiler->producto->imagen }}" alt="{{ $alquiler->producto->nombre }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-5 flex justify-between items-center gap-4">
                            <div>
                                <p class="text-xs tracking-widest uppercase mb-1" style="color:#3a3a3a;">{{ $alquiler->producto->categoria }}</p>
                                <p class="font-semibold text-white mb-2">{{ $alquiler->producto->nombre }}</p>
                                <p class="text-xs mb-1" style="color:#6b6b6b;">
                                    {{ $alquiler->fecha_inicio }} → {{ $alquiler->fecha_fin }}
                                </p>
                                <p class="text-xs mb-3" style="color:#6b6b6b;">
                                    Total: <span style="color:#c9a84c;font-weight:600;">${{ number_format($alquiler->total, 0, ',', '.') }}</span>
                                </p>
                                @php
                                    $colors = [
                                        'activo'    => ['bg'=>'rgba(22,163,74,0.1)','border'=>'rgba(22,163,74,0.2)','text'=>'#4ade80'],
                                        'vencido'   => ['bg'=>'rgba(239,68,68,0.1)','border'=>'rgba(239,68,68,0.2)','text'=>'#f87171'],
                                        'cancelado' => ['bg'=>'rgba(239,68,68,0.1)','border'=>'rgba(239,68,68,0.2)','text'=>'#f87171'],
                                        'pendiente' => ['bg'=>'rgba(201,168,76,0.1)','border'=>'rgba(201,168,76,0.2)','text'=>'#c9a84c'],
                                    ];
                                    $c = $colors[$alquiler->estado] ?? $colors['pendiente'];
                                @endphp
                                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                                      style="background:{{ $c['bg'] }};border:1px solid {{ $c['border'] }};color:{{ $c['text'] }};">
                                    {{ ucfirst($alquiler->estado) }}
                                </span>
                            </div>
                            <div>
                                @if($alquiler->estado === 'activo' || $alquiler->estado === 'pendiente')
                                <button onclick="confirmarCancelacion({{ $alquiler->id }}, '{{ $alquiler->producto->nombre }}')"
                                    class="text-xs font-semibold px-4 py-2 rounded-lg transition"
                                    style="border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                                    onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                    onmouseout="this.style.background='transparent'">
                                    Cancelar
                                </button>
                                @else
                                <span class="text-xs" style="color:#3a3a3a;">No cancelable</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-20 rounded-2xl" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                        <p class="text-4xl mb-4">🎮</p>
                        <p class="text-sm mb-5" style="color:#6b6b6b;">No tienes alquileres aún.</p>
                        <a href="/inicio" class="text-xs font-bold px-6 py-3 rounded-xl text-black" style="background:#c9a84c;">
                            Explorar catálogo
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- FAVORITOS --}}
            <div id="tab-favoritos" class="tab-content hidden">
                @if($favoritos->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach($favoritos as $producto)
                    <div class="group relative rounded-2xl overflow-hidden transition-all duration-300 gold-glow"
                         style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                        <form method="POST" action="{{ route('favoritos.toggle', $producto->id) }}"
                              class="absolute top-2.5 right-2.5 z-10">
                            @csrf
                            <button type="submit"
                                class="w-8 h-8 rounded-full flex items-center justify-center text-sm transition"
                                style="background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);color:#c9a84c;border:1px solid rgba(201,168,76,0.3);"
                                onmouseover="this.style.color='#f87171';this.style.borderColor='rgba(239,68,68,0.3)'"
                                onmouseout="this.style.color='#c9a84c';this.style.borderColor='rgba(201,168,76,0.3)'">
                                ♥
                            </button>
                        </form>
                        <div class="relative h-56 overflow-hidden">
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
                                <p class="font-black text-sm" style="color:#c9a84c;">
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
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-20 rounded-2xl" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <p class="text-4xl mb-4">♡</p>
                    <p class="text-sm mb-5" style="color:#6b6b6b;">No tienes favoritos guardados aún.</p>
                    <a href="/inicio" class="text-xs font-bold px-6 py-3 rounded-xl text-black" style="background:#c9a84c;">
                        Explorar catálogo
                    </a>
                </div>
                @endif
            </div>

            {{-- EDITAR PERFIL --}}
            <div id="tab-perfil" class="tab-content hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- DATOS PERSONALES --}}
                    <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">
                        @if(session('perfil_success'))
                        <div class="px-4 py-3 rounded-xl mb-5 text-sm" style="background:rgba(22,163,74,0.08);border:1px solid rgba(22,163,74,0.2);color:#4ade80;">
                            {{ session('perfil_success') }}
                        </div>
                        @endif
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                            <h2 class="text-sm font-bold text-white">Datos personales</h2>
                        </div>
                        <form method="POST" action="/perfil/actualizar" class="space-y-4">
                            @csrf @method('PATCH')
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">NOMBRE</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}" required
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CORREO</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" required
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                                @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">TELÉFONO</label>
                                <input type="tel" name="phone" value="{{ auth()->user()->phone ?? '' }}" placeholder="+57 300 000 0000"
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                            <button type="submit" class="w-full py-3 rounded-xl text-xs font-bold text-black transition hover:brightness-110" style="background:#c9a84c;">
                                Guardar cambios
                            </button>
                        </form>
                    </div>

                    {{-- CAMBIAR CONTRASEÑA --}}
                    <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.12);">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                            <h2 class="text-sm font-bold text-white">Seguridad</h2>
                        </div>
                        <form method="POST" action="/perfil/password" class="space-y-4">
                            @csrf @method('PATCH')
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CONTRASEÑA ACTUAL</label>
                                <input type="password" name="current_password" placeholder="••••••••" required
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                                @error('current_password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">NUEVA CONTRASEÑA</label>
                                <input type="password" name="password" placeholder="••••••••" required
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CONFIRMAR</label>
                                <input type="password" name="password_confirmation" placeholder="••••••••" required
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                            @error('password') <p class="text-red-400 text-xs">{{ $message }}</p> @enderror
                            <button type="submit" class="w-full py-3 rounded-xl text-xs font-bold text-black transition hover:brightness-110" style="background:#c9a84c;">
                                Actualizar contraseña
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL CANCELAR --}}
    <div id="modal-cancelar" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4" style="background:rgba(0,0,0,0.8);backdrop-filter:blur(8px);">
        <div class="w-full max-w-sm rounded-2xl p-8 relative" style="background:#0f0f0f;border:1px solid rgba(201,168,76,0.2);">
            <button onclick="document.getElementById('modal-cancelar').classList.add('hidden')"
                class="absolute top-4 right-4 w-8 h-8 rounded-lg flex items-center justify-center text-sm transition"
                style="background:rgba(255,255,255,0.05);color:#6b6b6b;"
                onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b6b6b'">✕</button>
            <p class="text-xs tracking-widest uppercase mb-2" style="color:#c9a84c;">Confirmar acción</p>
            <h2 class="text-lg font-bold text-white mb-2">¿Cancelar alquiler?</h2>
            <p id="modal-cancelar-texto" class="text-sm mb-6" style="color:#6b6b6b;">¿Estás seguro?</p>
            <div class="flex gap-3">
                <button onclick="document.getElementById('modal-cancelar').classList.add('hidden')"
                    class="flex-1 py-2.5 rounded-xl text-xs font-semibold transition"
                    style="background:rgba(255,255,255,0.05);color:#6b6b6b;"
                    onmouseover="this.style.background='rgba(255,255,255,0.08)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                    Volver
                </button>
                <form id="form-cancelar" method="POST" style="flex:1;">
                    @csrf @method('PATCH')
                    <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold transition"
                        style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                        onmouseover="this.style.background='rgba(239,68,68,0.15)'"
                        onmouseout="this.style.background='rgba(239,68,68,0.1)'">
                        Sí, cancelar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(name, btn) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.style.background = 'transparent';
                b.style.color = '#6b6b6b';
            });
            document.getElementById('tab-' + name).classList.remove('hidden');
            btn.style.background = '#c9a84c';
            btn.style.color = '#000';
        }

        function confirmarCancelacion(id, nombre) {
            document.getElementById('modal-cancelar-texto').textContent = `¿Cancelar el alquiler de "${nombre}"?`;
            document.getElementById('form-cancelar').action = `/alquileres/${id}/cancelar`;
            document.getElementById('modal-cancelar').classList.remove('hidden');
        }
    </script>

@endsection