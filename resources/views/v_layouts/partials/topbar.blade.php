<div class="topbar" style="background:#111111;color:#ffffff;font-size:12.5px;border-bottom:2px solid #dc2626;">
    <div class="container">
        <div class="topbar-wrap">
            <div class="topbar-left">
                <span><i class="fa fa-shield" style="color:#dc2626;"></i> Pembayaran Escrow Aman Midtrans SIMORA</span>
                <span><i class="fa fa-check-circle" style="color:#dc2626;"></i> Multi-Showroom Motor Bekas Terverifikasi</span>
            </div>
            <div class="topbar-right">
                @guest
                    <span><i class="fa fa-store"></i> <a href="{{ route('customer.register.form') }}" style="color:#ffffff;text-decoration:underline;font-weight:700;">Punya Showroom? Daftar Sebagai Penjual</a></span>
                @endguest
                @auth
                    @if (auth()->user()->isPenjual())
                        <span><i class="fa fa-store"></i> <a href="{{ route('penjual.dashboard') }}" style="color:#ffffff;text-decoration:underline;font-weight:700;">Buka Panel Showroom</a></span>
                    @elseif (auth()->user()->isAdmin())
                        <span><i class="fa fa-tachometer"></i> <a href="{{ route('backend.beranda') }}" style="color:#ffffff;text-decoration:underline;font-weight:700;">Buka Panel Admin</a></span>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
