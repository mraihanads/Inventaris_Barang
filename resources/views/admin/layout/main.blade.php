<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', Auth::user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Staf') - Inventaris</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { overflow-x: hidden; }
        main { transition: margin-left 0.3s ease; }
        @media (min-width: 768px) { main { margin-left: 16rem; } }
        .nav-active { background-color: #eef2ff; color: #4f46e5 !important; font-weight: 600; }
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

{{-- ================= HEADER ================= --}}
<header class="bg-indigo-600 text-white py-4 px-6 fixed top-0 left-0 w-full z-40 flex justify-between items-center">
    <div class="flex items-center gap-3">
        <button id="toggleSidebar" class="md:hidden text-2xl">
            <i class="fas fa-bars"></i>
        </button>

        <h2 class="text-2xl font-semibold">
            @yield('page_heading', Auth::user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Staf')
        </h2>
    </div>

    <div class="flex items-center gap-3">
        <span class="hidden sm:block text-sm">
            Halo, <strong>{{ Auth::user()->email }}</strong>
        </span>
        <div class="w-9 h-9 bg-white text-indigo-600 flex items-center justify-center rounded-full font-bold">
            {{ strtoupper(substr(Auth::user()->email, 0, 1)) }}
        </div>
    </div>
</header>

{{-- ================= SIDEBAR ================= --}}
<aside id="sidebar"
       class="w-64 bg-white shadow-md fixed top-16 bottom-0 left-0 flex flex-col justify-between
       transform md:translate-x-0 -translate-x-full transition-transform duration-300 z-30">

    <div class="overflow-y-auto">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-indigo-600">INVENTARIS</h1>
        </div>

        <nav class="mt-6 space-y-1">

            {{-- DASHBOARD --}}
            <p class="px-6 text-gray-400 text-xs uppercase mb-1">Dashboard</p>
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staf.dashboard') }}"
               class="flex items-center px-6 py-3 hover:bg-indigo-50 text-gray-700
               {{ request()->routeIs('admin.dashboard') || request()->routeIs('staf.dashboard') ? 'nav-active' : '' }}">
                <i class="fas fa-fire mr-3"></i> Dashboard
            </a>

            {{-- MANAJEMEN --}}
            <p class="px-6 text-gray-400 text-xs uppercase mt-5 mb-1">Manajemen</p>

            {{-- BARANG (ADMIN & STAF) --}}
            <a href="{{ route('barang.index') }}"
               class="flex items-center px-6 py-3 hover:bg-indigo-50 text-gray-700
               {{ request()->is('barang*') ? 'nav-active' : '' }}">
                <i class="fas fa-box mr-3"></i> Data Barang
            </a>

            {{-- KHUSUS ADMIN --}}
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('perolehan.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-indigo-50 text-gray-700
                   {{ request()->is('perolehan*') ? 'nav-active' : '' }}">
                    <i class="fas fa-file-alt mr-3"></i> Data Perolehan
                </a>

                <a href="{{ route('lokasi.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-indigo-50 text-gray-700
                   {{ request()->is('lokasi*') ? 'nav-active' : '' }}">
                    <i class="fas fa-building mr-3"></i> Data Ruangan
                </a>
            @endif

            {{-- PENGATURAN --}}
            <p class="px-6 text-gray-400 text-xs uppercase mt-5 mb-1">Pengaturan</p>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center px-6 py-3 hover:bg-indigo-50 text-gray-700
               {{ request()->routeIs('profile.edit') ? 'nav-active' : '' }}">
                <i class="fas fa-cog mr-3"></i> Pengaturan Profil
            </a>
        </nav>
    </div>

    {{-- LOGOUT --}}
    <div class="p-6 border-t bg-gray-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full bg-red-500 text-black py-2 rounded-md font-semibold hover:bg-red-600">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ================= MAIN CONTENT ================= --}}
<main class="pt-24 p-6 bg-gray-50 min-h-screen">
    @yield('content')
</main>

{{-- ================= JS ================= --}}
<script>
    document.getElementById('toggleSidebar')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });
</script>

</body>
</html>
