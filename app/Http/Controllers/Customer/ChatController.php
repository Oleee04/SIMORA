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
use Illuminate\Support\Facades\DB;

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

        $isi = trim((string) ($validated['isi'] ?? ''));
        if ($isi === '' && $hargaTawaran !== null) {
            $isi = 'Mengajukan tawaran harga Rp ' . number_format($hargaTawaran, 0, ',', '.');
        }

        $percakapan = DB::transaction(function () use ($id, $uid, $isi, $hargaTawaran) {
            $lockedPercakapan = Percakapan::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->ensureParticipant($lockedPercakapan);

            if ($hargaTawaran !== null && $uid !== $lockedPercakapan->pembeli_id) {
                abort(403, 'Hanya pembeli yang dapat mengajukan tawaran harga.');
            }

            if ($hargaTawaran !== null) {
                Pesan::where('percakapan_id', $lockedPercakapan->id)
                    ->where('status_tawaran', 'menunggu')
                    ->update(['status_tawaran' => 'digantikan']);
                $lockedPercakapan->update(['harga_kesepakatan' => null]);
            }

            Pesan::create([
                'percakapan_id' => $lockedPercakapan->id,
                'pengirim_id' => $uid,
                'isi' => $isi,
                'harga_tawaran' => $hargaTawaran,
                'status_tawaran' => $hargaTawaran !== null ? 'menunggu' : null,
            ]);

            $lockedPercakapan->update(['last_message_at' => now()]);

            return $lockedPercakapan;
        });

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
        $validated = $request->validate([
            'keputusan' => 'required|in:diterima,ditolak',
        ]);

        $percakapanId = Pesan::whereKey($pesanId)->value('percakapan_id');
        if (!$percakapanId) {
            abort(404);
        }

        [$pesan, $percakapan] = DB::transaction(function () use ($pesanId, $percakapanId, $validated) {
            $percakapan = Percakapan::whereKey($percakapanId)->lockForUpdate()->firstOrFail();
            $pesan = Pesan::whereKey($pesanId)->lockForUpdate()->firstOrFail();

            if (Auth::user()->id_user !== $percakapan->penjual_id) {
                abort(403, 'Hanya penjual yang berhak merespons tawaran harga.');
            }
            if ((int) $pesan->percakapan_id !== (int) $percakapan->id) {
                abort(404);
            }

            if ($pesan->harga_tawaran === null || $pesan->status_tawaran !== 'menunggu') {
                return [null, $percakapan];
            }

            $pesan->update(['status_tawaran' => $validated['keputusan']]);
            if ($validated['keputusan'] === 'diterima') {
                $percakapan->update(['harga_kesepakatan' => $pesan->harga_tawaran]);
            }

            return [$pesan, $percakapan];
        });

        if (!$pesan) {
            return redirect()->back()->with('error', 'Tawaran ini sudah tidak aktif atau bukan tawaran harga.');
        }

        Notifikasi::kirim(
            $percakapan->pembeli_id,
            'tawaran',
            'Tawaran Harga ' . ucfirst($validated['keputusan']),
            $validated['keputusan'] === 'diterima'
                ? 'Harga Rp ' . number_format($pesan->harga_tawaran, 0, ',', '.') . ' disepakati dan akan digunakan saat checkout.'
                : 'Penjual menolak tawaran Rp ' . number_format($pesan->harga_tawaran, 0, ',', '.') . '.',
            route('chat.show', $percakapan->id)
        );

        return redirect()->route('chat.show', $percakapan->id)
            ->with('success', $validated['keputusan'] === 'diterima'
                ? 'Tawaran diterima. Harga kesepakatan akan digunakan saat checkout.'
                : 'Tawaran harga telah ditolak.');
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

        [$janji, $hargaKesepakatan] = DB::transaction(function () use ($produk, $uid, $validated) {
            $percakapan = Percakapan::where('id_produk', $produk->id_produk)
                ->where('pembeli_id', $uid)
                ->lockForUpdate()
                ->first();
            $hargaKesepakatan = $percakapan?->harga_kesepakatan;

            $janji = JanjiCek::create([
                'id_produk' => $produk->id_produk,
                'pembeli_id' => $uid,
                'penjual_id' => $produk->id_user,
                'tanggal_cek' => $validated['tanggal_cek'],
                'jam_cek' => $validated['jam_cek'],
                'lokasi_cek' => $validated['lokasi_cek'],
                'catatan' => $validated['catatan'] ?? null,
                'harga_tawaran' => $hargaKesepakatan,
                'status' => 'menunggu',
            ]);

            return [$janji, $hargaKesepakatan];
        });

        Notifikasi::kirim(
            $produk->id_user,
            'janji_cek',
            'Permintaan Janji Cek Motor',
            Auth::user()->nama . ' mengajukan janji cek ' . $produk->nama_motor . ' pada ' . $validated['tanggal_cek'] . ' pukul ' . $validated['jam_cek'] . '.'
                . ($hargaKesepakatan !== null ? ' Harga disepakati: Rp ' . number_format($hargaKesepakatan, 0, ',', '.') . '.' : ''),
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
