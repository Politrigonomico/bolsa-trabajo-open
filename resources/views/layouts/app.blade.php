<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Bolsa de Trabajo')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    {{-- Navbar Móvil --}}
    <div class="md:hidden bg-gradient-to-r from-green-600 to-blue-500 text-white flex items-center justify-between p-4 shadow-md fixed top-0 w-full z-40">
        <div class="flex items-center space-x-2">
            
            <span class="font-extrabold text-lg tracking-wide">Oficina De Empleo</span>
        </div>
        <button id="mobile-menu-btn" class="text-white focus:outline-none hover:text-gray-200">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>

    {{-- Overlay para móvil --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

    {{-- Sidebar fijo --}}
    <aside id="sidebar" class="w-64 bg-gradient-to-b from-green-600 to-blue-500 text-white flex flex-col h-screen fixed top-0 left-0 shadow-lg z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="flex items-center justify-between md:justify-center h-16 border-b border-gray-700 px-4 md:px-0">
            <a href="{{ route('index') }}" class="flex items-center space-x-2">
                
                <span class="font-extrabold text-xl tracking-wide hidden md:block">Oficina De Empleo</span>
            </a>
            <button id="close-sidebar-btn" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-4 m-4">
            <h3 class="text-lg font-bold mb-2 text-blue-600">🔎 Búsqueda</h3>
            <form action="{{ route('buscar') }}" method="GET">
                <input 
                    type="text" 
                    name="q" 
                    placeholder="Postulantes o empresas..." 
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:border-blue-400 text-gray-900 text-sm"
                    value="{{ request('q') }}"
                    required
                >

                <button type="submit" class="mt-2 w-full bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-500 transition text-sm">
                    Buscar
                </button>
            </form>
        </div>

        <nav class="flex flex-col mt-2 space-y-1 px-4 flex-1 overflow-y-auto">
            <a href="{{ route('index') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('index') ? 'bg-blue-800' : '' }}">
                Inicio
            </a>
            <a href="{{ route('busqueda') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('busqueda') ? 'bg-blue-800' : '' }}">
                Postulantes
            </a>
            <a href="{{ route('postulante_nuevo') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('postulante_nuevo') ? 'bg-blue-800' : '' }}">
                Nuevo Postulante
            </a>
            <a href="{{ route('empresa_nuevo') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('empresa_nuevo') ? 'bg-blue-800' : '' }}">
                Nueva Empresa
            </a>
            <a href="{{ route('buscar_empresa') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('buscar_empresa') ? 'bg-blue-800' : '' }}">
                Empresas
            </a>
            <a href="{{ route('actividades.index') }}" class="block px-4 py-3 rounded-md font-semibold hover:bg-blue-700 transition {{ request()->routeIs('actividades.index') ? 'bg-blue-800' : '' }}">
                Actividades / Bitácora
            </a>

            <div class="mt-auto py-4">
                <a href="{{ route('configuracion.index') }}" class="block px-4 py-2 text-sm font-semibold hover:bg-blue-700 transition text-orange-100 mb-2">
                    ⚙️ Configuraciones
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="px-4">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm font-bold text-red-200 hover:text-white transition flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </nav>

        <footer class="px-4 py-3 border-t border-blue-700 text-center text-xs text-orange-100">
            &copy; {{ date('Y') }} Oficina De Empleo — Comuna De Fighiera.
        </footer>
    </aside>

    {{-- Contenido principal --}}
    <main class="flex-1 md:ml-64 p-4 md:p-8 pt-20 md:pt-8 min-h-screen relative z-10 box-border">
        <div class="max-w-full overflow-x-hidden">
            @include('partials.flash-messages')
            @yield('content')
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const closeSidebarBtn = document.getElementById('close-sidebar-btn');

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
                // Prevenir scroll en el body cuando el menú está abierto
                document.body.classList.toggle('overflow-hidden');
            }

            mobileMenuBtn.addEventListener('click', toggleSidebar);
            closeSidebarBtn.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
        });
    </script>
</body>
</html>
