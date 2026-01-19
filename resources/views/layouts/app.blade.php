<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Sitio Web')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navbar -->
    <x-navbar :transparent="$transparentNavbar ?? false" />

    <!-- Contenido Principal -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Botón WhatsApp -->
    <x-whatsapp-button phone="+34 600 000 000" />

    @stack('scripts')
</body>
</html>
