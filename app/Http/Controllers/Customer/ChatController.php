<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\JanjiCek;
use App\Models\Notifikasi;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $uid = Auth::user()->id_user;

        $percakapans = Percakapan::with(['produk', 'pembeli', 'penjual'])
            ->where(function ($q) use ($uid) {
                $q->where('pembeli_id', $uid)->orWhere('penjual_id', $uid);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        $janjiCeks = JanjiCek::with(['produk', 'pembeli', 'penjual'])
            ->where(function ($q) use ($uid) {
                $q->where('pembeli_id', $uid)->orWhere('penjual_id', $uid);
            })
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        return view('customer.chat.index', [
            'judul' => 'Chat & Janji Cek Motor',
            'percakapans' => $percakapans,
            'janjiCeks' => $janjiCeks,
        ]);
    }

    public function start(string $id_produk)
    {
        $produk = Produk::tayang()->where('id_produk', $id_produk)->firstOrFail();
        $uid = Auth::user()->id_user;

        if ($produk->id_user === $uid) {
            return redirect()->route('produk.detail', $produk->id_produk)
                ->with('error', 'Anda tidak dapat mengirim chat pada iklan Anda sendiri.');
        }

        $percakapan = Percakapan::firstOrCreate(
            [
                'id_produk' => $produk->id_produk,
                'pembeli_id' => $uid,
            ],
            [
                'penjual_id' => $produk->id_user,
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chat.show', $percakapan->id);
    }

    public function show(int $id)
    {
        $percakapan = Percakapan::with(['produk', 'pembeli', 'penjual', 'pesans.pengirim'])
            ->findOrFail($id);

        $this->ensureParticipant($percakapan);

        // Tandai pesan lawan bicara sebagai dibaca
        $uid = Auth::user()->id_user;
        Pesan::where('percakapan_id', $percakapan->id)
            ->where('pengirim_id', '!=', $uid)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $janjiList = JanjiCek::where('id_produk', $percakapan->id_produk)
            ->where('pembeli_id', $percakapan->pembeli_id)
            ->orderByDesc('created_at')
            ->get();

        return view('customer.chat.show', [
            'judul' => 'Chat dengan ' . ($uid === $percakapan->pembeli_id ? optional($percakapan->penjual)->nama : optional($percakapan->pembeli)->nama),
            'percakapan' => $percakapan,
            'janjiList' => $janjiList,
        ]);
    }

    public function send(Request $request, int $id)
    {
        $percakapan = Percakapan::findOrFail($id);
        $this->ensureParticipant($percakapan);

        $validated = $request->validate([
            'isi' => 'required_without:harga_tawaran|nullable|string|max:1500',
            'harga_tawaran' => 'nullable|numeric|min:500000',
        ], [
            'isi.required_without' => 'Tulis pesan atau masukkan nominal tawaran harga.',
        ]);

        $uid = Auth::user()->id_user;
        $hargaTawaran = isset($validated['harga_tawaran']) && $validated['harga_tawaran'] !== null
            ? (float) $validated['harga_tawaran']
            : null;

        // Hanya pembeli yang boleh mengajukan tawaran harga
        if ($hargaTawaran !== null && $uid !== $percakapan->pembeli_id) {
            abort(403, 'Hanya pembeli yang dapat mengajukan tawaran harga.');
        }

        $isi = trim((string) ($validated['isi'] ?? ''));
        if ($isi === '' && $hargaTawaran !== null) {
            $isi = 'Mengajukan tawaran harga Rp ' . number_format($hargaTawaran, 0, ',', '.');
        }

        Pesan::create([
            'percakapan_id' => $percakapan->id,
            'pengirim_id' => $uid,
            'isi' => $isi,
            'harga_tawaran' => $hargaTawaran,
            'status_tawaran' => $hargaTawaran !== null ? 'menunggu' : null,
        ]);

        $percakapan->update(['last_message_at' => now()]);

        $penerimaId = $uid === $percakapan->pembeli_id ? $percakapan->penjual_id : $percakapan->pembeli_id;
        Notifikasi::kirim(
            $penerimaId,
            $hargaTawaran !== null ? 'tawaran' : 'chat',
            $hargaTawaran !== null ? 'Tawaran Harga Baru' : 'Pesan Baru dari ' . Auth::user()->nama,
            $isi,
            route('chat.show', $percakapan->id)
        );

        return redirect()->route('chat.show', $percakapan->id)
            ->with('success', $hargaTawaran !== null ? 'Tawaran harga berhasil dikirim.' : 'Pesan terkirim.');
    }

    public function respondOffer(Request $request, int $pesanId)
    {
        $pesan = Pesan::with('percakapan')->findOrFail($pesanId);
        $percakapan = $pesan->percakapan;

        if (!$percakapan || Auth::user()->id_user !== $percakapan->penjual_id) {
            abort(403, 'Hanya penjual yang berhak merespons tawaran harga.');
        }

        if ($pesan->harga_tawaran === null) {
            return redirect()->back()->with('error', 'Pesan ini bukan tawaran harga.');
        }

        $validated = $request->validate([
            'keputusan' => 'required|in:diterima,ditolak',
        ]);

        $pesan->update(['status_tawaran' => $validated['keputusan']]);

        Notifikasi::kirim(
            $percakapan->pembeli_id,
            'tawaran',
            'Tawaran Harga ' . ucfirst($validated['keputusan']),
            'Penjual telah ' . $validated['keputusan'] . ' tawaran Rp ' . number_format($pesan->harga_tawaran, 0, ',', '.') . '.',
            route('chat.show', $percakapan->id)
        );

        return redirect()->route('chat.show', $percakapan->id)
            ->with('success', 'Tawaran harga telah ' . $validated['keputusan'] . '.');
    }

    public function storeJanjiCek(Request $request, string $id_produk)
    {
        $produk = Produk::tayang()->where('id_produk', $id_produk)->firstOrFail();
        $uid = Auth::user()->id_user;

        if ($produk->id_user === $uid) {
            return redirect()->back()->with('error', 'Anda tidak dapat membuat janji cek pada iklan sendiri.');
        }

        $validated = $request->validate([
            'tanggal_cek' => 'required|date|after_or_equal:today',
            'jam_cek' => 'required|string|max:10',
            'lokasi_cek' => 'required|string|max:180',
            'catatan' => 'nullable|string|max:500',
        ]);

        JanjiCek::create([
            'id_produk' => $produk->id_produk,
            'pembeli_id' => $uid,
            'penjual_id' => $produk->id_user,
            'tanggal_cek' => $validated['tanggal_cek'],
            'jam_cek' => $validated['jam_cek'],
            'lokasi_cek' => $validated['lokasi_cek'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'menunggu',
        ]);

        Notifikasi::kirim(
            $produk->id_user,
            'janji_cek',
            'Permintaan Janji Cek Motor',
            Auth::user()->nama . ' mengajukan janji cek ' . $produk->nama_motor . ' pada ' . $validated['tanggal_cek'] . ' pukul ' . $validated['jam_cek'] . '.',
            route('chat.index')
        );

        return redirect()->back()->with('success', 'Permintaan janji cek motor berhasil dikirim ke penjual.');
    }

    public function updateJanjiStatus(Request $request, int $id)
    {
        $janji = JanjiCek::findOrFail($id);
        $uid = Auth::user()->id_user;

        if ($uid !== $janji->pembeli_id && $uid !== $janji->penjual_id) {
            abort(403, 'Anda tidak berhak mengubah janji cek motor ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:disetujui,selesai,dibatalkan',
        ]);

        // Hanya penjual yang bisa menyetujui atau menandai selesai
        if (in_array($validated['status'], ['disetujui', 'selesai'], true) && $uid !== $janji->penjual_id) {
            abort(403, 'Hanya penjual yang dapat menyetujui atau menyelesaikan janji cek.');
        }

        $janji->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Status janji cek motor diperbarui menjadi ' . $validated['status'] . '.');
    }

    private function ensureParticipant(Percakapan $percakapan): void
    {
        $uid = Auth::user()->id_user;
        if ($uid !== $percakapan->pembeli_id && $uid !== $percakapan->penjual_id) {
            abort(403, 'Anda tidak berhak mengakses percakapan ini.');
        }
    }
}
