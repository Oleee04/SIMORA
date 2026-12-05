<?php

namespace App\Services;

use App\Models\ChatAccessLog;
use App\Models\Customer;
use App\Models\Favorit;
use App\Models\FotoProduk;
use App\Models\JanjiCek;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PencairanDana;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use App\Models\SaldoLedger;
use App\Models\Shipping;
use App\Models\ShowroomProfile;
use App\Models\SimpanPencarian;
use App\Models\Ulasan;
use App\Models\UlasanPenjual;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AccountDeletionService
{
    /**
     * Collect all local filesystem and private storage paths associated with a product.
     *
     * @return array{publicFiles: array<int, string>, localDocuments: array<int, string>}
     */
    public function collectProductFiles(Produk $product, ?Collection $extraFotos = null): array
    {
        $publicFiles = [];
        $localDocuments = [];

        $photo = basename((string) $product->foto);
        if ($photo !== '') {
            foreach ([
                $photo,
                'thumb_lg_' . $photo,
                'thumb_md_' . $photo,
                'thumb_sm_' . $photo,
            ] as $filename) {
                $publicFiles[] = public_path('storage/img-produk/' . $filename);
            }
        }

        $fotos = $extraFotos ?? FotoProduk::where('id_produk', $product->id_produk)->pluck('foto');
        foreach ($fotos as $filename) {
            $name = basename((string) $filename);
            if ($name !== '') {
                $publicFiles[] = public_path('storage/img-produk/' . $name);
            }
        }

        $model3d = (string) $product->model_3d;
        $model3dName = basename($model3d);
        if (str_starts_with($model3dName, 'model_') && str_ends_with(strtolower($model3dName), '.glb')) {
            $publicFiles[] = public_path('frontend/models/' . $model3dName);
        } elseif ($model3d !== '' && str_starts_with($model3d, 'uploads/')) {
            $publicFiles[] = public_path('models/' . $model3d);
        }

        if (str_starts_with((string) $product->dokumen_surat, 'private/dokumen-iklan/')) {
            $localDocuments[] = $product->dokumen_surat;
        }

        return [
            'publicFiles' => array_values(array_unique($publicFiles)),
            'localDocuments' => array_values(array_unique($localDocuments)),
        ];
    }

    /**
     * Delete collected public files and private documents after DB commit.
     *
     * @param array<int, string> $publicFiles
     * @param array<int, string> $localDocuments
     */
    public function cleanupFiles(array $publicFiles, array $localDocuments = []): void
    {
        foreach (array_unique($publicFiles) as $path) {
            if ($path !== '' && is_file($path)) {
                @unlink($path);
            }
        }

        $docs = array_values(array_filter(array_unique($localDocuments)));
        if ($docs !== []) {
            Storage::disk('local')->delete($docs);
        }
    }

    /**
     * Delete a single product and its non-FK records (laporans, chat logs, files).
     * When $force is false, products with OrderItem history are rejected.
     *
     * @return array{deleted: bool, reason?: string}
     */
    public function deleteProduct(Produk $produk, bool $force = false): array
    {
        $result = DB::transaction(function () use ($produk, $force) {
            $produk = Produk::where('id_produk', $produk->id_produk)->lockForUpdate()->firstOrFail();

            if (!$force && OrderItem::where('id_produk', $produk->id_produk)->exists()) {
                return [
                    'deleted' => false,
                    'reason' => 'Produk memiliki riwayat pesanan sehingga tidak dapat dihapus.',
                    'publicFiles' => [],
                    'localDocuments' => [],
                ];
            }

            $files = $this->collectProductFiles($produk);
            $this->purgeProductsFromDatabase(collect([$produk]), $force);

            return [
                'deleted' => true,
                'publicFiles' => $files['publicFiles'],
                'localDocuments' => $files['localDocuments'],
            ];
        });

        if ($result['deleted']) {
            $this->cleanupFiles($result['publicFiles'], $result['localDocuments']);
        }

        return $result;
    }

    /**
     * Archive or permanently delete a showroom account (role 4) and its products/data.
     *
     * @return array{
     *   mode: 'archived'|'deleted',
     *   accountHasHistory: bool,
     *   archivedProductCount: int,
     *   deletedProductCount: int
     * }
     */
    public function removeShowroom(User $user, bool $force = false): array
    {
        $removal = DB::transaction(function () use ($user, $force) {
            $user = User::where('id_user', $user->id_user)->lockForUpdate()->firstOrFail();
            $products = $user->produk()->lockForUpdate()->get();
            $productIds = $products->pluck('id_produk');
            $profile = $user->showroomProfile;
            $customerIds = Customer::where('id_user', $user->id_user)->pluck('id_customer');

            if ($force) {
                $publicFiles = [];
                $localDocuments = [];

                foreach ($products as $product) {
                    $collected = $this->collectProductFiles($product);
                    $publicFiles = array_merge($publicFiles, $collected['publicFiles']);
                    $localDocuments = array_merge($localDocuments, $collected['localDocuments']);
                }

                $userFiles = $this->collectUserAndShowroomFiles($user, $profile);
                $publicFiles = array_merge($publicFiles, $userFiles);

                $orders = Order::where(function ($query) use ($user, $customerIds) {
                    $query->where('id_user', $user->id_user)
                        ->orWhere('penjual_id', $user->id_user);
                    if ($customerIds->isNotEmpty()) {
                        $query->orWhereIn('id_customer', $customerIds);
                    }
                })->get();

                foreach ($orders as $order) {
                    foreach (['bukti_serah_terima', 'sengketa_bukti', 'refund_bukti'] as $col) {
                        $file = basename((string) ($order->{$col} ?? ''));
                        if ($file !== '') {
                            $publicFiles[] = public_path('storage/bukti-transaksi/' . $file);
                        }
                    }
                }

                $payouts = PencairanDana::where('id_user', $user->id_user)->get();
                foreach ($payouts as $payout) {
                    $file = basename((string) ($payout->bukti_transfer ?? ''));
                    if ($file !== '') {
                        $publicFiles[] = public_path('storage/bukti-transaksi/' . $file);
                    }
                }

                $this->purgeProductsFromDatabase($products, true);
                $this->purgeUserRelationsFromDatabase($user, $customerIds, $orders->pluck('id_order'));

                if ($profile) {
                    $profile->delete();
                }
                Customer::where('id_user', $user->id_user)->delete();
                $user->delete();

                return [
                    'mode' => 'deleted',
                    'accountHasHistory' => false,
                    'archivedProductCount' => 0,
                    'deletedProductCount' => $products->count(),
                    'publicFiles' => array_values(array_unique($publicFiles)),
                    'localDocuments' => array_values(array_unique($localDocuments)),
                ];
            }

            $historicalProductIds = collect()
                ->merge(OrderItem::whereIn('id_produk', $productIds)->pluck('id_produk'))
                ->merge($products->filter(function (Produk $product) {
                    return $product->status === 'Terjual'
                        || in_array($product->status_iklan, ['Dipesan', 'Terjual'], true);
                })->pluck('id_produk'))
                ->merge(Percakapan::whereIn('id_produk', $productIds)->pluck('id_produk'))
                ->merge(JanjiCek::whereIn('id_produk', $productIds)->pluck('id_produk'))
                ->merge(UlasanPenjual::whereIn('id_produk', $productIds)->pluck('id_produk'))
                ->merge(Laporan::where('target_tipe', 'iklan')->whereIn('target_id', $productIds)->pluck('target_id'))
                ->filter()
                ->unique()
                ->values();

            $productsToArchive = $products->whereIn('id_produk', $historicalProductIds);
            $productsToDelete = $products->whereNotIn('id_produk', $historicalProductIds);

            $accountHasHistory = $productsToArchive->isNotEmpty()
                || Order::where(function ($query) use ($user, $customerIds) {
                    $query->where('id_user', $user->id_user)
                        ->orWhere('penjual_id', $user->id_user);
                    if ($customerIds->isNotEmpty()) {
                        $query->orWhereIn('id_customer', $customerIds);
                    }
                })->exists()
                || SaldoLedger::where('id_user', $user->id_user)->exists()
                || PencairanDana::where('id_user', $user->id_user)->exists()
                || Ulasan::where('id_user', $user->id_user)->exists()
                || UlasanPenjual::where(function ($query) use ($user) {
                    $query->where('penjual_id', $user->id_user)
                        ->orWhere('pembeli_id', $user->id_user);
                })->exists()
                || Percakapan::where(function ($query) use ($user) {
                    $query->where('penjual_id', $user->id_user)
                        ->orWhere('pembeli_id', $user->id_user);
                })->exists()
                || JanjiCek::where(function ($query) use ($user) {
                    $query->where('penjual_id', $user->id_user)
                        ->orWhere('pembeli_id', $user->id_user);
                })->exists()
                || Laporan::where(function ($query) use ($user) {
                    $query->where('pelapor_id', $user->id_user)
                        ->orWhere(function ($targetQuery) use ($user) {
                            $targetQuery->where('target_tipe', 'penjual')
                                ->where('target_id', $user->id_user);
                        });
                })->exists()
                || ($profile && ((float) $profile->saldo_tersedia > 0 || (float) $profile->saldo_ditahan > 0));

            $publicFiles = [];
            $localDocuments = [];
            foreach ($productsToDelete as $product) {
                $collected = $this->collectProductFiles($product);
                $publicFiles = array_merge($publicFiles, $collected['publicFiles']);
                $localDocuments = array_merge($localDocuments, $collected['localDocuments']);
            }

            $this->purgeProductsFromDatabase($productsToDelete, false);

            if ($historicalProductIds->isNotEmpty()) {
                $user->produk()
                    ->whereIn('id_produk', $historicalProductIds)
                    ->update(['status_iklan' => 'Ditolak']);
            }

            if ($accountHasHistory) {
                $user->update([
                    'status' => 0,
                    'is_verified' => false,
                ]);
            } else {
                $publicFiles = array_merge($publicFiles, $this->collectUserAndShowroomFiles($user, $profile));
                $this->purgeUserRelationsFromDatabase($user, $customerIds, collect());

                if ($profile) {
                    $profile->delete();
                }
                Customer::where('id_user', $user->id_user)->delete();
                $user->delete();
            }

            return [
                'mode' => $accountHasHistory ? 'archived' : 'deleted',
                'accountHasHistory' => $accountHasHistory,
                'archivedProductCount' => $productsToArchive->count(),
                'deletedProductCount' => $productsToDelete->count(),
                'publicFiles' => array_values(array_unique($publicFiles)),
                'localDocuments' => array_values(array_unique($localDocuments)),
            ];
        });

        $this->cleanupFiles($removal['publicFiles'], $removal['localDocuments']);

        return [
            'mode' => $removal['mode'],
            'accountHasHistory' => $removal['accountHasHistory'],
            'archivedProductCount' => $removal['archivedProductCount'],
            'deletedProductCount' => $removal['deletedProductCount'],
        ];
    }

    /**
     * Permanently delete a Customer and its associated User account + dependent records.
     */
    public function deleteCustomer(Customer $customer): void
    {
        $filesToDelete = DB::transaction(function () use ($customer) {
            $customer = Customer::where('id_customer', $customer->id_customer)->lockForUpdate()->firstOrFail();
            $user = $customer->user ? User::where('id_user', $customer->user->id_user)->lockForUpdate()->first() : null;

            $publicFiles = [];
            if ($user) {
                $publicFiles = $this->collectUserAndShowroomFiles($user, $user->showroomProfile);
                $customerIds = Customer::where('id_user', $user->id_user)->pluck('id_customer');
                $orderIds = Order::where('id_user', $user->id_user)
                    ->when($customerIds->isNotEmpty(), fn ($q) => $q->orWhereIn('id_customer', $customerIds))
                    ->pluck('id_order');

                $this->purgeUserRelationsFromDatabase($user, $customerIds, $orderIds);
            } else {
                $orderIds = Order::where('id_customer', $customer->id_customer)->pluck('id_order');
                if ($orderIds->isNotEmpty()) {
                    $this->purgeOrdersFromDatabase($orderIds);
                }
            }

            $customer->delete();

            if ($user) {
                $user->delete();
            }

            return $publicFiles;
        });

        $this->cleanupFiles($filesToDelete);
    }

    /**
     * Permanently delete a non-showroom User (admin or customer) when it has no products.
     */
    public function deleteUser(User $user): void
    {
        if ($user->isPenjual()) {
            $this->removeShowroom($user, true);
            return;
        }

        if ($user->customer) {
            $this->deleteCustomer($user->customer);
            return;
        }

        $filesToDelete = DB::transaction(function () use ($user) {
            $user = User::where('id_user', $user->id_user)->lockForUpdate()->firstOrFail();
            $publicFiles = $this->collectUserAndShowroomFiles($user, null);
            $orderIds = Order::where('id_user', $user->id_user)->pluck('id_order');

            $this->purgeUserRelationsFromDatabase($user, collect(), $orderIds);
            $user->delete();

            return $publicFiles;
        });

        $this->cleanupFiles($filesToDelete);
    }

    /**
     * @param Collection<int, Produk> $products
     */
    private function purgeProductsFromDatabase(Collection $products, bool $includeOrderItems): void
    {
        if ($products->isEmpty()) {
            return;
        }

        $productIds = $products->pluck('id_produk')->values();
        $percakapanIds = Percakapan::whereIn('id_produk', $productIds)->pluck('id');
        if ($percakapanIds->isNotEmpty()) {
            ChatAccessLog::whereIn('percakapan_id', $percakapanIds)->delete();
            Pesan::whereIn('percakapan_id', $percakapanIds)->delete();
            Percakapan::whereIn('id', $percakapanIds)->delete();
        }

        $laporanIds = Laporan::where('target_tipe', 'iklan')->whereIn('target_id', $productIds)->pluck('id');
        if ($laporanIds->isNotEmpty()) {
            ChatAccessLog::whereIn('laporan_id', $laporanIds)->delete();
            Laporan::whereIn('id', $laporanIds)->delete();
        }

        if ($includeOrderItems) {
            $orderItemIds = OrderItem::whereIn('id_produk', $productIds)->pluck('id_orderItem');
            if ($orderItemIds->isNotEmpty()) {
                Ulasan::whereIn('id_orderItem', $orderItemIds)->delete();
                OrderItem::whereIn('id_orderItem', $orderItemIds)->delete();
            }
        }

        Favorit::whereIn('id_produk', $productIds)->delete();
        JanjiCek::whereIn('id_produk', $productIds)->delete();
        UlasanPenjual::whereIn('id_produk', $productIds)->delete();
        FotoProduk::whereIn('id_produk', $productIds)->delete();
        Produk::whereIn('id_produk', $productIds)->delete();
    }

    private function purgeUserRelationsFromDatabase(User $user, Collection $customerIds, Collection $orderIds): void
    {
        if ($orderIds->isNotEmpty()) {
            $this->purgeOrdersFromDatabase($orderIds);
        }

        $percakapanIds = Percakapan::where('penjual_id', $user->id_user)
            ->orWhere('pembeli_id', $user->id_user)
            ->pluck('id');
        if ($percakapanIds->isNotEmpty()) {
            ChatAccessLog::whereIn('percakapan_id', $percakapanIds)->delete();
            Pesan::whereIn('percakapan_id', $percakapanIds)->delete();
            Percakapan::whereIn('id', $percakapanIds)->delete();
        }
        Pesan::where('pengirim_id', $user->id_user)->delete();

        $laporanIds = Laporan::where('pelapor_id', $user->id_user)
            ->orWhere(function ($q) use ($user) {
                $q->where('target_tipe', 'penjual')->where('target_id', $user->id_user);
            })
            ->pluck('id');
        if ($laporanIds->isNotEmpty()) {
            ChatAccessLog::whereIn('laporan_id', $laporanIds)->delete();
            Laporan::whereIn('id', $laporanIds)->delete();
        }

        ChatAccessLog::where('admin_id', $user->id_user)->delete();
        JanjiCek::where('penjual_id', $user->id_user)->orWhere('pembeli_id', $user->id_user)->delete();
        Favorit::where('id_user', $user->id_user)->delete();
        UlasanPenjual::where('penjual_id', $user->id_user)->orWhere('pembeli_id', $user->id_user)->delete();
        Ulasan::where('id_user', $user->id_user)->delete();
        Notifikasi::where('id_user', $user->id_user)->delete();
        SimpanPencarian::where('id_user', $user->id_user)->delete();
        SaldoLedger::where('id_user', $user->id_user)->delete();
        PencairanDana::where('id_user', $user->id_user)->delete();
    }

    private function purgeOrdersFromDatabase(Collection $orderIds): void
    {
        $orderItemIds = OrderItem::whereIn('id_order', $orderIds)->pluck('id_orderItem');
        if ($orderItemIds->isNotEmpty()) {
            Ulasan::whereIn('id_orderItem', $orderItemIds)->delete();
            OrderItem::whereIn('id_orderItem', $orderItemIds)->delete();
        }

        SaldoLedger::whereIn('id_order', $orderIds)->delete();
        Shipping::whereIn('id_order', $orderIds)->delete();
        Payment::whereIn('id_order', $orderIds)->delete();
        Order::whereIn('id_order', $orderIds)->delete();
    }

    /**
     * @return array<int, string>
     */
    private function collectUserAndShowroomFiles(User $user, ?ShowroomProfile $profile): array
    {
        $files = [];
        $foto = basename((string) $user->foto);
        if ($foto !== '') {
            $files[] = public_path('storage/img-user/' . $foto);
            $files[] = public_path('storage/img-customer/' . $foto);
        }

        if ($profile && !empty($profile->logo)) {
            $logo = basename((string) $profile->logo);
            if ($logo !== '') {
                $files[] = public_path('storage/img-showroom/' . $logo);
            }
        }

        return $files;
    }
}
