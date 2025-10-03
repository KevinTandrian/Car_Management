{{-- resources/views/admin/mobil/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Mobil Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.mobil.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <x-input-label for="nomor_plat" :value="__('Nomor Plat')" />
                            <x-text-input id="nomor_plat" class="block mt-1 w-full" type="text" name="nomor_plat" required />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="merk" :value="__('Merk')" />
                            <x-text-input id="merk" class="block mt-1 w-full" type="text" name="merk" required />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="tipe" :value="__('Tipe')" />
                            <x-text-input id="tipe" class="block mt-1 w-full" type="text" name="tipe" required />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="tahun" :value="__('Tahun')" />
                            <x-text-input id="tahun" class="block mt-1 w-full" type="number" name="tahun" required />
                        </div>
                         <div class="mt-4">
                            <x-input-label for="foto" :value="__('Foto Mobil')" />
                            <input type="file" id="foto" name="foto" class="block mt-1 w-full text-gray-900 dark:text-gray-100">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Simpan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>