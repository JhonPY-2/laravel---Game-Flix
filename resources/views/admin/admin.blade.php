@extends('layout.usuario')

@section('title', 'Gestión')

@section('content')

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
                   Ver sitio
                </a>
                <a href="/logout" class="text-xs font-bold px-4 py-2 rounded-lg text-black transition hover:brightness-110"
                   style="background:#c9a84c;">
                    Salir
                </a>
            </div>
        </div>
    </nav>

    <div style="background:#080808;min-height:100vh;" class="px-6 py-10">
        <div class="max-w-7xl mx-auto">

            {{-- HEADER --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-1">
                    <div class="h-px w-6" style="background:#c9a84c;"></div>
                    <span class="text-xs tracking-widest uppercase" style="color:#c9a84c;">Panel de control</span>
                </div>
                <h1 class="font-black text-4xl text-white" style="font-family:'Bebas Neue',sans-serif;">
                    GESTIÓN <span style="color:#c9a84c;">GAMEFLIX</span>
                </h1>
            </div>

            {{-- STATS --}}
            <div class="grid grid-cols-5 gap-4 mb-8">
                @foreach([
                    ['icon'=>'🎮','value'=>$totalProductos,'label'=>'Productos'],
                    ['icon'=>'👥','value'=>$totalUsuarios,'label'=>'Usuarios'],
                    ['icon'=>'📦','value'=>$totalAlquileres,'label'=>'Alquileres'],
                    ['icon'=>'💰','value'=>'$'.number_format($ingresos,0,',','.'),'label'=>'Ingresos'],
                    ['icon'=>'★','value'=>$totalResenas,'label'=>'Reseñas'],
                ] as $stat)
                <div class="rounded-2xl p-5 text-center transition gold-glow"
                     style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <p class="text-2xl mb-2">{{ $stat['icon'] }}</p>
                    <p class="font-black text-2xl text-white" style="font-family:'Bebas Neue',sans-serif;">{{ $stat['value'] }}</p>
                    <p class="text-xs tracking-widest uppercase mt-1" style="color:#3a3a3a;">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- TABS --}}
            <div class="flex gap-1 mb-6 p-1 rounded-xl w-fit" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                @foreach([
                    ['id'=>'actividad','label'=>'Actividad reciente'],
                    ['id'=>'productos','label'=>'Productos'],
                    ['id'=>'alquileres','label'=>'Alquileres'],
                    ['id'=>'usuarios','label'=>'Usuarios'],
                    ['id'=>'resenas','label'=>'★ Reseñas'],
                ] as $tab)
                <button onclick="showTab('{{ $tab['id'] }}', this)"
                    class="tab-btn text-xs font-semibold px-5 py-2.5 rounded-lg transition"
                    style="{{ $tab['id'] === 'actividad' ? 'background:#c9a84c;color:#000;' : 'color:#6b6b6b;' }}">
                    {{ $tab['label'] }}
                </button>
                @endforeach
            </div>

            {{-- ACTIVIDAD RECIENTE --}}
            <div id="tab-actividad" class="tab-content">
                <div class="rounded-2xl overflow-hidden" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="px-6 py-4" style="border-bottom:1px solid rgba(201,168,76,0.08);">
                        <p class="text-sm font-semibold text-white">Alquileres recientes</p>
                    </div>
                    <table class="w-full text-xs">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                                @foreach(['Usuario','Producto','Fecha','Total','Estado','PDF'] as $th)
                                <th class="px-6 py-3 text-left font-semibold tracking-widest uppercase" style="color:#3a3a3a;">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alquileres as $alquiler)
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.05);"
                                onmouseover="this.style.background='rgba(201,168,76,0.02)'"
                                onmouseout="this.style.background='transparent'">
                                
                                <td class="px-6 py-4 font-medium text-white">{{ $alquiler->user->name }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $alquiler->producto->nombre }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $alquiler->fecha_inicio }}</td>
                                <td class="px-6 py-4 font-semibold" style="color:#c9a84c;">${{ number_format($alquiler->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $c = match($alquiler->estado) {
                                            'activo' => ['rgba(22,163,74,0.1)','rgba(22,163,74,0.2)','#4ade80'],
                                            'vencido','cancelado' => ['rgba(239,68,68,0.1)','rgba(239,68,68,0.2)','#f87171'],
                                            default => ['rgba(201,168,76,0.1)','rgba(201,168,76,0.2)','#c9a84c']
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full font-semibold"
                                          style="background:{{ $c[0] }};border:1px solid {{ $c[1] }};color:{{ $c[2] }};">
                                        {{ ucfirst($alquiler->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.alquileres.pdf', $alquiler->id) }}"
                                       target="_blank"
                                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                                       onmouseout="this.style.background='transparent'">
                                        ↓ PDF
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center" style="color:#3a3a3a;">No hay alquileres aún</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PRODUCTOS --}}
            <div id="tab-productos" class="tab-content hidden">
                <div class="flex gap-3 mb-5">
                    <input type="text" placeholder="Buscar producto..."
                        class="flex-1 text-xs px-4 py-2.5 rounded-xl outline-none text-white"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    <select class="text-xs px-4 py-2.5 rounded-xl outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                        <option>Todos</option>
                        <option>Videojuegos</option>
                        <option>Películas</option>
                    </select>
                    <button onclick="document.getElementById('modal-producto').classList.remove('hidden')"
                        class="text-xs font-bold px-5 py-2.5 rounded-xl text-black transition hover:brightness-110"
                        style="background:#c9a84c;">
                        + Agregar
                    </button>
                </div>

                <div class="rounded-2xl overflow-hidden" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <table class="w-full text-xs">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                                @foreach(['Imagen','Nombre','Categoría','Precio/día','Stock','Acciones'] as $th)
                                <th class="px-6 py-3 text-left font-semibold tracking-widest uppercase" style="color:#3a3a3a;">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productos as $producto)
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.05);"
                                onmouseover="this.style.background='rgba(201,168,76,0.02)'"
                                onmouseout="this.style.background='transparent'">
                                <td class="px-6 py-4">
                                    <img src="{{ $producto->imagen }}" class="w-12 h-12 object-cover rounded-xl">
                                </td>
                                <td class="px-6 py-4 font-medium text-white">{{ $producto->nombre }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full font-semibold text-xs"
                                          style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);color:#c9a84c;">
                                        {{ $producto->categoria }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold" style="color:#c9a84c;">${{ number_format($producto->precio, 0, ',', '.') }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $producto->stock }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.productos.edit', $producto->id) }}"
                                           class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                           style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                                           onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                                           onmouseout="this.style.background='transparent'">
                                            Editar
                                        </a>
                                        <form method="POST" action="{{ route('admin.productos.destroy', $producto->id) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                                style="border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                                                onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                                onmouseout="this.style.background='transparent'">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center" style="color:#3a3a3a;">No hay productos</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ALQUILERES --}}
            <div id="tab-alquileres" class="tab-content hidden">
                <div class="flex gap-3 mb-5">
                    <input type="text" placeholder="Buscar usuario..."
                        class="flex-1 text-xs px-4 py-2.5 rounded-xl outline-none text-white"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    <select class="text-xs px-4 py-2.5 rounded-xl outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                        <option>Todos los estados</option>
                        <option>Activo</option>
                        <option>Vencido</option>
                        <option>Pendiente</option>
                    </select>
                    <button class="text-xs font-semibold px-5 py-2.5 rounded-xl transition"
                            style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                            onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                            onmouseout="this.style.background='transparent'">
                        Filtrar
                    </button>
                    <a href="{{ route('admin.alquileres.export') }}"
                       class="text-xs font-bold px-5 py-2.5 rounded-xl text-black transition hover:brightness-110"
                       style="background:#c9a84c;">
                        ↓ Exportar Excel
                    </a>
                </div>

                <div class="rounded-2xl overflow-hidden" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <table class="w-full text-xs">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                                @foreach(['#','Usuario','Producto','Inicio','Fin','Total','Estado','Acción','PDF'] as $th)
                                <th class="px-6 py-3 text-left font-semibold tracking-widest uppercase" style="color:#3a3a3a;">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todosAlquileres as $a)
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.05);"
                                onmouseover="this.style.background='rgba(201,168,76,0.02)'"
                                onmouseout="this.style.background='transparent'">
                                <td class="px-6 py-4" style="color:#3a3a3a;">#{{ $a->id }}</td>
                                <td class="px-6 py-4 font-medium text-white">{{ $a->user->name }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $a->producto->nombre }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $a->fecha_inicio }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $a->fecha_fin }}</td>
                                <td class="px-6 py-4 font-semibold" style="color:#c9a84c;">${{ number_format($a->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $c = match($a->estado) {
                                            'activo' => ['rgba(22,163,74,0.1)','rgba(22,163,74,0.2)','#4ade80'],
                                            'vencido','cancelado' => ['rgba(239,68,68,0.1)','rgba(239,68,68,0.2)','#f87171'],
                                            default => ['rgba(201,168,76,0.1)','rgba(201,168,76,0.2)','#c9a84c']
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full font-semibold"
                                          style="background:{{ $c[0] }};border:1px solid {{ $c[1] }};color:{{ $c[2] }};">
                                        {{ ucfirst($a->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.alquileres.cancelar', $a->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                            style="border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                                            onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                            onmouseout="this.style.background='transparent'">
                                            Cancelar
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.alquileres.pdf', $a->id) }}"
                                       target="_blank"
                                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                       style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                                       onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                                       onmouseout="this.style.background='transparent'">
                                        ↓ PDF
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="px-6 py-10 text-center" style="color:#3a3a3a;">No hay alquileres</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- USUARIOS --}}
            <div id="tab-usuarios" class="tab-content hidden">
                <div class="flex gap-3 mb-5">
                    <input type="text" placeholder="Buscar usuario..."
                        class="flex-1 text-xs px-4 py-2.5 rounded-xl outline-none text-white"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    <button class="text-xs font-semibold px-5 py-2.5 rounded-xl transition"
                            style="border:1px solid rgba(201,168,76,0.2);color:#c9a84c;"
                            onmouseover="this.style.background='rgba(201,168,76,0.1)'"
                            onmouseout="this.style.background='transparent'">
                        Filtrar
                    </button>
                </div>

                <div class="rounded-2xl overflow-hidden" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <table class="w-full text-xs">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                                @foreach(['#','Nombre','Email','Alquileres','Registrado','Acción'] as $th)
                                <th class="px-6 py-3 text-left font-semibold tracking-widest uppercase" style="color:#3a3a3a;">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usuarios as $usuario)
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.05);"
                                onmouseover="this.style.background='rgba(201,168,76,0.02)'"
                                onmouseout="this.style.background='transparent'">
                                <td class="px-6 py-4" style="color:#3a3a3a;">#{{ $usuario->id }}</td>
                                <td class="px-6 py-4 font-medium text-white">{{ $usuario->name }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $usuario->email }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $usuario->alquileres_count }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $usuario->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario->id) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                            style="border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                                            onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                            onmouseout="this.style.background='transparent'">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center" style="color:#3a3a3a;">No hay usuarios</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RESEÑAS --}}
            <div id="tab-resenas" class="tab-content hidden">
                <div class="rounded-2xl overflow-hidden" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid rgba(201,168,76,0.08);">
                        <p class="text-sm font-semibold text-white">Todas las reseñas</p>
                        <span class="text-xs px-3 py-1 rounded-full"
                              style="background:rgba(201,168,76,0.1);border:1px solid rgba(201,168,76,0.2);color:#c9a84c;">
                            {{ $totalResenas }} en total
                        </span>
                    </div>
                    <table class="w-full text-xs">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.08);">
                                @foreach(['#','Usuario','Producto','Puntuación','Comentario','Fecha','Acción'] as $th)
                                <th class="px-6 py-3 text-left font-semibold tracking-widest uppercase" style="color:#3a3a3a;">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todasResenas as $resena)
                            <tr style="border-bottom:1px solid rgba(201,168,76,0.05);"
                                onmouseover="this.style.background='rgba(201,168,76,0.02)'"
                                onmouseout="this.style.background='transparent'">
                                <td class="px-6 py-4" style="color:#3a3a3a;">#{{ $resena->id }}</td>
                                <td class="px-6 py-4 font-medium text-white">{{ $resena->user->name }}</td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $resena->producto->nombre }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                        <span style="color:{{ $i <= $resena->puntuacion ? '#c9a84c' : '#3a3a3a' }};">★</span>
                                        @endfor
                                    </div>
                                </td>
                                <td class="px-6 py-4 max-w-xs" style="color:#6b6b6b;">
                                    {{ $resena->comentario ? Str::limit($resena->comentario, 60) : '—' }}
                                </td>
                                <td class="px-6 py-4" style="color:#6b6b6b;">{{ $resena->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('resenas.destroy', $resena->id) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-xs font-semibold px-3 py-1.5 rounded-lg transition"
                                            style="border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                                            onmouseover="this.style.background='rgba(239,68,68,0.08)'"
                                            onmouseout="this.style.background='transparent'">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center" style="color:#3a3a3a;">No hay reseñas aún</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL AGREGAR PRODUCTO --}}
    <div id="modal-producto" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4" style="background:rgba(0,0,0,0.85);backdrop-filter:blur(8px);">
        <div class="w-full max-w-xl rounded-2xl relative" style="background:#0f0f0f;border:1px solid rgba(201,168,76,0.2);max-height:90vh;overflow-y:auto;">

            <div class="flex items-center justify-between px-8 py-6" style="border-bottom:1px solid rgba(201,168,76,0.08);">
                <div>
                    <p class="text-xs tracking-widest uppercase mb-1" style="color:#c9a84c;">Nuevo registro</p>
                    <h2 class="text-lg font-bold text-white">Agregar Producto</h2>
                </div>
                <button onclick="document.getElementById('modal-producto').classList.add('hidden')"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-sm transition"
                    style="background:rgba(255,255,255,0.05);color:#6b6b6b;"
                    onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b6b6b'">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data" class="px-8 py-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">NOMBRE</label>
                    <input type="text" name="nombre" placeholder="Ej: God of War Ragnarök" required
                        class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                        style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                        onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                        onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CATEGORÍA</label>
                        <select name="categoria" class="w-full px-4 py-3 rounded-xl text-sm outline-none"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                            <option value="Videojuego">🎮 Videojuego</option>
                            <option value="Película">🎬 Película</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">PLATAFORMA</label>
                        <select name="plataforma" class="w-full px-4 py-3 rounded-xl text-sm outline-none"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                            <option value="PS5">PS5</option>
                            <option value="Xbox">Xbox</option>
                            <option value="Nintendo Switch">Nintendo Switch</option>
                            <option value="PC">PC</option>
                            <option value="4K">Blu-ray 4K</option>
                            <option value="HD">DVD/HD</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">TIPO</label>
                        <select name="tipo" class="w-full px-4 py-3 rounded-xl text-sm outline-none"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                            <option value="game">Game</option>
                            <option value="movie">Movie</option>
                            <option value="new">New</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">GÉNERO</label>
                        <input type="text" name="genero" placeholder="Acción / Aventura" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">RATING ⭐</label>
                        <input type="number" name="rating" placeholder="4.5" min="0" max="5" step="0.1" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">AÑO</label>
                        <input type="number" name="year" placeholder="2024" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">PRECIO / DÍA</label>
                        <input type="number" name="precio" placeholder="8000" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">STOCK</label>
                        <input type="number" name="stock" placeholder="5" required
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">IMAGEN</label>
                    <div class="space-y-2">
                        <input type="file" name="imagen_file" accept="image/*"
                            class="w-full text-xs rounded-xl px-4 py-3 outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;">
                        <p class="text-xs text-center" style="color:#3a3a3a;">— o pega una URL —</p>
                        <input type="text" name="imagen" placeholder="https://images.unsplash.com/..."
                            class="w-full px-4 py-3 rounded-xl text-sm outline-none"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#9a9a9a;"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                    </div>
                </div>
                <div class="flex gap-3 pt-4" style="border-top:1px solid rgba(201,168,76,0.08);">
                    <button type="button" onclick="document.getElementById('modal-producto').classList.add('hidden')"
                        class="flex-1 py-3 rounded-xl text-xs font-semibold transition"
                        style="background:rgba(255,255,255,0.05);color:#6b6b6b;">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 py-3 rounded-xl text-xs font-bold text-black transition hover:brightness-110"
                        style="background:#c9a84c;">
                        ✓ Guardar producto
                    </button>
                </div>
            </form>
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
    </script>

@endsection