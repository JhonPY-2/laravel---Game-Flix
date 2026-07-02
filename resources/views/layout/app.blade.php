<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GameFlix') | GameFlix</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gold: #c9a84c;
            --gold-light: #e2c97e;
            --gold-dim: rgba(201,168,76,0.15);
            --dark: #080808;
            --dark-2: #0f0f0f;
            --dark-3: #161616;
            --dark-4: #1e1e1e;
            --border: rgba(201,168,76,0.12);
            --text: #ffffff;
            --text-muted: #6b6b6b;
            --text-sub: #9a9a9a;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: var(--dark); color: var(--text); }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 4px; }
        .gold { color: var(--gold); }
        .gold-bg { background: var(--gold); }
        .gold-border { border-color: var(--border); }
        .glass {
            background: rgba(255,255,255,0.02);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
        }
        .gold-glow:hover {
            box-shadow: 0 0 20px rgba(201,168,76,0.15);
            border-color: rgba(201,168,76,0.3);
        }
    </style>
</head>
<body>
    @yield('content')

    {{-- TOAST --}}
    @if(session('success'))
    <div id="toast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl max-w-sm"
         style="background:#0f0f0f;border:1px solid rgba(201,168,76,0.3);">
        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold text-black" style="background:#c9a84c;">✓</div>
        <p class="text-sm font-medium text-white">{{ session('success') }}</p>
        <button onclick="document.getElementById('toast').remove()" class="ml-2 text-gray-600 hover:text-white text-lg">✕</button>
    </div>
    @endif

    @if(session('error'))
    <div id="toast-error" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl max-w-sm"
         style="background:#0f0f0f;border:1px solid rgba(239,68,68,0.3);">
        <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0 text-sm font-bold text-white">✕</div>
        <p class="text-sm font-medium text-white">{{ session('error') }}</p>
        <button onclick="document.getElementById('toast-error').remove()" class="ml-2 text-gray-600 hover:text-white text-lg">✕</button>
    </div>
    @endif

    @if(session('perfil_success'))
    <div id="toast-perfil" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl max-w-sm"
         style="background:#0f0f0f;border:1px solid rgba(201,168,76,0.3);">
        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold text-black" style="background:#c9a84c;">✓</div>
        <p class="text-sm font-medium text-white">{{ session('perfil_success') }}</p>
        <button onclick="document.getElementById('toast-perfil').remove()" class="ml-2 text-gray-600 hover:text-white text-lg">✕</button>
    </div>
    @endif

    <script>
        setTimeout(() => {
            ['toast', 'toast-error', 'toast-perfil'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.5s'; setTimeout(() => el.remove(), 500); }
            });
        }, 4000);
    </script>

    {{-- FOOTER --}}
    <footer style="background:#080808;border-top:1px solid rgba(201,168,76,0.1);">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <div class="md:col-span-2">
                    <p class="font-black text-3xl tracking-widest mb-3" style="font-family:'Bebas Neue',sans-serif;">
                        <span style="color:#c9a84c;">GAME</span><span class="text-white">FLIX</span>
                    </p>
                    <p class="text-sm leading-relaxed max-w-xs" style="color:#6b6b6b;">
                        El catálogo más exclusivo de videojuegos y películas. Experiencias premium al alcance de tu mano.
                    </p>
                    <div class="flex gap-2 mt-5">
                        @foreach(['f','in','tw','ig'] as $red)
                        <a href="#" class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold transition"
                           style="background:#161616;color:#6b6b6b;border:1px solid rgba(201,168,76,0.1);"
                           onmouseover="this.style.background='#c9a84c';this.style.color='#000';"
                           onmouseout="this.style.background='#161616';this.style.color='#6b6b6b';">
                            {{ $red }}
                        </a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p class="text-white text-xs font-semibold tracking-widest uppercase mb-4">Navegación</p>
                    <ul class="space-y-2.5">
                        @foreach(['Inicio' => '/inicio', 'Ingresar' => '/login', 'Registrarse' => '/registe', 'Mi cuenta' => '/perfil'] as $label => $url)
                        <li>
                            <a href="{{ $url }}" class="text-sm transition" style="color:#6b6b6b;"
                               onmouseover="this.style.color='#c9a84c';" onmouseout="this.style.color='#6b6b6b';">
                                {{ $label }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-white text-xs font-semibold tracking-widest uppercase mb-4">Contacto</p>
                    <ul class="space-y-2.5">
                        <li class="text-sm" style="color:#6b6b6b;">✉ gameflix@gmail.com</li>
                        <li class="text-sm" style="color:#6b6b6b;">☎ +57 300 000 0000</li>
                        <li class="text-sm" style="color:#6b6b6b;">⌖ Ibagué, Colombia</li>
                        <li class="text-sm" style="color:#6b6b6b;">◷ Lun–Vie: 8am–6pm</li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-4" style="border-top:1px solid rgba(201,168,76,0.08);">
                <p class="text-xs" style="color:#3a3a3a;">© 2026 <span style="color:#c9a84c;font-weight:600;">GameFlix</span> — Todos los derechos reservados</p>
                <p class="text-xs" style="color:#3a3a3a;">Hecho con ♥ en Colombia</p>
            </div>
        </div>
    </footer>
</body>
</html>