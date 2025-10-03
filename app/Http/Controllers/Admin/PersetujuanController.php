<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersetujuanController extends Controller
{
    public function index()
    {
        $pengajuan = Peminjaman::with(['user', 'mobil', 'supir'])
                                ->where('status_persetujuan', 'pending')
                                ->latest()->get();

        return view('admin.persetujuan.index', compact('pengajuan'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        // Pastikan mobil masih tersedia sebelum disetujui
        if ($peminjaman->mobil->status != 'tersedia') {
            return back()->with('error', 'Gagal! Mobil ini sudah dipinjam pada waktu yang bersamaan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update(['status_persetujuan' => 'approved']);
            $peminjaman->mobil->update(['status' => 'dipakai']);
        });

        // Di sini Anda bisa menambahkan notifikasi ke user
        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    // app/Http/Controllers/Admin/PersetujuanController.php

public function reject(Request $request, Peminjaman $peminjaman)
{
    // Validasi ini memastikan admin wajib mengisi alasan
    $request->validate(['catatan_penolakan' => 'required|string|max:255']);

    $peminjaman->update([
        'status_persetujuan' => 'rejected',
        'catatan_penolakan' => $request->catatan_penolakan,
    ]);

    // Opsi: Tambahkan notifikasi ke user
    return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
}
}
