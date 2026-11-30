@extends('layouts.app')

@section('content')

<style>
    .review-page {
        padding: 8px 0 32px;
    }

    .review-header {
        margin-bottom: 24px;
    }

    .review-title {
        margin: 0 0 8px;
        color: #111;
        font-size: 32px;
        font-weight: 900;
        line-height: 1.2;
        letter-spacing: -1px;
    }

    .review-title span {
        color: #e50914;
    }

    .review-subtitle {
        margin: 0;
        color: #777;
        font-size: 14px;
        font-weight: 600;
    }

    .review-layout {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .review-card {
        background: #fff;
        border: 1px solid #ececec;
        border-radius: 22px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .045);
    }

    .product-card {
        padding: 20px;
    }

    .product-image-wrap {
        width: 100%;
        height: 230px;
        margin-bottom: 18px;
        border-radius: 18px;
        background: #fafafa;
        border: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .product-brand {
        display: inline-flex;
        align-items: center;
        height: 28px;
        padding: 0 12px;
        margin-bottom: 12px;
        border-radius: 999px;
        background: #111;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .product-name {
        margin: 0 0 7px;
        color: #111;
        font-size: 21px;
        font-weight: 900;
        line-height: 1.3;
    }

    .product-meta {
        margin: 0;
        color: #777;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
    }

    .form-card {
        padding: 24px;
    }

    .form-title {
        margin: 0 0 22px;
        color: #111;
        font-size: 21px;
        font-weight: 900;
    }

    .form-group-modern {
        margin-bottom: 20px;
    }

    .form-label-modern {
        display: block;
        margin-bottom: 10px;
        color: #222;
        font-size: 13px;
        font-weight: 800;
    }

    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .rating-input input {
        display: none;
    }

    .rating-input label {
        margin: 0;
        color: #dddddd;
        font-size: 34px;
        line-height: 1;
        cursor: pointer;
        transition: .18s ease;
    }

    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #f5b301;
    }

    .form-control-modern {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        border: 1px solid #dedede;
        border-radius: 13px;
        background: #fff;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        outline: none;
        transition: .22s ease;
    }

    textarea.form-control-modern {
        height: 150px;
        padding: 14px 15px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-control-modern:focus {
        border-color: #e50914;
        box-shadow: 0 0 0 4px rgba(229, 9, 20, .07);
    }

    .form-control-modern::placeholder {
        color: #aaa;
        font-weight: 500;
    }

    .form-actions {
        margin-top: 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-review-back,
    .btn-review-submit {
        min-width: 145px;
        height: 46px;
        border-radius: 13px;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none !important;
        transition: .22s ease;
    }

    .btn-review-back {
        border: 1px solid #dddddd;
        background: #fff;
        color: #111 !important;
    }

    .btn-review-back:hover {
        background: #f7f7f7;
        color: #111 !important;
    }

    .btn-review-submit {
        border: none;
        background: #e50914;
        color: #fff;
        box-shadow: 0 9px 18px rgba(229, 9, 20, .16);
    }

    .btn-review-submit:hover {
        background: #cf0812;
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(229, 9, 20, .20);
    }

    .alert-review {
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 700;
    }

    .alert-danger-review {
        background: #fff3f4;
        color: #c40812;
        border: 1px solid #f1b8bc;
    }

    .invalid-feedback-review {
        display: block;
        margin-top: 8px;
        color: #c40812;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 991px) {
        .review-layout {
            grid-template-columns: 1fr;
        }

        .product-card {
            max-width: 420px;
        }
    }

    @media (max-width: 576px) {
        .review-title {
            font-size: 27px;
        }

        .product-card,
        .form-card {
            padding: 18px;
        }

        .product-image-wrap {
            height: 210px;
        }

        .rating-input label {
            font-size: 30px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-review-back,
        .btn-review-submit {
            width: 100%;
        }
    }
</style>

@php
    $produk = $orderItem->produk;
@endphp

<div class="review-page">

    <div class="review-header">
        <h2 class="review-title">
            Beri <span>Ulasan</span>
        </h2>
        <p class="review-subtitle">
            Bagikan pengalaman Anda setelah membeli motor ini.
        </p>
    </div>

    <div class="review-layout">

        <div class="review-card product-card">
            <div class="product-image-wrap">
                @if($produk && $produk->foto)
                    <img src="{{ asset('storage/img-produk/thumb_md_' . $produk->foto) }}" alt="{{ $produk->nama_motor }}">
                @else
                    <img src="{{ asset('image/no-image.png') }}" alt="Tidak ada foto">
                @endif
            </div>

            <span class="product-brand">
                {{ $produk->merk ?? '-' }}
            </span>

            <h3 class="product-name">
                {{ $produk->nama_motor ?? 'Nama motor tidak tersedia' }}
            </h3>

            <p class="product-meta">
                {{ $produk->tipe ?? '-' }} â€¢ {{ $produk->tahun ?? '-' }}<br>
                Rp {{ number_format($orderItem->harga, 0, ',', '.') }}
            </p>
        </div>

        <div class="review-card form-card">

            <h3 class="form-title">Ulasan Anda</h3>

            @if ($errors->any())
                <div class="alert-review alert-danger-review">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('ulasan.store', $orderItem->id_orderItem) }}" method="POST">
                @csrf

                <div class="form-group-modern">
                    <label class="form-label-modern">Rating</label>

                    <div class="rating-input">
                        <input type="radio" id="star5" name="rating" value="5" {{ old('rating') == 5 ? 'checked' : '' }}>
                        <label for="star5" title="5 bintang">â˜…</label>

                        <input type="radio" id="star4" name="rating" value="4" {{ old('rating') == 4 ? 'checked' : '' }}>
                        <label for="star4" title="4 bintang">â˜…</label>

                        <input type="radio" id="star3" name="rating" value="3" {{ old('rating') == 3 ? 'checked' : '' }}>
                        <label for="star3" title="3 bintang">â˜…</label>

                        <input type="radio" id="star2" name="rating" value="2" {{ old('rating') == 2 ? 'checked' : '' }}>
                        <label for="star2" title="2 bintang">â˜…</label>

                        <input type="radio" id="star1" name="rating" value="1" {{ old('rating') == 1 ? 'checked' : '' }}>
                        <label for="star1" title="1 bintang">â˜…</label>
                    </div>

                    @error('rating')
                        <span class="invalid-feedback-review">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group-modern">
                    <label class="form-label-modern">Komentar</label>
                    <textarea
                        name="komentar"
                        class="form-control-modern @error('komentar') is-invalid @enderror"
                        placeholder="Ceritakan pengalaman Anda membeli motor ini..."
                    >{{ old('komentar') }}</textarea>

                    @error('komentar')
                        <span class="invalid-feedback-review">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('order.detail', $orderItem->id_order) }}" class="btn-review-back">
                        <i class="fa fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn-review-submit">
                        <i class="fa fa-paper-plane"></i>
                        Kirim Ulasan
                    </button>
                </div>
            </form>

        </div>

    </div>

</div>

@endsection