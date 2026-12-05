@extends('layouts.app')

@section('content')
<div class="produk-page" style="padding:10px 0 42px;max-width:960px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:32px;">
        <span class="mp-badge mp-badge--red" style="padding:5px 14px;font-size:11.5px;margin-bottom:12px;display:inline-block;">
            PANDUAN PEMBELIAN AMAN
        </span>
        <h1 class="mp-section-title" style="font-size:34px;margin-bottom:10px;">
            Cara Beli di <span style="color:#e11d2e;font-weight:900;">SIMORA</span>
        </h1>
        <p style="margin:0 auto;max-width:620px;color:#9ca3af;font-size:14.5px;line-height:1.65;">
            Pembayaran melalui Midtrans dilindungi sistem <strong>Rekening Bersama (Escrow)</strong>. Pembayaran langsung di showroom hanya tersedia untuk pengambilan unit dan tidak ditahan oleh SIMORA.
        </p>
    </div>

    @php
        $steps = [
            ['01', 'fa-search', 'Cari Motor atau Gunakan Rekomendasi', 'Jelajahi katalog berdasarkan merk, harga, tahun, dan lokasi, atau pilih kebutuhan Anda (Ojek Online, Harian, Lifestyle, Touring, Keluarga) di menu Rekomendasi.'],
            ['02', 'fa-calendar-check-o', 'Chat & Jadwalkan Janji Cek (Disarankan)', 'Hubungi showroom lewat fitur Chat dan buat Janji Cek untuk melihat langsung kondisi fisik motor, nomor rangka/mesin, STNK, dan BPKB sebelum membayar.'],
            ['03', 'fa-shopping-cart', 'Tambah ke Keranjang & Checkout per Showroom', 'Masukkan unit ke keranjang dan lanjutkan checkout. Satu checkout berlaku untuk satu showroom, dan unit langsung dikunci untuk Anda selama 24 jam agar tidak dibeli orang lain.'],
            ['04', 'fa-shield', 'Pilih Metode Pembayaran', 'Bayar melalui Midtrans (Virtual Account, QRIS, e-Wallet, atau Kartu) agar dana ditahan di escrow SIMORA. Untuk pengambilan unit di showroom, Anda juga dapat membayar langsung saat mengambil unit; showroom akan mengonfirmasi pembayaran dan dana tersebut tidak ditahan atau diproses refund oleh SIMORA.'],
            ['05', 'fa-handshake-o', 'Serah Terima & Konfirmasi Selesai', 'Showroom mencatat serah terima beserta bukti. Setelah memeriksa motor dan suratnya, klik Konfirmasi Terima Unit di Riwayat Transaksi. Dana Midtrans diteruskan ke showroom setelah konfirmasi; pembayaran langsung sudah diterima showroom. Jika membayar langsung dan ada kendala, hubungi showroom untuk penyelesaian.'],
        ];
    @endphp

    <div style="display:flex;flex-direction:column;gap:14px;">
        @foreach ($steps as [$num, $icon, $title, $desc])
            <div style="background:#141418;border:1px solid rgba(255,255,255,0.09);border-radius:16px;padding:20px 22px;display:grid;grid-template-columns:54px 1fr;gap:18px;align-items:start;">
                <div style="width:46px;height:46px;border-radius:12px;background:rgba(225,29,46,0.16);border:1px solid rgba(225,29,46,0.38);color:#e11d2e;font-weight:900;font-size:15px;display:flex;align-items:center;justify-content:center;">
                    {{ $num }}
                </div>
                <div>
                    <h3 style="margin:0 0 6px;font-size:17px;font-weight:700;color:#ffffff;display:flex;align-items:center;gap:9px;">
                        <i class="fa {{ $icon }}" style="color:#e11d2e;"></i> {{ $title }}
                    </h3>
                    <p style="margin:0;font-size:13.5px;color:#cbd5e1;line-height:1.65;">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div style="margin-top:26px;text-align:center;display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('produk.all') }}" class="auto-btn-red">
            Jelajahi Katalog Motor <i class="fa fa-arrow-right"></i>
        </a>
        <a href="{{ route('spk.rekomendasi') }}" class="auto-btn-ghost">
            Coba Rekomendasi
        </a>
    </div>
</div>
@endsection
