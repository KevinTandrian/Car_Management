{{-- File: resources/views/user/peminjaman/return.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Pengembalian Mobil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="mb-6 border-b pb-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium">Anda akan mengembalikan:</h3>
                        <p class="mt-1 text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                            {{ $peminjaman->mobil->merk }} {{ $peminjaman->mobil->tipe }}
                        </p>
                        <p class="text-md text-gray-600 dark:text-gray-400">
                            {{ $peminjaman->mobil->nomor_plat }}
                        </p>
                    </div>

                    {{-- Form harus menggunakan enctype untuk upload file --}}
                    <form method="POST" action="{{ route('user.peminjaman.returnSubmit', $peminjaman->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH') {{-- Method untuk update adalah PATCH --}}
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="tanggal_kembali" :value="__('Tanggal Kembali')" />
                                <x-text-input id="tanggal_kembali" class="block mt-1 w-full" type="date" name="tanggal_kembali" :value="old('tanggal_kembali', now()->toDateString())" required />
                                <x-input-error :messages="$errors->get('tanggal_kembali')" class="mt-2" />
                            </div>
                            
                            <div>
                                <x-input-label for="jam_kembali" :value="__('Jam Kembali')" />
                                <x-text-input id="jam_kembali" class="block mt-1 w-full" type="time" name="jam_kembali" :value="old('jam_kembali', now()->toTimeString())" required />
                                <x-input-error :messages="$errors->get('jam_kembali')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="foto_pengembalian" :value="__('Upload Foto Mobil Saat Kembali')" />
                            <input id="foto_pengembalian" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="foto_pengembalian" required>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">PNG, JPG, atau GIF (MAX. 2MB).</p>
                            <x-input-error :messages="$errors->get('foto_pengembalian')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('user.dashboard') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Selesaikan Peminjaman') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>