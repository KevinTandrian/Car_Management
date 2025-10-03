<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobils = Mobil::latest()->get();
        return view('admin.mobil.index', compact('mobils'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_plat' => 'required|unique:mobil,nomor_plat',
            'merk' => 'required',
            'tipe' => 'required',
            'tahun' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/mobil');
            $data['foto'] = $path;
        }

        Mobil::create($data);

        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, Mobil $mobil)
    {
        // Tampilan edit akan kita buat nanti
        // return view('admin.mobil.edit', compact('mobil'));
        return "Halaman Edit untuk Mobil ID: {$mobil->id}"; // Placeholder
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id, Mobil $mobil)
    {
         // Logic untuk update data
        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Mobil $mobil)
    {
                // Hapus foto jika ada
        if ($mobil->foto) {
            Storage::disk('public')->delete($mobil->foto);
        }
        $mobil->delete();
        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil dihapus.');
    }
   
}


