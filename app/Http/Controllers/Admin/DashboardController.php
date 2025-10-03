<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; 

class DashboardController extends Controller
{
     public function index()
    {
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDipakai = Mobil::where('status', 'dipakai')->count();
        $peminjamanBulanIni = Peminjaman::whereMonth('tanggal_keluar', Carbon::now()->month)->count();

        return view('admin.dashboard', compact('mobilTersedia', 'mobilDipakai', 'peminjamanBulanIni'));
    }
    public function getDashboardStats()
{
    $stats = [
        'mobil_status' => Mobil::select('status', DB::raw('count(*) as total'))
                               ->groupBy('status')->pluck('total', 'status'),
        'peminjaman_per_bulan' => Peminjaman::select(DB::raw('MONTH(tanggal_keluar) as bulan'), DB::raw('count(*) as total'))
                                             ->whereYear('tanggal_keluar', date('Y'))
                                             ->groupBy('bulan')->pluck('total', 'bulan'),
        'peminjaman_per_tipe' => Mobil::join('peminjaman', 'mobil.id', '=', 'peminjaman.mobil_id')
                                      ->select('mobil.tipe', DB::raw('count(peminjaman.id) as total'))
                                      ->groupBy('mobil.tipe')->pluck('total', 'tipe'),
    ];
    return response()->json($stats);
}
}
