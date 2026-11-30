<?php 

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller; 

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

        // Data Sankey Flow nyata (Segmen Merk -> Segmen Terjual / Status Unit) untuk Mode Value (Rp) & Volume (Unit)
        $produkQuery = Produk::query();
        if ($periode === '1m') {
            $produkQuery->where('created_at', '>=', Carbon::now()->subDays(30));
        } elseif ($periode === '6m') {
            $produkQuery->where('created_at', '>=', Carbon::now()->subMonths(6));
        } elseif ($periode === '1y') {
            $produkQuery->where('created_at', '>=', Carbon::now()->subYear());
        }
        $produkList = $produkQuery->get(['merk', 'harga', 'status', 'status_iklan']);
        if ($produkList->isEmpty()) {
            $produkList = Produk::all(['merk', 'harga', 'status', 'status_iklan']);
        }

        $classifyLeft = function ($p) {
            $raw = trim((string) ($p->merk ?? 'Lainnya'));
            $merk = $raw !== '' ? ucwords(strtolower($raw)) : 'Lainnya';
            $key = 'M_' . strtoupper(preg_replace('/[^A-Z0-9]/i', '', $merk));
            $code = strtoupper(substr($merk, 0, 8));
            return ['key' => $key, 'code' => $code, 'label' => $merk, 'group' => $merk];
        };

        $classifyRight = function ($p) {
            $status = strtolower(trim((string) ($p->status ?? '')));
            $statusIklan = strtolower(trim((string) ($p->status_iklan ?? '')));
            if ($status === 'terjual' || $statusIklan === 'terjual') {
                return ['key' => 'S_TERJUAL', 'code' => 'TERJUAL', 'label' => 'Terjual', 'group' => 'Terjual'];
            }
            if ($status === 'dipesan') {
                return ['key' => 'S_DIPESAN', 'code' => 'DIPESAN', 'label' => 'Dipesan (Escrow)', 'group' => 'Dipesan'];
            }
            if ($statusIklan === 'menunggu review') {
                return ['key' => 'S_REVIEW', 'code' => 'REVIEW', 'label' => 'Menunggu Review', 'group' => 'Review'];
            }
            return ['key' => 'S_TERSEDIA', 'code' => 'TERSEDIA', 'label' => 'Tersedia (Tayang)', 'group' => 'Tersedia'];
        };

        $leftNodesMap = [];
        $rightNodesMap = [];
        $flowsMap = [];
        $totalNilaiStok = 0;

        foreach ($produkList as $p) {
            $l = $classifyLeft($p);
            $r = $classifyRight($p);
            $val = max(0, (float) ($p->harga ?? 0));
            $totalNilaiStok += $val;

            if (!isset($leftNodesMap[$l['key']])) {
                $leftNodesMap[$l['key']] = $l + ['value' => 0, 'volume' => 0];
            }
            $leftNodesMap[$l['key']]['value'] += $val;
            $leftNodesMap[$l['key']]['volume'] += 1;

            if (!isset($rightNodesMap[$r['key']])) {
                $rightNodesMap[$r['key']] = $r + ['value' => 0, 'volume' => 0];
            }
            $rightNodesMap[$r['key']]['value'] += $val;
            $rightNodesMap[$r['key']]['volume'] += 1;

            $fk = $l['key'] . '|' . $r['key'];
            if (!isset($flowsMap[$fk])) {
                $flowsMap[$fk] = ['from' => $l['key'], 'to' => $r['key'], 'value' => 0, 'volume' => 0];
            }
            $flowsMap[$fk]['value'] += $val;
            $flowsMap[$fk]['volume'] += 1;
        }

        usort($leftNodesMap, fn($a, $b) => $b['value'] <=> $a['value']);
        $rightOrder = ['S_TERJUAL' => 1, 'S_DIPESAN' => 2, 'S_TERSEDIA' => 3, 'S_REVIEW' => 4];
        usort($rightNodesMap, fn($a, $b) => ($rightOrder[$a['key']] ?? 9) <=> ($rightOrder[$b['key']] ?? 9));

        $sankeyData = [
            'left' => array_values($leftNodesMap),
            'right' => array_values($rightNodesMap),
            'flows' => array_values($flowsMap),
            'totalValue' => $totalNilaiStok,
            'totalVolume' => $produkList->count(),
        ];

        // Hasil analisis TOPSIS
        $hasilTopsis = $this->hitungTopsisDashboard();

        return view('admin.dashboard.index', [ 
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
            'sankeyData' => $sankeyData,
            'hasilTopsis' => $hasilTopsis,
        ]); 
    } 

    /**
     * Halaman Statistik Platform Admin (100% data asli dari database).
     */
    public function statistikBackend()
    {
        $showroomVerified = \App\Models\User::where('role', '4')->where('is_verified', true)->count();
        $showroomPending = \App\Models\User::where('role', '4')->where('is_verified', false)->count();
        $totalCustomer = \App\Models\User::where('role', '2')->count();
        $totalAdminAktif = \App\Models\User::activeAdminCount();

        $totalSaldoDitahan = (float) DB::table('showroom_profiles')->sum('saldo_ditahan');
        $totalSaldoTersedia = (float) DB::table('showroom_profiles')->sum('saldo_tersedia');
        $totalOmzetSelesai = (float) DB::table('order')->where('status_transaksi', 'Selesai')->sum('total');
        $totalKomisi = (float) DB::table('order')->where('status_transaksi', 'Selesai')->sum('komisi_nominal');
        $komisiPersen = \App\Models\PlatformSetting::getKomisiPersen();

        $produkByStatus = Produk::selectRaw('status_iklan, COUNT(*) as total')
            ->groupBy('status_iklan')
            ->pluck('total', 'status_iklan');

        $orderByStatus = DB::table('order')
            ->selectRaw('status_transaksi, COUNT(*) as total')
            ->groupBy('status_transaksi')
            ->pluck('total', 'status_transaksi');

        $showroomStats = DB::table('user as u')
            ->leftJoin('showroom_profiles as sp', 'u.id_user', '=', 'sp.id_user')
            ->where('u.role', '4')
            ->select(
                'u.id_user',
                'u.nama',
                'u.is_verified',
                DB::raw('COALESCE(sp.saldo_tersedia, 0) as saldo_tersedia'),
                DB::raw('(SELECT COUNT(*) FROM produk p WHERE p.id_user = u.id_user AND p.status_iklan = "Tayang") as unit_tayang'),
                DB::raw('(SELECT COUNT(*) FROM produk p WHERE p.id_user = u.id_user AND p.status_iklan = "Terjual") as unit_terjual')
            )
            ->orderByDesc('unit_terjual')
            ->orderByDesc('unit_tayang')
            ->get();

        return view('admin.dashboard.statistik', compact(
            'showroomVerified',
            'showroomPending',
            'totalCustomer',
            'totalAdminAktif',
            'totalSaldoDitahan',
            'totalSaldoTersedia',
            'totalOmzetSelesai',
            'totalKomisi',
            'komisiPersen',
            'produkByStatus',
            'orderByStatus',
            'showroomStats'
        ));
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

    public function index(Request $request) 
    { 
        // Produk yang tampil di halaman beranda/customer (hanya yang sudah lolos review & tayang)
        $produk = Produk::with('user')
            ->tayang()
            ->urutanMarketplace()
            ->paginate(12); 

        // Daftar merk aktif beserta jumlah unit tayang riil
        $merkCounts = Produk::tayang()
            ->selectRaw('merk, COUNT(*) as total')
            ->groupBy('merk')
            ->pluck('total', 'merk');

        $merks = \App\Models\Merk::aktif()->orderBy('nama')->get()->map(function ($m) use ($merkCounts) {
            $m->unit_tayang = (int) ($merkCounts[$m->nama] ?? 0);
            return $m;
        });

        // Showroom terverifikasi (Role 4)
        $showrooms = \App\Models\User::with('showroomProfile')
            ->where('role', '4')
            ->where('status', 1)
            ->where('is_verified', true)
            ->take(6)
            ->get();

        // Statistik 100% dari data asli
        $motorTerjual = Produk::where('status', 'Terjual')->count();
        $motorTersedia = Produk::tayang()->count();
        $totalShowroom = \App\Models\User::where('role', '4')->where('status', 1)->where('is_verified', true)->count();
        $pelangganTerdaftar = DB::table('customer')->count();
        $transaksiSelesai = DB::table('order')
            ->where(function ($q) {
                $q->where('status_transaksi', 'Selesai')
                    ->orWhereIn('status', ['paid', 'completed']);
            })
            ->count();

        // Top 3 Rekomendasi SPK TOPSIS dari unit yang sedang Tayang
        $topsisService = app(\App\Services\TopsisService::class);
        $kandidatSpk = Produk::tayang()->orderByDesc('created_at')->take(30)->get();
        $matriksSpk = [];
        $produkSpkMap = [];
        $idx = 1;
        foreach ($kandidatSpk as $p) {
            $produkSpkMap[$p->id_produk] = $p;
            $matriksSpk[] = [
                'id_produk' => $p->id_produk,
                'kode_alternatif' => 'A' . $idx++,
                'nama_motor' => $p->nama_motor,
                'C1' => $topsisService->nilaiTahun((int) $p->tahun),
                'C2' => $topsisService->nilaiKondisi((string) $p->kondisi),
                'C3' => $topsisService->nilaiHarga((float) $p->harga),
                'C4' => $topsisService->nilaiKapasitas((int) $p->kapasitas_mesin),
            ];
        }
        $hasilSpk = $topsisService->hitung($matriksSpk, 'beranda');
        $topSpk = array_slice($hasilSpk['ranking'] ?? [], 0, 3);
        $needCards = $topsisService->buildNeedCards($kandidatSpk);

        return view('pages.beranda', [ 
            'judul' => 'Beranda', 
            'produk' => $produk,
            'merks' => $merks,
            'showrooms' => $showrooms,
            'motorTerjual' => $motorTerjual,
            'motorTersedia' => $motorTersedia,
            'totalShowroom' => $totalShowroom,
            'pelangganTerdaftar' => $pelangganTerdaftar,
            'transaksiSelesai' => $transaksiSelesai,
            'topSpk' => $topSpk,
            'produkSpkMap' => $produkSpkMap,
            'needCards' => $needCards,
        ]); 
    } 
}