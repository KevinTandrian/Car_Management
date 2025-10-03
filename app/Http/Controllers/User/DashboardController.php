<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
     public function index()
        {
        $mobilTersedia = Mobil::where('status', 'tersedia')->get();
        $riwayatPribadi = Peminjaman::where('user_id', Auth::id())->latest()->get();

        // PENAMBAHAN LOGIKA: Cek apakah user punya peminjaman aktif
        $hasActiveLoan = Peminjaman::where('user_id', Auth::id())
                               ->where('status', 'dipakai')
                               ->where('status_persetujuan', 'approved') 
                               ->exists(); // 'exists()' lebih efisien daripada 'count() > 0'

        return view('user.dashboard', compact('mobilTersedia', 'hasActiveLoan'));
    }
}
