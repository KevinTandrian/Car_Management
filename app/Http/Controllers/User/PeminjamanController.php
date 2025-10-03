<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Supir;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\PeminjamanBaru;

class PeminjamanController extends Controller
{
    public function create()
    {
        $mobils = Mobil::where('status', 'tersedia')->get();
        $supirs = Supir::where('status', 'aktif')->get();
        return view('user.peminjaman.create', compact('mobils', 'supirs'));
    }

    public function index()
    {
    // TAMBAHKAN ->with(['mobil', 'supir']) untuk Eager Loading
    $riwayatPribadi = Peminjaman::with(['mobil', 'supir'])
                                ->where('user_id', Auth::id())
                                ->latest()
                                ->get();
                                
    return view('user.peminjaman.index', compact('riwayatPribadi'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
        'mobil_id' => 'required|exists:mobil,id',
        'supir_id' => 'required|exists:supir,id',
        'tujuan' => 'required',
        'tanggal_keluar' => 'required|date|after_or_equal:today',
        'jam_keluar' => 'required',
    ]);
        // Cek apakah user sudah punya peminjaman aktif4
        $mobil = Mobil::findOrFail($request->mobil_id);
         if ($mobil->status != 'tersedia') {
        return redirect()->back()->withErrors(['mobil_id' => 'Mobil ini sudah tidak tersedia.']);
        }


        DB::transaction(function () use ($request) {
        $peminjaman = Peminjaman::create([
        'user_id' => Auth::id(),
        'mobil_id' => $request->mobil_id,
        'supir_id' => $request->supir_id,
        'tujuan' => $request->tujuan,
        'tanggal_keluar' => $request->tanggal_keluar,
        'jam_keluar' => $request->jam_keluar,
        'status' => 'dipakai', // Status peminjaman
        'status_persetujuan' => 'pending', // Status persetujuan
        ]);
        
        PeminjamanBaru::dispatch($peminjaman);

        return redirect()->route('user.peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan.');    

        });

    }
    
    public function returnForm(Peminjaman $peminjaman)
    {
        // Pastikan hanya user yang bersangkutan yang bisa mengembalikan
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }
        return view('user.peminjaman.return', compact('peminjaman'));
    }

    public function returnSubmit(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
            'jam_kembali' => 'required',
            'foto_pengembalian' => 'required|image|max:2048',
        ]);

        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }
        
        DB::transaction(function () use ($request, $peminjaman) {
            $path = $request->file('foto_pengembalian')->store('public/pengembalian');

            $peminjaman->update([
                'tanggal_kembali' => $request->tanggal_kembali,
                'jam_kembali' => $request->jam_kembali,
                'foto_pengembalian' => $path,
                'status' => 'dikembalikan',
            ]);

            // Update status mobil menjadi tersedia
            $peminjaman->mobil->update(['status' => 'tersedia']);
        });

        return redirect()->route('user.dashboard')->with('success', 'Mobil berhasil dikembalikan.');
    }
}
