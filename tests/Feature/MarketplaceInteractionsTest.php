<?php

namespace Tests\Feature;

use App\Models\Favorit;
use App\Models\JanjiCek;
use App\Models\Laporan;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use App\Models\UlasanPenjual;
use App\Models\User;
use Tests\TestCase;

class MarketplaceInteractionsTest extends TestCase
{
    private array $createdProdukIds = [];
    private array $createdUserIds = [];
    private array $createdLaporanIds = [];
    private array $createdUlasanIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdLaporanIds)) {
            Laporan::whereIn('id', $this->createdLaporanIds)->delete();
        }
        if (!empty($this->createdUlasanIds)) {
            UlasanPenjual::whereIn('id', $this->createdUlasanIds)->delete();
        }
        if (!empty($this->createdProdukIds)) {
            Produk::whereIn('id_produk', $this->createdProdukIds)->delete();
        }
        if (!empty($this->createdUserIds)) {
            User::whereIn('id_user', $this->createdUserIds)->delete();
        }
        parent::tearDown();
    }

    private function createLiveListing(string $sellerId): Produk
    {
        $p = Produk::create([
            'id_produk' => 'I6' . rand(1000, 9999),
            'id_user' => $sellerId,
            'jenis_iklan' => 'Jual Sendiri',
            'nama_motor' => 'Honda Scoopy Interaksi ' . rand(10, 99),
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2023,
            'kapasitas_mesin' => 110,
            'km' => 4200,
            'kondisi' => 'sangat baik',
            'harga' => 19500000,
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'kota_penjual' => 'Jakarta Timur',
            'deskripsi' => 'Unit mulus.',
        ]);
        $this->createdProdukIds[] = $p->id_produk;

        return $p;
    }

    public function test_chat_offer_fraud_warning_privacy_and_janji_cek_workflow()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $buyer = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $produk = $this->createLiveListing($seller->id_user);

        // Tamu harus login untuk chat
        $this->post(route('chat.start', $produk->id_produk))->assertRedirect(route('login'));

        // Pembeli mulai chat
        $startRes = $this->actingAs($buyer)->post(route('chat.start', $produk->id_produk));
        $percakapan = Percakapan::where('id_produk', $produk->id_produk)
            ->where('pembeli_id', $buyer->id_user)
            ->firstOrFail();
        $startRes->assertRedirect(route('chat.show', $percakapan->id));

        // Halaman chat menampilkan peringatan penipuan
        $chatPage = $this->actingAs($buyer)->get(route('chat.show', $percakapan->id));
        $chatPage->assertStatus(200);
        $chatPage->assertSee('Waspada Penipuan');

        // Pihak ketiga tidak boleh mengintip percakapan orang lain (403)
        $this->actingAs($admin)->get(route('chat.show', $percakapan->id))->assertStatus(403);

        // Pembeli kirim tawaran harga
        $this->actingAs($buyer)->post(route('chat.send', $percakapan->id), [
            'isi' => 'Boleh nego sedikit kak?',
            'harga_tawaran' => 18500000,
        ])->assertRedirect(route('chat.show', $percakapan->id));

        $offerMsg = Pesan::where('percakapan_id', $percakapan->id)->whereNotNull('harga_tawaran')->firstOrFail();
        $this->assertSame('menunggu', $offerMsg->status_tawaran);

        // Pembeli tidak boleh menyetujui tawarannya sendiri (403)
        $this->actingAs($buyer)->post(route('chat.offer.respond', $offerMsg->id), [
            'keputusan' => 'diterima',
        ])->assertStatus(403);

        // Penjual menerima tawaran
        $this->actingAs($seller)->post(route('chat.offer.respond', $offerMsg->id), [
            'keputusan' => 'diterima',
        ])->assertRedirect(route('chat.show', $percakapan->id));
        $this->assertSame('diterima', $offerMsg->fresh()->status_tawaran);
        $this->assertEquals(18500000, $percakapan->fresh()->harga_kesepakatan);

        $agreementPage = $this->actingAs($buyer)->get(route('chat.show', $percakapan->id));
        $agreementPage->assertSee('Harga disepakati: Rp 18.500.000');

        // Pembeli membuat Janji Cek Motor
        $this->actingAs($buyer)->post(route('janji.store', $produk->id_produk), [
            'tanggal_cek' => now()->addDays(2)->toDateString(),
            'jam_cek' => '14:00',
            'lokasi_cek' => 'Area Parkir Mall Cibubur',
            'catatan' => 'Ingin cek mesin dan surat.',
        ])->assertRedirect();

        $janji = JanjiCek::where('id_produk', $produk->id_produk)->where('pembeli_id', $buyer->id_user)->firstOrFail();
        $this->assertSame('menunggu', $janji->status);
        $this->assertEquals(18500000, $janji->harga_tawaran);

        // Penjual menyetujui Janji Cek Motor
        $this->actingAs($seller)->post(route('janji.status', $janji->id), [
            'status' => 'disetujui',
        ])->assertRedirect();
        $this->assertSame('disetujui', $janji->fresh()->status);

        $this->actingAs($buyer)->post(route('chat.send', $percakapan->id), [
            'isi' => 'Tawaran baru setelah cek unit.',
            'harga_tawaran' => 18000000,
        ])->assertRedirect(route('chat.show', $percakapan->id));
        $this->assertNull($percakapan->fresh()->harga_kesepakatan);
        $this->assertEquals(18500000, $janji->fresh()->harga_tawaran);

        $this->actingAs($seller)->from(route('chat.show', $percakapan->id))
            ->post(route('chat.offer.respond', $offerMsg->id), ['keputusan' => 'diterima'])
            ->assertRedirect(route('chat.show', $percakapan->id))
            ->assertSessionHas('error');
        $this->assertNull($percakapan->fresh()->harga_kesepakatan);
    }

    public function test_favorit_compare_seller_profile_review_and_report_moderation()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $buyer = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $produk = $this->createLiveListing($seller->id_user);

        // Favorit toggle
        $this->actingAs($buyer)->post(route('favorit.toggle', $produk->id_produk))->assertRedirect();
        $this->assertDatabaseHas('favorits', [
            'id_user' => $buyer->id_user,
            'id_produk' => $produk->id_produk,
        ]);
        $this->actingAs($buyer)->get(route('favorit.index'))->assertStatus(200)->assertSee($produk->nama_motor);

        // Bandingkan motor
        $this->actingAs($buyer)->post(route('bandingkan.toggle', $produk->id_produk))->assertRedirect();
        $this->actingAs($buyer)->get(route('bandingkan.index'))
            ->assertStatus(200)
            ->assertSee($produk->nama_motor)
            ->assertSee('Pilih setidaknya satu motor lagi');

        // Profil publik penjual & ulasan
        $this->actingAs($buyer)->post(route('penjual.ulasan.store', $seller->id_user), [
            'rating' => 5,
            'komentar' => 'Penjual ramah dan responsif saat cek motor.',
            'id_produk' => $produk->id_produk,
        ])->assertRedirect(route('penjual.profil', $seller->id_user));

        $ulasan = UlasanPenjual::where('penjual_id', $seller->id_user)
            ->where('pembeli_id', $buyer->id_user)
            ->latest('id')
            ->firstOrFail();
        $this->createdUlasanIds[] = $ulasan->id;

        $profilRes = $this->get(route('penjual.profil', $seller->id_user));
        $profilRes->assertStatus(200);
        $profilRes->assertSee($seller->nama);
        $profilRes->assertSee('Penjual ramah dan responsif');

        // Laporan iklan + moderasi admin
        $this->actingAs($buyer)->post(route('laporan.store'), [
            'target_tipe' => 'iklan',
            'target_id' => $produk->id_produk,
            'alasan' => 'Harga atau informasi tidak sesuai',
            'detail' => 'Uji laporan otomatis.',
        ])->assertRedirect();

        $lap = Laporan::where('target_id', $produk->id_produk)->latest('id')->firstOrFail();
        $this->createdLaporanIds[] = $lap->id;

        $this->actingAs($buyer)->get(route('backend.laporan_pengguna.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('backend.laporan_pengguna.index'))->assertStatus(200)->assertSee($produk->id_produk);
        $this->actingAs($admin)->post(route('backend.laporan_pengguna.status', $lap->id), [
            'status' => 'selesai',
            'catatan_admin' => 'Sudah ditindaklanjuti.',
        ])->assertRedirect(route('backend.laporan_pengguna.index'));
        $this->assertSame('selesai', $lap->fresh()->status);
    }

    public function test_compare_page_ranks_selected_motors_with_topsis()
    {
        $seller = User::where('email', 'customer@gmail.com')->firstOrFail();
        $buyer = User::where('email', 'costumer321@gmail.com')->firstOrFail();

        $recommended = $this->createLiveListing($seller->id_user);
        $recommended->update([
            'nama_motor' => 'Honda Pilihan Terbaik Uji',
            'tahun' => 2024,
            'kapasitas_mesin' => 155,
            'kondisi' => 'sangat baik',
            'harga' => 8500000,
        ]);

        $other = $this->createLiveListing($seller->id_user);
        $other->update([
            'nama_motor' => 'Yamaha Pilihan Kedua Uji',
            'tahun' => 2017,
            'kapasitas_mesin' => 110,
            'kondisi' => 'perlu perhatian',
            'harga' => 25000000,
        ]);

        $this->actingAs($buyer)->post(route('bandingkan.toggle', $recommended->id_produk))->assertRedirect();
        $this->actingAs($buyer)->post(route('bandingkan.toggle', $other->id_produk))->assertRedirect();

        $response = $this->actingAs($buyer)->get(route('bandingkan.index'));

        $response->assertOk()
            ->assertSee('Hasil Analisis TOPSIS')
            ->assertSee('Rekomendasi utama: Honda Pilihan Terbaik Uji')
            ->assertSee('skor relatif')
            ->assertSee('Tahun')
            ->assertSee('Kondisi')
            ->assertSee('Harga')
            ->assertSee('Kapasitas');

        $content = $response->getContent();
        $this->assertLessThan(
            strpos($content, 'Yamaha Pilihan Kedua Uji'),
            strpos($content, 'Rekomendasi utama: Honda Pilihan Terbaik Uji')
        );
    }

    public function test_seller_chat_badges_unread_messages_until_conversation_is_opened()
    {
        $seller = User::create([
            'nama' => 'Showroom Chat Badge ' . uniqid(),
            'email' => 'chat_badge_' . uniqid() . '@simora.test',
            'role' => '4',
            'status' => 1,
            'password' => bcrypt('Password123!'),
        ]);
        $this->createdUserIds[] = $seller->id_user;

        $buyer = User::where('email', 'costumer321@gmail.com')->firstOrFail();
        $produk = $this->createLiveListing($seller->id_user);
        $percakapan = Percakapan::create([
            'id_produk' => $produk->id_produk,
            'pembeli_id' => $buyer->id_user,
            'penjual_id' => $seller->id_user,
            'last_message_at' => now(),
        ]);
        Pesan::create([
            'percakapan_id' => $percakapan->id,
            'pengirim_id' => $buyer->id_user,
            'isi' => 'Mas mau nego bisa?',
        ]);

        $chatList = $this->actingAs($seller)->get(route('penjual.chat.index'));
        $chatList->assertStatus(200)
            ->assertSee('1 pesan belum dibaca')
            ->assertSee('1 baru')
            ->assertSee('aria-label="1 pesan belum dibaca"', false);

        $this->actingAs($seller)->get(route('chat.show', $percakapan->id))
            ->assertStatus(200);
        $this->assertNotNull(Pesan::where('percakapan_id', $percakapan->id)->first()->fresh()->dibaca_at);

        $readList = $this->actingAs($seller)->get(route('penjual.chat.index'));
        $readList->assertStatus(200)
            ->assertDontSee('pesan belum dibaca')
            ->assertDontSee('aria-label="1 pesan belum dibaca"', false)
            ->assertDontSee('1 baru');
    }
}
