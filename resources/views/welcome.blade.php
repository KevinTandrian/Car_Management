{{-- File: resources/views/welcome.blade.php --}}
@extends('layouts.public')

@section('title', 'Beranda - PT Suraco Abdi Jaya Motor')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-blue-50 dark:bg-slate-900">
        <div class="container mx-auto px-6 py-24 md:py-32 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 dark:text-white leading-tight">
                Solusi Otomotif <span class="text-blue-600">Profesional & Terpercaya</span>
            </h1>
            <p class="mt-6 text-lg text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                PT Suraco Abdi Jaya Motor berkomitmen menyediakan layanan dan produk otomotif dengan standar kualitas tertinggi untuk kepuasan Anda.
            </p>
            <a href="#layanan" class="mt-10 inline-block px-8 py-4 bg-blue-600 text-white font-bold rounded-lg shadow-lg hover:bg-blue-700 transform hover:-translate-y-1 transition-all duration-300">
                Jelajahi Layanan Kami
            </a>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="layanan" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Layanan Unggulan Kami</h2>
                <p class="mt-2 text-gray-600">Dedikasi kami untuk keunggulan dalam setiap aspek.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                {{-- Item Layanan 1 --}}
                <div class="text-center p-8 bg-gray-50 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold mb-2">Servis Berkualitas</h3>
                    <p class="text-gray-600">Perawatan dan perbaikan oleh teknisi bersertifikat dengan peralatan modern.</p>
                </div>
                {{-- Item Layanan 2 --}}
                <div class="text-center p-8 bg-gray-50 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold mb-2">Suku Cadang Asli</h3>
                    <p class="text-gray-600">Jaminan suku cadang asli untuk performa dan daya tahan maksimal kendaraan Anda.</p>
                </div>
                {{-- Item Layanan 3 --}}
                <div class="text-center p-8 bg-gray-50 rounded-xl shadow-md">
                    <h3 class="text-xl font-bold mb-2">Konsultasi Ahli</h3>
                    <p class="text-gray-600">Tim kami siap membantu Anda menemukan solusi terbaik untuk semua kebutuhan otomotif.</p>
                </div>
            </div>
        </div>
    </section>
@endsection