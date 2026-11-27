<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProdukExport implements FromCollection, WithHeadings, WithMapping
{
    protected ?string $tanggalAwal;
    protected ?string $tanggalAkhir;

    public function __construct(?string $tanggalAwal = null, ?string $tanggalAkhir = null)
    {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $query = Produk::query();

        if ($this->tanggalAwal && $this->tanggalAkhir) {
            $query->whereDate('created_at', '>=', $this->tanggalAwal)
                  ->whereDate('created_at', '<=', $this->tanggalAkhir);
        }

        return $query->orderBy('id_produk', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID Produk',
            'Nama Motor',
            'Merk',
            'Tipe',
            'Tahun',
            'Kapasitas Mesin',
            'Kondisi',
            'Harga',
            'Status',
            'Tanggal Input',
        ];
    }

    public function map($produk): array
    {
        return [
            $produk->id_produk,
            $produk->nama_motor,
            $produk->merk,
            $produk->tipe,
            $produk->tahun,
            $produk->kapasitas_mesin . ' cc',
            ucfirst($produk->kondisi),
            $produk->harga,
            $produk->status,
            $produk->created_at ? $produk->created_at->format('d-m-Y H:i') : '-',
        ];
    }
}