<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 shadow-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-red-500">🎬 Admin Panel</h2>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                    <span>📊 Dashboard</span>
                </a>
                <a href="{{ route('admin.films.index') }}"
                   class="flex items-center px-6 py-3 {{ request()->routeIs('admin.films.*') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-gray-700 hover:text-white' }}">
                    <span>🎬 Kelola Film</span>
                </a>
                <a href="{{ route('films.index') }}"
                   class="flex items-center px-6 py-3 text-gray-400 hover:bg-gray-700 hover:text-white">
                    <span>🌐 Lihat Website</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="px-6 py-3">
                    @csrf
                    <button type="submit" class="w-full text-left text-gray-400 hover:text-white">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-gray-800 shadow">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-xl font-semibold">@yield('header', 'Dashboard')</h1>
                    <div class="text-gray-300">
                        Halo, {{ auth()->user()->name }}
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-6 mt-4">
                    <div class="bg-green-600 text-white p-4 rounded-md">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-4">
                    <div class="bg-red-600 text-white p-4 rounded-md">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
