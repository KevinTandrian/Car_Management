{{-- resources/views/user/peminjaman/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Peminjaman Mobil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('user.peminjaman.store') }}">
                        @csrf
                        
                        <div class="mt-4">
    <x-input-label for="mobil_id" :value="__('Pilih Mobil (Tersedia)')" />
    <select name="mobil_id" id="mobil_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
        @foreach ($mobils as $mobil)
            <option value="{{ $mobil->id }}" 
                {{-- Tambahkan kondisi ini untuk memilih mobil secara otomatis --}}
                @if(request()->get('mobil_id') == $mobil->id) selected @endif
            >
                {{ $mobil->merk }} {{ $mobil->tipe }} - {{ $mobil->nomor_plat }}
            </option>
        @endforeach
    </select>
</div>

                        <div class="mt-4">
                            <x-input-label for="supir_id" :value="__('Pilih Supir')" />
                            <select name="supir_id" id="supir_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                @foreach ($supirs as $supir)
                                    <option value="{{ $supir->id }}">{{ $supir->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-4">
                            <x-input-label for="tujuan" :value="__('Tujuan Peminjaman')" />
                            <x-text-input id="tujuan" class="block mt-1 w-full" type="text" name="tujuan" required />
                        </div>
                        
                        <div class="mt-4">
                            <x-input-label for="tanggal_keluar" :value="__('Tanggal Keluar')" />
                            <x-text-input id="tanggal_keluar" class="block mt-1 w-full" type="date" name="tanggal_keluar" required />
                        </div>
                        
                        <div class="mt-4">
                            <x-input-label for="jam_keluar" :value="__('Jam Keluar')" />
                            <x-text-input id="jam_keluar" class="block mt-1 w-full" type="time" name="jam_keluar" required />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Pinjam') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>