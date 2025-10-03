{{-- File: resources/views/user/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Selamat Datang, {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if ($hasActiveLoan)
                <div class="bg-yellow-50 dark:bg-gray-800 border-l-4 border-yellow-400 text-yellow-800 dark:text-yellow-300 p-6 rounded-r-lg shadow-md mb-8" role="alert">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-bold">Anda Memiliki Peminjaman Aktif</p>
                            <p class="text-sm">Silakan kembalikan mobil Anda saat ini sebelum melakukan peminjaman baru. Lihat detail di menu <a href="{{ route('user.peminjaman.index') }}" class="font-semibold underline hover:text-yellow-600">Pinjaman Saya</a>.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="mb-8">
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Pilih Mobil Tersedia</h3>
                    <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">Siap untuk perjalanan Anda berikutnya? Pilih mobil di bawah ini.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse ($mobilTersedia as $mobil)
                        <div class="bg-white dark:bg-gray-800/50 dark:backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden group transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                            <div class="relative w-full h-56">
                                <img src="{{ URL::asset('/images/avanza-merah.png') }}" alt="Gambar Mobil Avanza" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                <div class="absolute top-0 right-0 bg-green-500 text-white text-xs font-bold px-3 py-1 m-4 rounded-full">Tersedia</div>
                            </div>
                            
                            <div class="p-6">
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $mobil->merk }} {{ $mobil->tipe }}</h4>
                                <p class="text-gray-600 dark:text-gray-400 font-mono tracking-wider">{{ $mobil->nomor_plat }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tahun Produksi: {{ $mobil->tahun }}</p>
                            </div>

                            <div class="p-6 mt-auto bg-gray-50 dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700">
                                <a href="{{ route('user.peminjaman.create', ['mobil_id' => $mobil->id]) }}" 
                                   class="w-full text-center flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 transition duration-150">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                    Pinjam Sekarang
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white dark:bg-gray-800 p-8 rounded-lg text-center">
                            <p class="text-gray-500 dark:text-gray-400 text-lg">Mohon maaf, tidak ada mobil yang tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</x-app-layout>