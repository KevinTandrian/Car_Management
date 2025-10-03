{{-- File: resources/views/pages/kontak.blade.php --}}
@extends('layouts.public')

@section('title', 'Hubungi Kami - PT Suraco Abdi Jaya Motor')

@section('content')
<div class="bg-white py-16 sm:py-24">
    <div class="container mx-auto px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Hubungi Kami</h2>
            <p class="mt-6 text-lg leading-8 text-gray-600">
                Kami siap membantu Anda. Silakan hubungi kami melalui informasi di bawah atau kirimkan pesan melalui form.
            </p>
        </div>
        <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-16">
            {{-- Info Kontak --}}
            <div class="space-y-8">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Alamat Kantor</h3>
                    <p class="mt-2 text-gray-600">Jl. A. P. Pettarani No. 1, Makassar, Sulawesi Selatan, Indonesia</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Telepon</h3>
                    <p class="mt-2 text-gray-600">(0411) 123-456</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                    <p class="mt-2 text-gray-600">info@suraco-jaya.com</p>
                </div>
            </div>
            {{-- Form Kontak --}}
            <div>
                {{-- Logika pengiriman email belum diimplementasikan, ini hanya tampilan --}}
                <form action="#" method="POST">
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                         <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Pesan</label>
                            <textarea name="message" id="message" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700">Kirim Pesan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection