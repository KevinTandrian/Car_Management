{{-- File: resources/views/pages/tentang.blade.php --}}
@extends('layouts.public')

@section('title', 'Tentang Kami - PT Suraco Abdi Jaya Motor')

@section('content')
    <div class="bg-white py-16 sm:py-24">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="max-w-2xl mx-auto lg:max-w-4xl">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl text-center">Tentang PT Suraco Abdi Jaya Motor</h2>
                <p class="mt-6 text-lg leading-8 text-gray-600 text-center">
                    Kami adalah perusahaan terdepan di industri otomotif, berdedikasi untuk memberikan inovasi, kualitas, dan layanan pelanggan yang tak tertandingi sejak pendirian kami.
                </p>
                
                <div class="mt-16 space-y-20 lg:mt-20 lg:space-y-20">
                    {{-- Visi --}}
                    <div class="flex flex-col-reverse lg:flex-row items-center gap-x-8 gap-y-10">
                        <div class="lg:flex-auto">
                            <h3 class="text-2xl font-bold tracking-tight text-gray-900">Visi Kami</h3>
                            <p class="mt-6 text-base leading-7 text-gray-600">
                                Menjadi pemimpin pasar dalam industri otomotif nasional yang dikenal karena inovasi, integritas, dan kontribusi positif terhadap masyarakat. Kami bercita-cita untuk menetapkan standar baru dalam pengalaman pelanggan dan keberlanjutan operasional.
                            </p>
                        </div>
                        <div class="lg:w-96 lg:flex-none">
                            {{-- GANTI PLACEHOLDER DENGAN TAG IMG INI --}}
                            <img src="https://images.unsplash.com/photo-1551830820-330a71b99659?q=80&w=1287" alt="Visi Perusahaan" class="w-full h-auto rounded-lg shadow-lg">
                        </div>
                    </div>
                    
                    {{-- Misi --}}
                    <div class="flex flex-col lg:flex-row items-center gap-x-8 gap-y-10">
                         <div class="lg:w-96 lg:flex-none">
                            {{-- GANTI PLACEHOLDER DENGAN TAG IMG INI --}}
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1470" alt="Tim Bekerja" class="w-full h-auto rounded-lg shadow-lg">
                        </div>
                        <div class="lg:flex-auto">
                            <h3 class="text-2xl font-bold tracking-tight text-gray-900">Misi Kami</h3>
                            <ul class="mt-6 space-y-4 text-base leading-7 text-gray-600 list-disc list-inside">
                                <li>Menyediakan produk dan layanan berkualitas tinggi yang melebihi ekspektasi pelanggan.</li>
                                <li>Membangun tim yang kompeten, bersemangat, dan berintegritas tinggi.</li>
                                <li>Mengadopsi teknologi terkini untuk efisiensi dan inovasi berkelanjutan.</li>
                                <li>Menjalankan bisnis secara etis dan bertanggung jawab terhadap lingkungan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection