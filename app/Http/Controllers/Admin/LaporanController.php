<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;


class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'mobil', 'supir']);

        // Implementasi Filter
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }
        // ... filter lainnya

        $laporans = $query->latest()->get();

        return view('admin.laporan.index', compact('laporans'));
    }

    public function export(Request $request)
    {
        // Logic filter yang sama seperti di method index
        $query = Peminjaman::with(['user', 'mobil', 'supir']);
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal_keluar', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }
        $data = $query->latest()->get();

        return Excel::download(new PeminjamanExport($data), 'laporan-peminjaman.xlsx');
    }
}
