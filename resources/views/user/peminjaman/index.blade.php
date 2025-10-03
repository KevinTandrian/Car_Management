{{-- File: resources/views/user/peminjaman/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Riwayat Peminjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Mobil & Supir</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal Keluar</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal Kembali</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($riwayatPribadi as $peminjaman)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{-- PERBAIKAN: Gunakan null coalescing operator (??) --}}
                                            <div class="font-medium dark:text-white">{{ $peminjaman->mobil->merk ?? '[Mobil Dihapus]' }} ({{ $peminjaman->mobil->nomor_plat ?? 'N/A' }})</div>
                                            <div class="text-sm text-gray-500">Supir: {{ $peminjaman->supir->nama ?? '[Supir Dihapus]' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($peminjaman->tanggal_keluar)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($peminjaman->status_persetujuan == 'pending')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                            @elseif ($peminjaman->status_persetujuan == 'rejected')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Ditolak</span>
                                            @elseif ($peminjaman->status == 'dipakai')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Dipakai</span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($peminjaman->status == 'dipakai' && $peminjaman->status_persetujuan == 'approved')
                                                <a href="{{ route('user.peminjaman.returnForm', $peminjaman->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200 font-semibold">Kembalikan</a>
                                            @endif
                                        </td>
                                    </tr>
                                            @if ($peminjaman->status_persetujuan == 'rejected' && $peminjaman->catatan_penolakan)
            <tr class="bg-red-50 dark:bg-red-900/10">
                <td colspan="5" class="px-6 py-2 text-sm text-red-700 dark:text-red-300">
                    <strong>Alasan Ditolak:</strong> {{ $peminjaman->catatan_penolakan }}
                </td>
            </tr>
        @endif  
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">Anda belum pernah melakukan peminjaman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>