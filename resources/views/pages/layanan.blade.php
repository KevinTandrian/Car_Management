{{-- File: resources/views/pages/layanan.blade.php --}}
@extends('layouts.public')

@section('title', 'Layanan Kami - PT Suraco Abdi Jaya Motor')

@section('content')
    <div class="bg-white py-16 sm:py-24">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Layanan Komprehensif Kami</h2>
                <p class="mt-6 text-lg leading-8 text-gray-600">
                    Kami menyediakan solusi otomotif lengkap yang dirancang untuk menjaga kendaraan Anda dalam kondisi prima.
                </p>
            </div>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                {{-- Layanan 1: Servis Berkala --}}
                <div class="p-8 bg-gray-50 rounded-xl shadow-md border border-gray-100">
                    <div class="flex-shrink-0">
                        {{-- SVG Icon --}}
                        <svg class="h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.472-2.472a3.375 3.375 0 00-4.773-4.773L6.75 5.25l-2.472 2.472a3.375 3.375 0 004.773 4.773z" /></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-bold text-gray-900">Servis Berkala & Perbaikan</h3>
                    <p class="mt-2 text-base text-gray-600">Perawatan rutin dan perbaikan umum oleh teknisi ahli menggunakan peralatan standar industri.</p>
                </div>

                {{-- Layanan 2: Suku Cadang Asli --}}
                <div class="p-8 bg-gray-50 rounded-xl shadow-md border border-gray-100">
                     <div class="flex-shrink-0">
                        {{-- SVG Icon --}}
                       <svg class="h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-bold text-gray-900">Jaminan Suku Cadang Asli</h3>
                    <p class="mt-2 text-base text-gray-600">Kami menjamin keaslian setiap suku cadang yang digunakan untuk performa optimal.</p>
                </div>

                {{-- Layanan 3: Body Repair & Paint --}}
                <div class="p-8 bg-gray-50 rounded-xl shadow-md border border-gray-100">
                     <div class="flex-shrink-0">
                        {{-- SVG Icon --}}
                        <svg class="h-10 w-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-bold text-gray-900">Body Repair & Painting</h3>
                    <p class="mt-2 text-base text-gray-600">Mengembalikan kondisi bodi dan cat mobil Anda seperti baru dengan teknologi cat oven.</p>
                </div>
            </div>
        </div>
    </div>
@endsection