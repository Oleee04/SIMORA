<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Produk;
use App\Models\SimpanPencarian;
use App\Models\User;
use Tests\TestCase;

class NotificationsAndSavedSearchTest extends TestCase
{
    private array $createdProdukIds = [];
    private array $createdNotifIds = [];
    private array $createdSearchIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdNotifIds)) {
            Notifikasi::whereIn('id', $this->createdNotifIds)->delete();
        }
        if (!empty($this->createdSearchIds)) {
            SimpanPencarian::whereIn('id', $this->createdSearchIds)->delete();
        }
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        parent::tearDown();
    }

    public function test_admin_approval_creates_notification_and_owner_only_can_mark_read()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $other = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $produk = Produk::create([
            'id_produk' => 'N7' . rand(1000, 9999),
            'id_user' => $seller->id_user,
            'nama_motor' => 'Yamaha Aerox Notif Uji',
            'merk' => 'Yamaha',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 155,
            'km' => 3000,
            'kondisi' => 'sangat baik',
            'harga' => 24500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Menunggu Review',
            'deskripsi' => 'Uji notifikasi.',
        ]);
        $this->createdProdukIds[] = $produk->id_produk;

        $this->actingAs($admin)->post(route('backend.produk.approve', $produk->id_produk))
            ->assertRedirect(route('backend.produk.index'));

        $notif = Notifikasi::where('id_user', $seller->id_user)
            ->where('tipe', 'status_iklan')
            ->latest('id')
            ->first();
        $this->assertNotNull($notif);
        $this->createdNotifIds[] = $notif->id;
        $this->assertNull($notif->dibaca_at);

        // Pengguna lain tidak boleh menandai notifikasi milik orang lain (403)
        $this->actingAs($other)->post(route('notifikasi.read', $notif->id))->assertStatus(403);

        // Pemilik bisa melihat & menandai dibaca
        $this->actingAs($seller)->get(route('notifikasi.index'))
            ->assertStatus(200)
            ->assertSee('Iklan Disetujui');

        $this->actingAs($seller)->post(route('notifikasi.read', $notif->id))->assertRedirect();
        $this->assertNotNull($notif->fresh()->dibaca_at);
    }

    public function test_user_can_save_and_delete_own_saved_search_but_cannot_delete_others()
    {
        $user1 = User::where('email', 'customer@gmail.com')->firstOrFail();
        $user2 = User::where('email', 'costumer321@gmail.com')->firstOrFail();

        $this->actingAs($user1)->post(route('pencarian.simpan.store'), [
            'nama' => 'Vario Jakarta Murah',
            'merk' => 'Honda',
            'kota' => 'Jakarta',
            'sort' => 'termurah',
        ])->assertRedirect(route('pencarian.simpan.index'));

        $saved = SimpanPencarian::where('id_user', $user1->id_user)
            ->where('nama', 'Vario Jakarta Murah')
            ->latest('id')
            ->firstOrFail();
        $this->createdSearchIds[] = $saved->id;

        $this->actingAs($user1)->get(route('pencarian.simpan.index'))
            ->assertStatus(200)
            ->assertSee('Vario Jakarta Murah');

        // User lain tidak boleh menghapus pencarian milik user1 (403)
        $this->actingAs($user2)->delete(route('pencarian.simpan.destroy', $saved->id))->assertStatus(403);

        // User1 bisa menghapus pencariannya sendiri
        $this->actingAs($user1)->delete(route('pencarian.simpan.destroy', $saved->id))
            ->assertRedirect(route('pencarian.simpan.index'));
        $this->assertDatabaseMissing('simpan_pencarians', ['id' => $saved->id]);
    }
}
