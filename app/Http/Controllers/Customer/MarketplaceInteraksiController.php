<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\ChatAccessLog;
use App\Models\Favorit;
use App\Models\Laporan;
use App\Models\Percakapan;
use App\Models\Produk;
use App\Models\UlasanPenjual;
use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketplaceInteraksiController extends Controller
{
    public function __construct(private readonly TopsisService $topsis)
    {
    }

    // ---------- FAVORIT ----------
    public function favoritIndex()
    {
        $items = Favorit::with('produk.user')
            ->where('id_user', Auth::user()->id_user)
            ->orderByDesc('created_at')
            ->get()
            ->filter(fn ($f) => $f->produk && $f->produk->isVisibleToPublic());

        return view('customer.favorit', [
            'judul' => 'Motor Favorit Saya',
            'favorits' => $items,
        ]);
    }

    public function favoritToggle(string $id_produk)
    {
        $produk = Produk::tayang()->where('id_produk', $id_produk)->firstOrFail();
        $uid = Auth::user()->id_user;

        $existing = Favorit::where('id_user', $uid)->where('id_produk', $produk->id_produk)->first();
        if ($existing) {
            $existing->delete();
            $msg = 'Motor dihapus dari daftar favorit.';
        } else {
            Favorit::create(['id_user' => $uid, 'id_produk' => $produk->id_produk]);
            $msg = 'Motor disimpan ke daftar favorit.';
        }

        return redirect()->back()->with('success', $msg);
    }

    // ---------- BANDINGKAN MOTOR (Maks. 3 Unit) ----------
    public function bandingkanIndex()
    {
        $ids = session('compare_ids', []);
        $motors = empty($ids)
            ? collect()
            : Produk::with('user')->whereIn('id_produk', $ids)->get();
        $comparison = null;

        if ($motors->count() >= 2) {
            $decisionMatrix = $motors->values()->map(function (Produk $motor, int $index): array {
                return [
                    'id_produk' => $motor->id_produk,
                    'kode_alternatif' => 'A' . ($index + 1),
                    'nama_motor' => $motor->nama_motor,
                    'C1' => $this->topsis->nilaiTahun((int) $motor->tahun),
                    'C2' => $this->topsis->nilaiKondisi((string) $motor->kondisi),
                    'C3' => $this->topsis->nilaiHarga((float) $motor->harga),
                    'C4' => $this->topsis->nilaiKapasitas((int) $motor->kapasitas_mesin),
                ];
            })->all();

            $comparison = $this->topsis->hitung($decisionMatrix, 'bandingkan');
            $bestScore = (float) $comparison['ranking'][0]['nilai_preferensi'];
            $comparison['best_ids'] = array_values(array_map(
                static fn (array $result) => $result['id_produk'],
                array_filter(
                    $comparison['ranking'],
                    static fn (array $result): bool => abs((float) $result['nilai_preferensi'] - $bestScore) < 1e-10
                )
            ));
        }

        return view('katalog.bandingkan', [
            'judul' => 'Bandingkan Motor',
            'motors' => $motors,
            'comparison' => $comparison,
        ]);
    }

    public function bandingkanToggle(string $id_produk)
    {
        $produk = Produk::tayang()->where('id_produk', $id_produk)->firstOrFail();
        $ids = session('compare_ids', []);

        if (in_array($produk->id_produk, $ids, true)) {
            $ids = array_values(array_diff($ids, [$produk->id_produk]));
            $msg = 'Motor dihapus dari daftar perbandingan.';
        } else {
            if (count($ids) >= 3) {
                array_shift($ids);
            }
            $ids[] = $produk->id_produk;
            $msg = 'Motor ditambahkan ke daftar perbandingan (' . count($ids) . '/3).';
        }

        session(['compare_ids' => $ids]);

        return redirect()->back()->with('success', $msg);
    }

    public function bandingkanReset()
    {
        session()->forget('compare_ids');

        return redirect()->route('bandingkan.index')->with('success', 'Daftar perbandingan dikosongkan.');
    }

    // ---------- PROFIL PUBLIK PENJUAL & ULASAN ----------
    public function profilPenjual(string $id_user)
    {
        $penjual = User::where('id_user', $id_user)
            ->where('status', 1)
            ->firstOrFail();

        $iklanAktif = Produk::tayang()
            ->where('id_user', $penjual->id_user)
            ->orderByDesc('updated_at')
            ->get();

        $ulasan = UlasanPenjual::with(['pembeli', 'produk'])
            ->where('penjual_id', $penjual->id_user)
            ->orderByDesc('created_at')
            ->get();

        $rataRating = $ulasan->count() > 0 ? round($ulasan->avg('rating'), 1) : null;

        return view('katalog.profil-penjual', [
            'judul' => 'Profil Penjual - ' . $penjual->nama,
            'penjual' => $penjual,
            'iklanAktif' => $iklanAktif,
            'ulasan' => $ulasan,
            'rataRating' => $rataRating,
        ]);
    }

    public function storeUlasanPenjual(Request $request, string $id_user)
    {
        $penjual = User::where('id_user', $id_user)->firstOrFail();
        $pembeli = Auth::user();

        if ($pembeli->id_user === $penjual->id_user) {
            return redirect()->back()->with('error', 'Anda tidak dapat memberi ulasan untuk akun sendiri.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
            'id_produk' => 'nullable|string|exists:produk,id_produk',
        ]);

        UlasanPenjual::create([
            'penjual_id' => $penjual->id_user,
            'pembeli_id' => $pembeli->id_user,
            'id_produk' => $validated['id_produk'] ?? null,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        return redirect()->route('penjual.profil', $penjual->id_user)
            ->with('success', 'Ulasan Anda untuk penjual berhasil dikirim.');
    }

    // ---------- LAPORKAN IKLAN ATAU PENJUAL ----------
    public function storeLaporan(Request $request)
    {
        $validated = $request->validate([
            'target_tipe' => 'required|in:iklan,penjual',
            'target_id' => 'required|string|max:20',
            'alasan' => 'required|string|max:100',
            'detail' => 'nullable|string|max:1000',
        ]);

        Laporan::create([
            'pelapor_id' => Auth::user()->id_user,
            'target_tipe' => $validated['target_tipe'],
            'target_id' => $validated['target_id'],
            'alasan' => $validated['alasan'],
            'detail' => $validated['detail'] ?? null,
            'status' => 'baru',
        ]);

        return redirect()->back()->with('success', 'Laporan Anda telah dikirim dan akan ditinjau oleh admin SIMORA.');
    }

    // ---------- MODERASI LAPORAN ADMIN ----------
    public function adminLaporanIndex()
    {
        $laporans = Laporan::with('pelapor')
            ->orderByDesc('created_at')
            ->get();

        // Cari percakapan yang terkait langsung dengan tiap laporan agar Admin bisa membuka chat secara tercatat (audit log)
        $chatMap = [];
        foreach ($laporans as $lap) {
            $q = Percakapan::query();
            $q->where(function ($sub) use ($lap) {
                $sub->where('pembeli_id', $lap->pelapor_id)
                    ->orWhere('penjual_id', $lap->pelapor_id);
                if (in_array($lap->target_tipe, ['iklan', 'produk'], true) && $lap->target_id) {
                    $sub->orWhere('id_produk', $lap->target_id);
                }
                if ($lap->target_tipe === 'penjual' && $lap->target_id) {
                    $sub->orWhere('penjual_id', $lap->target_id);
                }
            });
            $chatMap[$lap->id] = $q->orderByDesc('updated_at')->take(3)->get();
        }

        return view('admin.laporan.index', [
            'judul' => 'Laporan & Sengketa',
            'laporans' => $laporans,
            'chatMap' => $chatMap,
        ]);
    }

    public function adminLaporanStatus(Request $request, int $id)
    {
        $laporan = Laporan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $laporan->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? $laporan->catatan_admin,
            'ditangani_oleh' => Auth::user()->id_user,
        ]);

        return redirect()->route('backend.laporan_pengguna.index')
            ->with('success', 'Status laporan #' . $laporan->id . ' berhasil diperbarui.');
    }

    /**
     * Admin menyembunyikan iklan terkait laporan pengguna.
     */
    public function adminLaporanHideAd(int $id)
    {
        $laporan = Laporan::findOrFail($id);
        $produkId = in_array($laporan->target_tipe, ['iklan', 'produk'], true)
            ? $laporan->target_id
            : null;

        if (!$produkId) {
            return redirect()->route('backend.laporan_pengguna.index')
                ->with('error', 'Laporan ini tidak memiliki target iklan motor.');
        }

        $produk = Produk::find($produkId);
        if (!$produk) {
            return redirect()->route('backend.laporan_pengguna.index')
                ->with('error', 'Iklan motor tidak ditemukan atau sudah dihapus.');
        }

        $produk->update([
            'status_iklan' => 'Ditolak',
            'alasan_tolak' => 'Iklan disembunyikan admin berdasarkan laporan #' . $laporan->id . ' (' . $laporan->alasan . ').',
            'reviewed_by' => Auth::user()->id_user,
            'reviewed_at' => now(),
        ]);

        $laporan->update([
            'status' => 'selesai',
            'catatan_admin' => 'Iklan ' . $produk->id_produk . ' disembunyikan oleh admin.',
            'ditangani_oleh' => Auth::user()->id_user,
        ]);

        return redirect()->route('backend.laporan_pengguna.index')
            ->with('success', 'Iklan "' . $produk->nama_motor . '" berhasil disembunyikan dan laporan #' . $laporan->id . ' diselesaikan.');
    }

    /**
     * Admin memblokir akun penjual/pengguna terlapor (status = 0, tidak boleh memblokir Admin/SuperAdmin).
     */
    public function adminLaporanBlockUser(int $id)
    {
        $laporan = Laporan::findOrFail($id);
        $targetUserId = $laporan->target_tipe === 'penjual' ? $laporan->target_id : null;

        if (!$targetUserId && in_array($laporan->target_tipe, ['iklan', 'produk'], true) && $laporan->target_id) {
            $targetUserId = Produk::where('id_produk', $laporan->target_id)->value('id_user');
        }

        $targetUser = $targetUserId ? User::find($targetUserId) : null;
        if (!$targetUser) {
            return redirect()->route('backend.laporan_pengguna.index')
                ->with('error', 'Akun terlapor tidak ditemukan.');
        }

        if ($targetUser->isAdmin()) {
            return redirect()->route('backend.laporan_pengguna.index')
                ->with('error', 'Akun Admin atau Super Admin tidak dapat diblokir dari menu laporan.');
        }

        $targetUser->update(['status' => 0]);

        Produk::where('id_user', $targetUser->id_user)
            ->where('status_iklan', 'Tayang')
            ->update([
                'status_iklan' => 'Ditolak',
                'alasan_tolak' => 'Akun diblokir admin berdasarkan laporan #' . $laporan->id . '.',
            ]);

        $laporan->update([
            'status' => 'selesai',
            'catatan_admin' => 'Akun ' . $targetUser->nama . ' (' . $targetUser->id_user . ') diblokir.',
            'ditangani_oleh' => Auth::user()->id_user,
        ]);

        return redirect()->route('backend.laporan_pengguna.index')
            ->with('success', 'Akun "' . $targetUser->nama . '" berhasil diblokir dan iklan aktifnya disembunyikan.');
    }

    /**
     * Admin membuka percakapan HANYA jika ada laporan terkait, dan setiap akses wajib dicatat di chat_access_logs.
     */
    public function adminInspectChat(Request $request, int $laporanId, int $percakapanId)
    {
        $laporan = Laporan::findOrFail($laporanId);
        $percakapan = Percakapan::with(['produk', 'pembeli', 'penjual', 'pesans.pengirim'])
            ->findOrFail($percakapanId);

        // Validasi bahwa laporan benar-benar berkaitan dengan percakapan ini (produk atau pihak terlibat)
        $isRelated = false;
        if ($laporan->pelapor_id === $percakapan->pembeli_id || $laporan->pelapor_id === $percakapan->penjual_id) {
            $isRelated = true;
        }
        if (in_array($laporan->target_tipe, ['iklan', 'produk'], true) && $laporan->target_id === $percakapan->id_produk) {
            $isRelated = true;
        }
        if ($laporan->target_tipe === 'penjual' && $laporan->target_id === $percakapan->penjual_id) {
            $isRelated = true;
        }

        if (!$isRelated) {
            abort(403, 'Admin hanya dapat membuka percakapan yang terkait langsung dengan laporan aktif.');
        }

        // Catat audit log akses chat oleh Admin
        ChatAccessLog::create([
            'admin_id' => Auth::user()->id_user,
            'percakapan_id' => $percakapan->id,
            'laporan_id' => $laporan->id,
            'alasan' => 'Audit moderasi laporan #' . $laporan->id . ': ' . $laporan->alasan,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'created_at' => now(),
        ]);

        return view('admin.laporan.chat-audit', [
            'judul' => 'Audit Chat Laporan #' . $laporan->id,
            'laporan' => $laporan,
            'percakapan' => $percakapan,
        ]);
    }
}
