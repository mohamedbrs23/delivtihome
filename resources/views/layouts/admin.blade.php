<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body class="bg-gray-100 flex" x-data="{ sidebarOpen: false }">

    {{-- ==================== SIDEBAR ==================== --}}
    <aside class="w-64 bg-gray-800 text-gray-200 min-h-screen hidden md:flex flex-col">
        <div class="p-6 text-center border-b border-gray-700">
            <div class="mb-1">
  <Center>  <img src="{{ asset('images/logo.jpg') }}" alt="Deliv To Home" class="h-10">
</div></Center>
            <div class="text-sm text-gray-400">Admin Panel</div>
        </div>

      <nav class="flex-1 p-4 space-y-2">
    <a href="{{ route('admin.quote_requests.index') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">
        <i class="bi bi-speedometer2 mr-2"></i> Dashboard
    </a>
    <a href="{{ route('admin.messages.index') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">
        <i class="bi bi-envelope-fill mr-2"></i> Messages 
    </a>
        <!-- Nouveau lien Blog -->
    <a href="{{ route('admin.blogs.index') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">
        <i class="bi bi-journal-text mr-2"></i> Blog
    </a>

    <a href="{{ route('admin.quote_requests.export') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">
        <i class="bi bi-download mr-2"></i> Export CSV
    </a>


    <a href="{{ route('home') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">
        <i class="bi bi-house-door mr-2"></i> Retour au site
    </a>
</nav>


        <div class="p-4 border-t border-gray-700">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2 bg-red-700 rounded hover:bg-red-800 transition">
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- ==================== CONTENU PRINCIPAL ==================== --}}
    <div class="flex-1 flex flex-col min-h-screen">
        {{-- Topbar --}}
        <header class="bg-red-700 shadow p-4 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded bg-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="font-bold text-lg text-white">@yield('title', 'Dashboard')</h1>
            </div>
        </header>

        {{-- Contenu --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    {{-- ==================== SIDEBAR MOBILE ==================== --}}
    <div x-show="sidebarOpen" class="fixed inset-0 bg-black bg-opacity-50 z-20 md:hidden" @click="sidebarOpen=false"></div>

    <aside x-show="sidebarOpen" class="fixed inset-y-0 left-0 w-64 bg-gray-800 text-gray-200 z-30 p-6 md:hidden" x-transition>
        <div class="mb-6">
            <div class="font-bold text-xl mb-1">Deliv To Home</div>
            <div class="text-sm text-gray-400">Admin Panel</div>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('admin.quote_requests.index') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">Dashboard</a>
            <a href="{{ route('admin.messages.index') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">Messages </a>
            <a href="{{ route('admin.quote_requests.export') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">Export CSV</a>
            <a href="{{ route('home') }}" class="block px-4 py-2 rounded hover:bg-red-700 hover:text-white transition">Retour au site</a>
        </nav>

        <div class="mt-6">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2 bg-red-700 rounded hover:bg-red-800 transition">Déconnexion</button>
            </form>
        </div>
    </aside>

</body>
</html>
