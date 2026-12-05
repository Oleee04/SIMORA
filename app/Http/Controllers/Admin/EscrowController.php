<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\PencairanDana;
use App\Models\PlatformSetting;
use App\Services\EscrowService;
use App\Services\FileSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Throwable;

class EscrowController extends Controller
{
    public function __construct(private readonly EscrowService $escrow)
    {
    }

    /**
     * PENJUAL: Menandai unit mulai dikirim dan menyimpan nomor resi.
     */
    public function penjualTandaiDikirim(Request $request, string $idOrder)
    {
        $validated = $request->validate([
            'noresi' => 'required|string|max:30',
        ]);
        $order = Order::findOrFail($idOrder);

        try {
            $this->escrow->markDispatched(
                $order,
                Auth::user()->id_user,
                $validated['noresi']
            );
            return redirect()->back()->with('success', 'Pesanan ditandai dikirim. Showroom dapat mencatat serah terima setelah unit diterima customer.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * PENJUAL: Mencatat serah terima unit + upload bukti serah terima.
     */
    public function penjualSerahTerima(Request $request, string $idOrder)
    {
        $order = Order::findOrFail($idOrder);

        $validated = $request->validate([
            'bukti_serah_terima' => 'required|file|max:2048',
            'catatan_serah_terima' => 'nullable|string|max:500',
        ]);

        FileSecurityService::validateImage($request->file('bukti_serah_terima'), 2048, 'bukti_serah_terima');
        $dir = public_path('storage/bukti-transaksi');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $fileName = 'handover_' . $order->id_order . '_' . time() . '.' . strtolower($request->file('bukti_serah_terima')->getClientOriginalExtension());
        $request->file('bukti_serah_terima')->move($dir, $fileName);

        try {
            $this->escrow->markHandover(
                $order,
                Auth::user()->id_user,
                $fileName,
                $validated['catatan_serah_terima'] ?? null
            );
            return redirect()->back()->with('success', 'Serah terima berhasil dicatat. Menunggu konfirmasi dari pembeli.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * PENJUAL: Mengonfirmasi pembayaran yang diterima langsung di showroom.
     */
    public function penjualKonfirmasiPembayaran(string $idOrder)
    {
        $order = Order::findOrFail($idOrder);

        try {
            $this->escrow->confirmShowroomPayment($order, Auth::user()->id_user);
            return redirect()->back()->with('success', 'Pembayaran langsung berhasil dikonfirmasi oleh showroom.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * PENJUAL: Mengajukan pencairan dana dari saldo tersedia.
     */
    public function penjualAjukanPencairan(Request $request)
    {
        $validated = $request->validate([
            'nominal' => 'required|numeric|min:10000',
        ]);

        try {
            $pencairan = $this->escrow->requestPayout(Auth::user()->id_user, (float) $validated['nominal']);
            return redirect()->route('penjual.saldo.index')
                ->with('success', 'Pengajuan pencairan ' . $pencairan->kode_pencairan . ' sebesar Rp ' . number_format((float) $pencairan->nominal, 0, ',', '.') . ' berhasil dikirim ke Admin.');
        } catch (Throwable $e) {
            return redirect()->route('penjual.saldo.index')->with('error', $e->getMessage());
        }
    }

    /**
     * CUSTOMER: Konfirmasi terima unit -> transaksi Selesai & dana cair ke saldo showroom.
     */
    public function customerKonfirmasiSelesai(string $idOrder)
    {
        $order = Order::findOrFail($idOrder);
        $user = Auth::user();
        $order->loadMissing('payment');

        if ($order->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengonfirmasi pesanan ini.');
        }

        try {
            $this->escrow->confirmAndReleaseEscrow($order, $user->id_user);
            return redirect()->route('order.detail', $order->id_order)
                ->with('success', $order->payment && $order->payment->metode === 'tunai'
                    ? 'Terima kasih! Pesanan selesai. Pembayaran langsung telah diterima showroom.'
                    : 'Terima kasih! Pesanan selesai dan dana telah diteruskan ke showroom.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * CUSTOMER: Membuka sengketa transaksi (sebelum konfirmasi selesai).
     */
    public function customerBukaSengketa(Request $request, string $idOrder)
    {
        $order = Order::findOrFail($idOrder);
        $user = Auth::user();

        if ($order->id_user !== $user->id_user) {
            abort(403, 'Anda tidak berhak mengajukan sengketa pada pesanan ini.');
        }

        $validated = $request->validate([
            'alasan' => 'required|string|min:10|max:1000',
            'bukti' => 'nullable|file|max:2048',
        ]);

        $buktiName = null;
        if ($request->hasFile('bukti')) {
            FileSecurityService::validateImage($request->file('bukti'), 2048, 'bukti');
            $dir = public_path('storage/bukti-transaksi');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $buktiName = 'dispute_' . $order->id_order . '_' . time() . '.' . strtolower($request->file('bukti')->getClientOriginalExtension());
            $request->file('bukti')->move($dir, $buktiName);
        }

        try {
            $this->escrow->openDispute($order, $user->id_user, $validated['alasan'], $buktiName);
            return redirect()->route('order.detail', $order->id_order)
                ->with('success', 'Sengketa telah dibuka. Dana tetap ditahan SIMORA hingga Admin mengambil keputusan berdasarkan bukti.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * ADMIN: Daftar Pencairan Dana & Pengaturan Komisi Platform.
     */
    public function adminPencairanIndex()
    {
        $pencairans = PencairanDana::with(['penjual', 'admin'])
            ->orderByDesc('created_at')
            ->paginate(15);
        $komisiPersen = PlatformSetting::getKomisiPersen();

        return view('admin.keuangan.pencairan', compact('pencairans', 'komisiPersen'));
    }

    public function adminApprovePencairan(Request $request, int $id)
    {
        $pencairan = PencairanDana::findOrFail($id);
        $request->validate([
            'bukti_transfer' => 'required|file|max:2048',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        FileSecurityService::validateImage($request->file('bukti_transfer'), 2048, 'bukti_transfer');
        $dir = public_path('storage/bukti-transaksi');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $fileName = 'payout_' . $pencairan->kode_pencairan . '_' . time() . '.' . strtolower($request->file('bukti_transfer')->getClientOriginalExtension());
        $request->file('bukti_transfer')->move($dir, $fileName);

        try {
            $this->escrow->approvePayoutByAdmin($pencairan, Auth::user()->id_user, $fileName, $request->input('catatan_admin'));
            return redirect()->route('backend.pencairan.index')->with('success', 'Pencairan dana berhasil diselesaikan dan bukti transfer tersimpan.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function adminRejectPencairan(Request $request, int $id)
    {
        $pencairan = PencairanDana::findOrFail($id);
        $validated = $request->validate([
            'catatan_admin' => 'required|string|min:5|max:500',
        ]);

        try {
            $this->escrow->rejectPayoutByAdmin($pencairan, Auth::user()->id_user, $validated['catatan_admin']);
            return redirect()->route('backend.pencairan.index')->with('success', 'Pencairan ditolak dan saldo dikembalikan ke showroom.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function adminUpdateKomisi(Request $request)
    {
        $validated = $request->validate([
            'komisi_persen' => 'required|numeric|min:0|max:25',
        ]);

        PlatformSetting::setValue('komisi_persen', (string) round((float) $validated['komisi_persen'], 2), Auth::user()->id_user);

        return redirect()->route('backend.pencairan.index')
            ->with('success', 'Komisi platform diperbarui menjadi ' . round((float) $validated['komisi_persen'], 2) . '%.');
    }

    /**
     * ADMIN: Daftar Refund & Sengketa Transaksi.
     */
    public function adminRefundIndex()
    {
        $orders = Order::with(['customer.user', 'penjual', 'orderItems.produk', 'payment'])
            ->whereIn('status_transaksi', ['Dibayar', 'Dikirim', 'Serah Terima', 'Sengketa', 'Refund'])
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('admin.keuangan.refund', compact('orders'));
    }

    public function adminProcessRefund(Request $request, string $idOrder)
    {
        $order = Order::findOrFail($idOrder);
        $validated = $request->validate([
            'refund_alasan' => 'required|string|min:5|max:500',
            'refund_bukti' => 'nullable|file|max:2048',
        ]);

        $buktiName = null;
        if ($request->hasFile('refund_bukti')) {
            FileSecurityService::validateImage($request->file('refund_bukti'), 2048, 'refund_bukti');
            $dir = public_path('storage/bukti-transaksi');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $buktiName = 'refund_' . $order->id_order . '_' . time() . '.' . strtolower($request->file('refund_bukti')->getClientOriginalExtension());
            $request->file('refund_bukti')->move($dir, $buktiName);
        }

        try {
            $this->escrow->processRefundByAdmin($order, Auth::user()->id_user, $validated['refund_alasan'], $buktiName);
            return redirect()->route('backend.refund.index')->with('success', 'Refund berhasil diproses untuk Order #' . $order->id_order . '.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function adminReleaseDisputeToSeller(Request $request, string $idOrder)
    {
        $order = Order::findOrFail($idOrder);
        $validated = $request->validate([
            'keputusan_admin' => 'required|string|min:5|max:500',
        ]);

        try {
            $this->escrow->confirmAndReleaseEscrow($order, Auth::user()->id_user, $validated['keputusan_admin']);
            return redirect()->route('backend.refund.index')->with('success', 'Keputusan Admin dicatat: dana dilepas ke saldo showroom untuk Order #' . $order->id_order . '.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
