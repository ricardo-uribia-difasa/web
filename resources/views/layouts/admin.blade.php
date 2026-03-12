@php
    $settings = \App\Models\BarbershopSetting::current();
    $isDark = $settings->theme === 'dark';
    $fontFamily = $settings->font_family;
    $shopName = $settings->shop_name;
    $logoUrl = $settings->logo_url;
@endphp
<!DOCTYPE html>
<html lang="es" class="{{ $isDark ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Admin' }} - {{ $shopName }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ str_replace(' ', '-', strtolower($fontFamily)) }}:400,500,600,700,800|inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body, .font-dynamic { font-family: '{{ $fontFamily }}', 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="dark:bg-gray-900 bg-gray-50 dark:text-white text-gray-900 min-h-screen antialiased">
    <div class="flex" x-data="{ sidebarOpen: true, mobileSidebar: false }">
        <!-- Mobile overlay -->
        <div x-show="mobileSidebar" x-cloak @click="mobileSidebar = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside class="fixed lg:sticky top-0 left-0 z-50 w-64 dark:bg-gray-800 bg-white h-screen overflow-y-auto border-r dark:border-gray-700 border-gray-200 transition-transform duration-300 flex flex-col"
               :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               x-show="sidebarOpen || mobileSidebar"
               x-cloak>
            <div class="p-5 border-b dark:border-gray-700 border-gray-200">
                <div class="flex items-center gap-3">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $shopName }}" class="w-10 h-10 rounded-lg object-cover">
                    @else
                        <span class="text-2xl">&#9986;</span>
                    @endif
                    <div>
                        <h1 class="text-xl font-extrabold text-amber-500 tracking-tight">{{ $shopName }}</h1>
                        <p class="dark:text-gray-500 text-gray-400 text-xs mt-0.5">Panel Administrativo</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-3 space-y-0.5">
                @php
                $links = [
                    ['route' => 'admin.dashboard', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
                    ['route' => 'admin.appointments.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 'label' => 'Citas', 'match' => 'admin.appointments*'],
                    ['route' => 'admin.services.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-2.5 2.5L12 3 3 12l4.5 4.5"/></svg>', 'label' => 'Servicios', 'match' => 'admin.services*'],
                    ['route' => 'admin.products.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>', 'label' => 'Productos', 'match' => 'admin.products*'],
                    ['route' => 'admin.gallery.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 'label' => 'Galería', 'match' => 'admin.gallery*'],
                    ['route' => 'admin.promotions.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>', 'label' => 'Promociones', 'match' => 'admin.promotions*'],
                    ['route' => 'admin.campaigns.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>', 'label' => 'Campañas', 'match' => 'admin.campaigns*'],
                    ['route' => 'admin.schedule.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'label' => 'Horarios', 'match' => 'admin.schedule*'],
                    ['route' => 'admin.clients.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>', 'label' => 'Clientes', 'match' => 'admin.clients*'],
                    ['route' => 'admin.raffles.index', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>', 'label' => 'Rifas', 'match' => 'admin.raffles*'],
                    ['route' => 'admin.settings', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'label' => 'Configuración', 'match' => 'admin.settings'],
                ];
                @endphp

                @foreach($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs($link['match']) ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'dark:text-gray-400 text-gray-600 dark:hover:bg-gray-700/50 hover:bg-gray-100 dark:hover:text-white hover:text-gray-900' }}">
                    {!! $link['icon'] !!}
                    {{ $link['label'] }}
                </a>
                @endforeach
            </nav>

            <div class="p-3 border-t dark:border-gray-700 border-gray-200">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 w-full px-3 py-2.5 rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10 transition-all duration-150">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 min-h-screen lg:ml-0">
            <!-- Top bar -->
            <header class="sticky top-0 z-30 dark:bg-gray-800/80 bg-white/80 backdrop-blur-xl border-b dark:border-gray-700/50 border-gray-200/50 px-4 lg:px-6 py-3">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden dark:text-gray-400 text-gray-600 hover:text-gray-900 dark:hover:text-white p-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <h2 class="text-lg font-semibold dark:text-white text-gray-900">{{ $title ?? 'Dashboard' }}</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm dark:text-gray-400 text-gray-600 hidden sm:inline">{{ Auth::user()->name }}</span>
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center text-gray-900 text-sm font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
            <div class="mx-4 lg:mx-6 mt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
                <div class="flex items-center gap-3 p-3 bg-green-500/10 border border-green-500/20 rounded-lg text-green-400 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            </div>
            @endif
            @if(session('error'))
            <div class="mx-4 lg:mx-6 mt-4" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center gap-3 p-3 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            </div>
            @endif

            <main class="p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
