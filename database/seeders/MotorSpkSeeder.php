<?php

namespace Database\Seeders;

use App\Models\Merk;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class MotorSpkSeeder extends Seeder
{
    /**
     * Memasukkan 50 unit motor SPK secara idempoten (berdasarkan kolom unik `kode`).
     * Tidak menghapus data lama dan aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $adminUserId = User::where('id_user', 'UA001')->value('id_user')
            ?? User::whereIn('role', ['0', '1'])->value('id_user')
            ?? User::value('id_user');

        if (!$adminUserId) {
            throw new \RuntimeException('Tidak ditemukan user admin/showroom di tabel user.');
        }

        $merkIds = Merk::pluck('id', 'nama')->all();

        $rows = [
            ['SPK-001', 'Yamaha', 'Sport', 'R15 BIRU', 2020, 'Baik', 16500000, 155],
            ['SPK-002', 'Yamaha', 'Sport', 'R15 SILVER', 2021, 'Baik', 20500000, 155],
            ['SPK-003', 'Honda', 'Matic', 'SCOOPY COKLAT', 2020, 'Baik', 9500000, 110],
            ['SPK-004', 'Yamaha', 'Matic', 'NMAX ABS ABU ABU', 2019, 'Cukup', 11000000, 155],
            ['SPK-005', 'Honda', 'Matic', 'PCX 160 HITAM', 2021, 'Baik', 18000000, 160],
            ['SPK-006', 'Honda', 'Sport', 'CBR HITAM MERAH', 2018, 'Cukup', 10500000, 150],
            ['SPK-007', 'Honda', 'Matic', 'ALL NEW BEAT BIRU HITAM', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-008', 'Yamaha', 'Matic', 'NMAX CONN HITAM', 2022, 'Baik', 21500000, 155],
            ['SPK-009', 'Yamaha', 'Matic', 'ALL NEW NMAX HITAM', 2021, 'Baik', 18000000, 155],
            ['SPK-010', 'Honda', 'Matic', 'SCOOPY HITAM SILVER', 2022, 'Baik', 13500000, 110],
            ['SPK-011', 'Honda', 'Matic', 'BEAT DELUXE HITAM', 2022, 'Baik', 13500000, 110],
            ['SPK-012', 'Honda', 'Matic', 'GENIO MERAH', 2020, 'Baik', 9500000, 110],
            ['SPK-013', 'Yamaha', 'Sport', 'R15 V4 HITAM', 2022, 'Baik', 24500000, 155],
            ['SPK-014', 'Honda', 'Matic', 'PCX 160 PUTIH', 2021, 'Baik', 18000000, 160],
            ['SPK-015', 'Honda', 'Matic', 'VARIO 150 HITAM', 2020, 'Baik', 9500000, 150],
            ['SPK-016', 'Honda', 'Matic', 'VARIO 160 HITAM', 2023, 'Sangat Baik', 19500000, 160],
            ['SPK-017', 'Honda', 'Matic', 'BEAT DELUXE HITAM', 2022, 'Baik', 13500000, 110],
            ['SPK-018', 'Honda', 'Matic', 'ALL NEW BEAT BIRU HITAM', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-019', 'Yamaha', 'Matic', 'AEROX CONN MERAH', 2021, 'Baik', 18000000, 155],
            ['SPK-020', 'Yamaha', 'Sport', 'R15 HITAM', 2018, 'Cukup', 11000000, 155],
            ['SPK-021', 'Honda', 'Matic', 'VARIO 125 BIRU', 2019, 'Cukup', 7000000, 125],
            ['SPK-022', 'Yamaha', 'Matic', 'FREEGO ABU ABU', 2020, 'Baik', 9500000, 125],
            ['SPK-023', 'Honda', 'Matic', 'BEAT DELUXE BIRU', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-024', 'Honda', 'Matic', 'VARIO 160 MERAH', 2022, 'Baik', 16500000, 160],
            ['SPK-025', 'Honda', 'Matic', 'BEAT DELUXE HIJAU', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-026', 'Yamaha', 'Matic', 'ALL NEW NMAX BIRU', 2021, 'Baik', 18000000, 155],
            ['SPK-027', 'Honda', 'Matic', 'ADV HITAM', 2022, 'Baik', 21500000, 150],
            ['SPK-028', 'Honda', 'Matic', 'BEAT STREET HITAM', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-029', 'Yamaha', 'Matic', 'NMAX HITAM', 2019, 'Cukup', 11000000, 155],
            ['SPK-030', 'Yamaha', 'Sport', 'R15 V3 BIRU', 2017, 'Cukup', 11000000, 155],
            ['SPK-031', 'Honda', 'Matic', 'VARIO 125 KEYLESS', 2022, 'Baik', 13500000, 125],
            ['SPK-032', 'Yamaha', 'Matic', 'NMAX HITAM CUSTOM', 2019, 'Cukup', 11000000, 155],
            ['SPK-033', 'Honda', 'Matic', 'VARIO 125 MERAH', 2021, 'Baik', 11500000, 125],
            ['SPK-034', 'Honda', 'Matic', 'VARIO 150 BIRU', 2017, 'Cukup', 6500000, 150],
            ['SPK-035', 'Honda', 'Bebek', 'REVO HITAM', 2022, 'Baik', 9000000, 110],
            ['SPK-036', 'Yamaha', 'Sport', 'R15 KUNING', 2019, 'Cukup', 13000000, 155],
            ['SPK-037', 'Honda', 'Matic', 'BEAT DELUXE HITAM', 2021, 'Baik', 11500000, 110],
            ['SPK-038', 'Yamaha', 'Sport', 'R15 V3 SILVER', 2021, 'Baik', 20500000, 155],
            ['SPK-039', 'Yamaha', 'Sport', 'R15 V3 HITAM', 2019, 'Cukup', 13000000, 155],
            ['SPK-040', 'Yamaha', 'Matic', 'NMAX PUTIH', 2019, 'Cukup', 11000000, 155],
            ['SPK-041', 'Honda', 'Matic', 'SCOOPY PUTIH', 2022, 'Baik', 13500000, 110],
            ['SPK-042', 'Honda', 'Bebek', 'REVO HITAM', 2022, 'Baik', 9000000, 110],
            ['SPK-043', 'Yamaha', 'Sport', 'R15 KUNING', 2019, 'Cukup', 13000000, 155],
            ['SPK-044', 'Yamaha', 'Matic', 'FINO BIRU', 2018, 'Cukup', 4000000, 125],
            ['SPK-045', 'Honda', 'Sport', 'CB 150SE HITAM', 2017, 'Cukup', 6500000, 150],
            ['SPK-046', 'Yamaha', 'Matic', 'NMAX BIRU', 2019, 'Cukup', 11000000, 155],
            ['SPK-047', 'Yamaha', 'Matic', 'ALL NEW NMAX CUSTOM BIRU', 2022, 'Baik', 21500000, 155],
            ['SPK-048', 'Honda', 'Matic', 'SCOOPY COKLAT', 2023, 'Sangat Baik', 16000000, 110],
            ['SPK-049', 'Honda', 'Sport', 'CB 150 HITAM MERAH', 2018, 'Cukup', 6500000, 150],
            ['SPK-050', 'Yamaha', 'Matic', 'NMAX CON KEY PERAK', 2021, 'Baik', 18000000, 155],
        ];

        foreach ($rows as [$kode, $merk, $tipe, $namaMotor, $tahun, $kondisiRaw, $harga, $cc]) {
            $idProduk = str_replace('-', '', $kode); // SPK001 .. SPK050 (6 char)
            $kondisi = strtolower($kondisiRaw) === 'sangat baik' ? 'sangat baik' : $kondisiRaw;

            Produk::updateOrCreate(
                ['kode' => $kode],
                [
                    'id_produk'       => $idProduk,
                    'id_user'         => $adminUserId,
                    'jenis_iklan'     => 'Showroom',
                    'nama_motor'      => $namaMotor,
                    'merk'            => $merk,
                    'merk_id'         => $merkIds[$merk] ?? null,
                    'tipe'            => $tipe,
                    'transmisi'       => $tipe === 'Matic' ? 'Otomatis' : 'Manual',
                    'tahun'           => $tahun,
                    'kapasitas_mesin' => $cc,
                    'kondisi'         => $kondisi,
                    'harga'           => $harga,
                    'status'          => 'Tersedia',
                    'status_iklan'    => 'Tayang',
                    'foto'            => null, // Placeholder foto otomatis (image/no-image.png)
                    'km'              => null,
                    'deskripsi'       => null,
                ]
            );
        }
    }
}
