@php
    $settings = \App\Models\BarbershopSetting::current();
    $isDark = $settings->theme === 'dark';
    $shopName = $settings->shop_name;
    $logoUrl = $settings->logo_url;
    $fontFamily = $settings->font_family;
@endphp
<!DOCTYPE html>
<html lang="es" class="{{ $isDark ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $shopName }} Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ str_replace(' ', '-', strtolower($fontFamily)) }}:400,500,600,700,800|inter:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: '{{ $fontFamily }}', 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="dark:bg-gray-900 bg-gray-50 min-h-screen flex items-center justify-center antialiased">
    <div class="w-full max-w-md p-4">
        <div class="dark:bg-gray-800 bg-white rounded-2xl border dark:border-gray-700/50 border-gray-200 p-8 shadow-2xl">
            <div class="text-center mb-8">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $shopName }}" class="w-16 h-16 rounded-xl object-cover mx-auto mb-3">
                @endif
                <h1 class="text-3xl font-extrabold text-amber-500 tracking-tight">
                    @if(!$logoUrl)&#9986; @endif{{ $shopName }}
                </h1>
                <p class="dark:text-gray-500 text-gray-400 text-sm mt-1">Panel Administrativo</p>
            </div>

            @if($errors->any())
            <div class="mb-5 p-3 bg-red-500/10 border border-red-500/20 rounded-lg text-red-400 text-sm">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1.5">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2.5 dark:text-white text-gray-900 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none dark:placeholder-gray-600 placeholder-gray-400" placeholder="admin@barberia.com">
                </div>
                <div>
                    <label for="password" class="block text-xs font-medium dark:text-gray-400 text-gray-600 mb-1.5">Contraseña</label>
                    <input type="password" name="password" id="password" required
                           class="w-full dark:bg-gray-900 bg-gray-50 border dark:border-gray-700 border-gray-300 rounded-lg px-4 py-2.5 dark:text-white text-gray-900 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none dark:placeholder-gray-600 placeholder-gray-400" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;">
                </div>
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold py-2.5 rounded-lg transition-colors text-sm">
                    Iniciar Sesión
                </button>
            </form>
        </div>
    </div>
</body>
</html>
