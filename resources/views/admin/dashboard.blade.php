<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Mobil Tersedia</h3>
                    <p class="mt-2 text-3xl font-bold text-green-500">{{ $mobilTersedia }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Mobil Dipakai</h3>
                    <p class="mt-2 text-3xl font-bold text-red-500">{{ $mobilDipakai }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Peminjaman Bulan Ini</h3>
                    <p class="mt-2 text-3xl font-bold text-blue-500">{{ $peminjamanBulanIni }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h3 class="font-semibold mb-4 dark:text-gray-200">Perbandingan Status Mobil</h3>
                    <canvas id="mobilStatusChart"></canvas>
                </div>
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h3 class="font-semibold mb-4 dark:text-gray-200">Peminjaman Berdasarkan Tipe Mobil</h3>
                    <canvas id="mobilTipeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Karena kita menggunakan middleware 'auth:sanctum' via cookie,
        // kita bisa langsung fetch ke endpoint API tanpa perlu token manual.
        fetch('/api/dashboard-stats')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil data statistik');
                }
                return response.json();
            })
            .then(data => {
                // 1. Grafik Status Mobil (Pie Chart)
                const mobilStatusCtx = document.getElementById('mobilStatusChart').getContext('2d');
                new Chart(mobilStatusCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Tersedia', 'Dipakai'],
                        datasets: [{
                            data: [data.mobil_status.tersedia || 0, data.mobil_status.dipakai || 0],
                            backgroundColor: ['#10B981', '#EF4444'],
                            hoverOffset: 4
                        }]
                    }
                });

                // 2. Grafik Peminjaman per Tipe (Bar Chart)
                const mobilTipeCtx = document.getElementById('mobilTipeChart').getContext('2d');
                new Chart(mobilTipeCtx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(data.peminjaman_per_tipe),
                        datasets: [{
                            label: 'Jumlah Peminjaman',
                            data: Object.values(data.peminjaman_per_tipe),
                            backgroundColor: 'rgba(59, 130, 246, 0.5)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: { scales: { y: { beginAtZero: true } } }
                });
            })
            .catch(error => console.error('Error fetching chart data:', error));
    });
</script>
@endpush