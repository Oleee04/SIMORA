@if(isset($ulasan) && $ulasan->count() > 0)
    <section class="review-section">
        <div class="container">
            <div class="review-heading-wrap">
                <div class="mini-label">Ulasan Pelanggan</div>
                <h2 class="modern-heading">Apa Kata <span>Pelanggan Kami</span></h2>
                <p class="review-subtext">
                    Ulasan dari pelanggan yang telah menyelesaikan pembelian.
                </p>
            </div>

            <div class="review-grid {{ $ulasan->count() == 1 ? 'single-review' : ($ulasan->count() == 2 ? 'two-reviews' : '') }}">
                @foreach($ulasan as $row)
                    @php
                        $namaPelanggan = $row->user->nama ?? 'Pelanggan';
                        $inisial = strtoupper(substr($namaPelanggan, 0, 1));
                        $namaMotor = optional(optional($row->orderItem)->produk)->nama_motor ?? 'Motor';
                    @endphp

                    <div class="review-card">
                        <div class="review-top">
                            <div class="review-avatar">
                                {{ $inisial }}
                            </div>

                            <div>
                                <h3 class="review-name">{{ $namaPelanggan }}</h3>
                                <p class="review-product">{{ $namaMotor }}</p>
                            </div>
                        </div>

                        <div class="review-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa {{ $i <= $row->rating ? 'fa-star' : 'fa-star-o' }}"></i>
                            @endfor
                        </div>

                        <p class="review-comment">
                            “{{ $row->komentar }}”
                        </p>

                        <span class="verified-badge">
                            <i class="fa fa-check-circle"></i>
                            Pembelian Terverifikasi
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

