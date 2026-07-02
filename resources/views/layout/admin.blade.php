<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión') · GameFlix</title>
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
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: var(--dark); color: var(--text); margin: 0; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 4px; }
        .gold-glow:hover {
            box-shadow: 0 0 20px rgba(201,168,76,0.12);
            border-color: rgba(201,168,76,0.25) !important;
        }
    </style>
</head>
<body style="background:#080808;">

    @yield('content')

    {{-- TOASTS --}}
    @if(session('success'))
    <div id="toast" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl"
         style="background:#0f0f0f;border:1px solid rgba(201,168,76,0.3);max-width:320px;">
        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-black flex-shrink-0"
             style="background:#c9a84c;">✓</div>
        <p class="text-sm font-medium text-white">{{ session('success') }}</p>
        <button onclick="this.parentElement.remove()" class="ml-2 text-gray-600 hover:text-white">✕</button>
    </div>
    @endif

    @if(session('error'))
    <div id="toast-error" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl"
         style="background:#0f0f0f;border:1px solid rgba(239,68,68,0.3);max-width:320px;">
        <div class="w-7 h-7 rounded-full bg-red-500 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">✕</div>
        <p class="text-sm font-medium text-white">{{ session('error') }}</p>
        <button onclick="this.parentElement.remove()" class="ml-2 text-gray-600 hover:text-white">✕</button>
    </div>
    @endif

    <script>
        setTimeout(() => {
            ['toast','toast-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) { el.style.opacity='0'; el.style.transition='opacity 0.5s'; setTimeout(()=>el.remove(),500); }
            });
        }, 4000);
    </script>

</body>
</html>