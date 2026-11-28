<?php 

namespace App\Http\Controllers; 

use Illuminate\Http\Request; 
use App\Models\Laporan;
use App\Models\Produk; 
use App\Models\Ulasan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BerandaController extends Controller 
{ 
    public function berandaBackend(Request $request) 
    { 
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $periode = $request->query('periode', '6m');

        // 4 Metrik Utama Dashboard (100% data asli)
        $iklanMenungguReview = Produk::where('status_iklan', 'Menunggu Review')->count();
        $laporanMasuk = Laporan::whereIn('status', ['baru', 'diproses'])->count();
        $totalMotorTersedia = Produk::tayang()->count();

        // Jumlah motor terjual pada bulan ini berdasarkan status produk
        $motorTerjualBulanIni = Produk::where('status', 'Terjual')
            ->whereMonth('updated_at', $bulanIni)
            ->whereYear('updated_at', $tahunIni)
            ->count();

        // Total transaksi pada bulan ini
        $totalTransaksiBulanIni = DB::table('order')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();

        // Total pendapatan dari transaksi berhasil pada bulan ini
        $pendapatanBulanIni = DB::table('order')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->whereIn('status', ['paid', 'completed', 'settlement', 'selesai', 'Selesai'])
            ->sum('total');

        // Antrean review iklan terbaru
        $antreanReview = Produk::where('status_iklan', 'Menunggu Review')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Mengambil transaksi terbaru
        $transaksiTerbaru = DB::table('order as o')
            ->leftJoin('order_item as oi', 'o.id_order', '=', 'oi.id_order')
            ->leftJoin('produk as p', 'oi.id_produk', '=', 'p.id_produk')
            ->select(
                'o.id_order',
                'o.id_customer',
                'o.status',
                'o.total',
                'o.created_at',
                DB::raw('GROUP_CONCAT(p.nama_motor SEPARATOR ", ") as nama_motor')
            )
            ->groupBy(
                'o.id_order',
                'o.id_customer',
                'o.status',
                'o.total',
                'o.created_at'
            )
            ->orderBy('o.created_at', 'desc')
            ->take(5)
            ->get();

        // Data grafik penjualan nyata sesuai filter periode (1m = 30 hari, 6m = 6 bulan, 1y = 12 bulan)
        $grafikLabels = [];
        $grafikPenjualan = [];

        if ($periode === '1m') {
            for ($i = 29; $i >= 0; $i--) {
                $tanggal = Carbon::now()->subDays($i);
                $grafikLabels[] = $tanggal->translatedFormat('d M');
                $grafikPenjualan[] = (int) Produk::where('status', 'Terjual')
                    ->whereDate('updated_at', $tanggal->toDateString())
                    ->count();
            }
        } else {
            $bulanCount = $periode === '1y' ? 11 : 5;
            for ($i = $bulanCount; $i >= 0; $i--) {
                $tanggal = Carbon::now()->subMonths($i);
                $grafikLabels[] = $tanggal->translatedFormat('M Y');
                $grafikPenjualan[] = (int) Produk::where('status', 'Terjual')
                    ->whereMonth('updated_at', $tanggal->month)
                    ->whereYear('updated_at', $tanggal->year)
                    ->count();
            }
        }

        // Hasil analisis TOPSIS
        $hasilTopsis = $this->hitungTopsisDashboard();

        return view('backend.v_beranda.index', [ 
            'judul' => 'Beranda', 
            'sub' => 'Halaman Beranda',
            'iklanMenungguReview' => $iklanMenungguReview,
            'laporanMasuk' => $laporanMasuk,
            'antreanReview' => $antreanReview,
            'totalMotorTersedia' => $totalMotorTersedia,
            'motorTerjualBulanIni' => $motorTerjualBulanIni,
            'totalTransaksiBulanIni' => $totalTransaksiBulanIni,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'transaksiTerbaru' => $transaksiTerbaru,
            'grafikLabels' => $grafikLabels,
            'grafikPenjualan' => $grafikPenjualan,
            'hasilTopsis' => $hasilTopsis,
        ]); 
    } 

    private function hitungTopsisDashboard()
    {
        // Prioritas analisis untuk motor yang masih tersedia
        $produk = Produk::where('status', 'Tersedia')->get();

        // Kalau tidak ada motor tersedia, tetap ambil semua produk agar hasil TOPSIS muncul
        if ($produk->isEmpty()) {
            $produk = Produk::all();
        }

        if ($produk->isEmpty()) {
            return collect();
        }

        // Bobot kriteria
        $bobot = [
            'harga' => 0.35,
            'tahun' => 0.25,
            'km' => 0.25,
            'kondisi' => 0.15,
        ];

        // Matriks keputusan
        $data = $produk->map(function ($item) {
            return [
                'id_produk' => $item->id_produk,
                'nama_motor' => $item->nama_motor,
                'merk' => $item->merk,
                'tahun' => (float) $item->tahun,
                'harga' => (float) $item->harga,
                'km' => (float) ($item->km ?? 0),
                'kondisi' => $this->nilaiKondisi($item->kondisi),
            ];
        });

        // Pembagi normalisasi
        $pembagi = [
            'harga' => sqrt($data->sum(fn ($item) => pow($item['harga'], 2))),
            'tahun' => sqrt($data->sum(fn ($item) => pow($item['tahun'], 2))),
            'km' => sqrt($data->sum(fn ($item) => pow($item['km'], 2))),
            'kondisi' => sqrt($data->sum(fn ($item) => pow($item['kondisi'], 2))),
        ];

        foreach ($pembagi as $key => $value) {
            if ($value == 0) {
                $pembagi[$key] = 1;
            }
        }

        // Normalisasi terbobot
        $normalisasi = $data->map(function ($item) use ($pembagi, $bobot) {
            return [
                'id_produk' => $item['id_produk'],
                'nama_motor' => $item['nama_motor'],
                'merk' => $item['merk'],
                'tahun' => $item['tahun'],

                // harga dan km = cost
                'harga' => ($item['harga'] / $pembagi['harga']) * $bobot['harga'],
                'km' => ($item['km'] / $pembagi['km']) * $bobot['km'],

                // tahun dan kondisi = benefit
                'tahun_nilai' => ($item['tahun'] / $pembagi['tahun']) * $bobot['tahun'],
                'kondisi' => ($item['kondisi'] / $pembagi['kondisi']) * $bobot['kondisi'],
            ];
        });

        // Solusi ideal
        $idealPositif = [
            'harga' => $normalisasi->min('harga'),
            'km' => $normalisasi->min('km'),
            'tahun_nilai' => $normalisasi->max('tahun_nilai'),
            'kondisi' => $normalisasi->max('kondisi'),
        ];

        $idealNegatif = [
            'harga' => $normalisasi->max('harga'),
            'km' => $normalisasi->max('km'),
            'tahun_nilai' => $normalisasi->min('tahun_nilai'),
            'kondisi' => $normalisasi->min('kondisi'),
        ];

        // Nilai preferensi
        $hasil = $normalisasi->map(function ($item) use ($idealPositif, $idealNegatif) {
            $jarakPositif = sqrt(
                pow($item['harga'] - $idealPositif['harga'], 2) +
                pow($item['km'] - $idealPositif['km'], 2) +
                pow($item['tahun_nilai'] - $idealPositif['tahun_nilai'], 2) +
                pow($item['kondisi'] - $idealPositif['kondisi'], 2)
            );

            $jarakNegatif = sqrt(
                pow($item['harga'] - $idealNegatif['harga'], 2) +
                pow($item['km'] - $idealNegatif['km'], 2) +
                pow($item['tahun_nilai'] - $idealNegatif['tahun_nilai'], 2) +
                pow($item['kondisi'] - $idealNegatif['kondisi'], 2)
            );

            $nilaiPreferensi = ($jarakPositif + $jarakNegatif) == 0
                ? 0
                : $jarakNegatif / ($jarakPositif + $jarakNegatif);

            return [
                'id_produk' => $item['id_produk'],
                'nama_motor' => $item['nama_motor'],
                'merk' => $item['merk'],
                'tahun' => $item['tahun'],
                'nilai_preferensi' => $nilaiPreferensi,
            ];
        });

        return $hasil
            ->sortByDesc('nilai_preferensi')
            ->values()
            ->take(5);
    }

    private function nilaiKondisi(?string $kondisi): int
    {
        if ($kondisi == 'sangat baik' || $kondisi == 'Sangat Baik') {
            return 4;
        }

        if ($kondisi == 'baik' || $kondisi == 'Baik') {
            return 3;
        }

        if ($kondisi == 'cukup' || $kondisi == 'Cukup') {
            return 2;
        }

        if ($kondisi == 'perlu perhatian' || $kondisi == 'Perlu Perhatian') {
            return 1;
        }

        return 1;
    }

    public function index() 
    { 
        // Produk yang tampil di halaman beranda/customer (hanya yang sudah lolos review & tayang)
        $produk = Produk::with('user')
            ->tayang()
            ->urutanMarketplace()
            ->paginate(6); 

        // Total motor yang sudah terjual
        $motorTerjual = Produk::where('status', 'Terjual')->count();

        // Total motor yang masih tersedia & tayang
        $motorTersedia = Produk::tayang()->count();

        // Total pelanggan terdaftar
        $pelangganTerdaftar = DB::table('customer')->count();

        // Total transaksi yang sudah selesai/berhasil
        $transaksiSelesai = DB::table('order')
            ->whereIn('status', ['paid', 'completed', 'settlement', 'selesai', 'Selesai'])
            ->count();

        // Ulasan terbaru dari pelanggan
        $ulasan = Ulasan::with(['user', 'orderItem.produk'])
            ->whereNotNull('komentar')
            ->where('komentar', '!=', '')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('v_beranda.index', [ 
            'judul' => 'Halaman Beranda', 
            'produk' => $produk,
            'motorTerjual' => $motorTerjual,
            'motorTersedia' => $motorTersedia,
            'pelangganTerdaftar' => $pelangganTerdaftar,
            'transaksiSelesai' => $transaksiSelesai,
            'ulasan' => $ulasan,
        ]); 
    } 
}