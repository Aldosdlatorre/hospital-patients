<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Hospital - Pacientes')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow mb-6">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('patients.index') }}" class="text-xl font-semibold">
                🏥 Panel de Pacientes
            </a>
            <a href="{{ route('patients.create') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg border border-transparent
                      bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                + Nuevo paciente
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 pb-10">
        @if(session('success'))
    <div id="flash-message"
         class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3
                shadow transition duration-500 ease-out">
        {{ session('success') }}
    </div>
@endif


        @yield('content')
    </main>

    <footer class="mt-10 border-t pt-4 text-center text-xs text-gray-400">
        Hospital Demo · CRUD Pacientes · Laravel & Tailwind
    </footer>
</body>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const flash = document.getElementById('flash-message');
            if (!flash) return;

            // 🔆 Destello inicial (ring verde alrededor)
            flash.classList.add('ring-2', 'ring-green-400', 'ring-offset-2');

            // Quitar el destello después de 400 ms
            setTimeout(() => {
                flash.classList.remove('ring-2', 'ring-green-400', 'ring-offset-2');
            }, 400);

            // ⏱️ Después de 3 segundos, animar para desaparecer
            setTimeout(() => {
                flash.classList.add('opacity-0', 'translate-y-2');
            }, 3000);

            // Y luego removerlo del DOM para que no ocupe espacio
            setTimeout(() => {
                if (flash && flash.parentNode) {
                    flash.parentNode.removeChild(flash);
                }
            }, 3600);
        });
    </script>
@endif

</html>
