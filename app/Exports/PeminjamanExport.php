<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PeminjamanExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function($item) {
            return [
                'Tanggal Keluar' => $item->tanggal_keluar,
                'Peminjam' => $item->user->name,
                'Mobil' => $item->mobil->merk . ' (' . $item->mobil->nomor_plat . ')',
                'Supir' => $item->supir->name,
                'Tujuan' => $item->tujuan,
                'Status' => $item->status,
            ];
        });
    }
    public function headings(): array
    {
        return [
            'Tanggal Keluar',
            'Peminjam',
            'Mobil',
            'Supir',
            'Tujuan',
            'Status',
        ];
    }
}
