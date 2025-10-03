{{-- File: resources/views/layouts/public.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PT Suraco Abdi Jaya Motor')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    {{-- Header & Navigasi --}}
    <header class="bg-white/80 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div>
                <a href="/" class="text-2xl font-bold text-blue-600 hover:text-blue-800 transition">SURACO JAYA</a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                {{-- Kita akan perbaiki link ini nanti --}}
                <a href="/" class="text-gray-600 hover:text-blue-600 font-medium">Beranda</a>
                <a href="{{ route('tentang') }}" class="text-gray-600 hover:text-blue-600 font-medium">Tentang Kami</a>
                <a href="{{ route('layanan') }}" class="text-gray-600 hover:text-blue-600 font-medium">Layanan</a>
                <a href="{{ route('kontak') }}" class="text-gray-600 hover:text-blue-600 font-medium">Kontak</a>
            </div>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-semibold text-sm shadow-sm hover:bg-blue-700 transition">
                        My Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-semibold text-sm shadow-sm hover:bg-blue-700 transition">
                        Portal Karyawan
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{-- Konten halaman akan disisipkan di sini --}}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer id="kontak" class="bg-gray-800 text-white">
        <div class="container mx-auto px-6 py-10 text-center">
            <p>&copy; {{ date('Y') }} PT Suraco Abdi Jaya Motor. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>