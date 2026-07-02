@extends('layout.admin')

@section('title', 'Editar título')

@section('content')

{{-- TOPBAR --}}
<header style="background:rgba(8,8,8,0.98);border-bottom:1px solid rgba(201,168,76,0.12);backdrop-filter:blur(20px);" class="sticky top-0 z-50">
    <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="/admin" class="w-8 h-8 rounded-lg flex items-center justify-center transition"
               style="background:rgba(255,255,255,0.04);border:1px solid rgba(201,168,76,0.12);color:#6b6b6b;"
               onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b6b6b'">
                ←
            </a>
            <div>
                <p class="text-xs tracking-widest uppercase" style="color:#3a3a3a;">Catálogo</p>
                <p class="text-sm font-bold text-white">Editar — {{ $producto->nombre }}</p>
            </div>
        </div>
        <a href="/inicio" class="font-black text-xl tracking-widest" style="font-family:'Bebas Neue',sans-serif;">
            <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
        </a>
    </div>
</header>

<div style="background:#080808;min-height:100vh;" class="px-6 py-10">
<div class="max-w-5xl mx-auto">

    @if ($errors->any())
    <div class="px-4 py-3 rounded-xl mb-6 text-sm" style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#f87171;">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('admin.productos.update', $producto->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- COLUMNA IZQUIERDA --}}
            <div class="md:col-span-2 space-y-5">

                {{-- INFORMACIÓN BÁSICA --}}
                <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                        <p class="text-sm font-bold text-white">Información básica</p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">NOMBRE DEL TÍTULO</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                                class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">CATEGORÍA</label>
                                <select name="categoria" required
                                    class="w-full px-4 py-3 rounded-xl text-sm outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);color:#fff;"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                                    <option value="Videojuego" {{ $producto->categoria === 'Videojuego' ? 'selected' : '' }}>Videojuego</option>
                                    <option value="Película"   {{ $producto->categoria === 'Película'   ? 'selected' : '' }}>Película</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">GÉNERO</label>
                                <input type="text" name="genero" value="{{ old('genero', $producto->genero) }}"
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">PLATAFORMA</label>
                                <input type="text" name="plataforma" value="{{ old('plataforma', $producto->plataforma) }}"
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">TIPO</label>
                                <input type="text" name="tipo" value="{{ old('tipo', $producto->tipo) }}"
                                    class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                    onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                    onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DETALLES --}}
                <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                        <p class="text-sm font-bold text-white">Detalles</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">AÑO</label>
                            <input type="number" name="year" value="{{ old('year', $producto->year) }}" min="1980" max="2030" required
                                class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">RATING (0–5)</label>
                            <input type="number" name="rating" value="{{ old('rating', $producto->rating) }}" step="0.1" min="0" max="5" required
                                class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">STOCK</label>
                            <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" min="0" required
                                class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        </div>
                    </div>
                </div>

            </div>

            {{-- COLUMNA DERECHA --}}
            <div class="space-y-5">

                {{-- PRECIO --}}
                <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                        <p class="text-sm font-bold text-white">Precio</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">PRECIO POR DÍA (COP)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold" style="color:#c9a84c;">$</span>
                            <input type="number" name="precio" value="{{ old('precio', $producto->precio) }}" min="0" required
                                class="w-full pl-8 pr-4 py-3 rounded-xl text-sm text-white outline-none transition"
                                style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                                onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                                onblur="this.style.borderColor='rgba(201,168,76,0.15)'">
                        </div>
                    </div>
                </div>

                {{-- IMAGEN --}}
                <div class="rounded-2xl p-6" style="background:rgba(255,255,255,0.02);border:1px solid rgba(201,168,76,0.1);">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-1 h-5 rounded-full" style="background:#c9a84c;"></div>
                        <p class="text-sm font-bold text-white">Imagen</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold tracking-wide mb-2" style="color:#6b6b6b;">URL DE LA IMAGEN</label>
                        <input type="text" name="imagen" value="{{ old('imagen', $producto->imagen) }}"
                            id="imagen-url"
                            class="w-full px-4 py-3 rounded-xl text-sm text-white outline-none transition"
                            style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.15);"
                            onfocus="this.style.borderColor='rgba(201,168,76,0.5)'"
                            onblur="this.style.borderColor='rgba(201,168,76,0.15)'"
                            oninput="previewImagen(this.value)">
                    </div>

                    {{-- PREVIEW --}}
                    <div class="mt-4 rounded-xl overflow-hidden" style="height:160px;">
                        <img id="preview-img" src="{{ $producto->imagen }}" alt="Preview"
                             class="w-full h-full object-cover">
                    </div>
                </div>

                {{-- BOTONES --}}
                <button type="submit"
                    class="w-full py-3.5 rounded-xl text-sm font-bold text-black transition hover:brightness-110"
                    style="background:#c9a84c;">
                    Guardar cambios →
                </button>

                <button type="button" onclick="confirmarEliminar()"
                    class="w-full py-3.5 rounded-xl text-sm font-semibold transition"
                    style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);color:#f87171;"
                    onmouseover="this.style.background='rgba(239,68,68,0.15)'"
                    onmouseout="this.style.background='rgba(239,68,68,0.08)'">
                    Eliminar título
                </button>

                <a href="/admin"
                    class="w-full py-3.5 rounded-xl text-sm font-semibold transition flex items-center justify-center"
                    style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,168,76,0.1);color:#6b6b6b;"
                    onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b6b6b'">
                    Cancelar
                </a>

            </div>
        </div>
    </form>

</div>
</div>

{{-- MODAL ELIMINAR --}}
<div id="modal-eliminar" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4"
     style="background:rgba(0,0,0,0.85);backdrop-filter:blur(8px);">
    <div class="w-full max-w-sm rounded-2xl p-8"
         style="background:#0f0f0f;border:1px solid rgba(239,68,68,0.2);">
        <p class="text-xs tracking-widest uppercase mb-2" style="color:#f87171;">Acción irreversible</p>
        <h2 class="text-lg font-bold text-white mb-2">¿Eliminar título?</h2>
        <p class="text-sm mb-6" style="color:#6b6b6b;">
            "{{ $producto->nombre }}" será eliminado permanentemente del catálogo.
        </p>
        <div class="flex gap-3">
            <button onclick="document.getElementById('modal-eliminar').classList.add('hidden')"
                class="flex-1 py-2.5 rounded-xl text-xs font-semibold"
                style="background:rgba(255,255,255,0.05);color:#6b6b6b;">
                Cancelar
            </button>
            <form method="POST" action="/admin/productos/{{ $producto->id }}" style="flex:1;">
                @csrf @method('DELETE')
                <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold"
                    style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);color:#f87171;">
                    Sí, eliminar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function previewImagen(url) {
    const img = document.getElementById('preview-img');
    if (url) img.src = url;
}

function confirmarEliminar() {
    document.getElementById('modal-eliminar').classList.remove('hidden');
}
</script>

@endsection