@extends('v_layouts.app')

@section('content')
<div class="produk-page" style="max-width:1200px;margin:0 auto;padding:18px 16px 48px;">
    <div style="background:#111111;color:#ffffff;border-radius:20px;padding:24px 28px;margin-bottom:22px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
        <div>
            <span style="display:inline-block;background:#dc2626;color:#fff;font-size:11.5px;font-weight:800;padding:4px 12px;border-radius:999px;letter-spacing:.5px;margin-bottom:8px;">
                SPK TOPSIS REAL-TIME
            </span>
            <h1 style="margin:0;font-size:28px;font-weight:900;color:#ffffff;">Rekomendasi Motor Terbaik SIMORA</h1>
            <p style="margin:6px 0 0;color:#d4d4d8;font-size:14px;">
                Dihitung otomatis dari unit motor bekas yang sedang <strong>Tayang</strong> menggunakan metode <strong>TOPSIS</strong> berdasarkan kriteria &amp; bobot aktif.
            </p>
        </div>
        <form method="GET" action="{{ route('spk.rekomendasi') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0;">
            <select name="merk" style="padding:9px 12px;border-radius:10px;border:none;font-size:13.5px;font-weight:700;color:#111;">
                <option value="">Semua Merk</option>
                @foreach ($merks as $m)
                    <option value="{{ $m->nama }}" {{ $merkFilter === $m->nama ? 'selected' : '' }}>{{ $m->nama }}</option>
                @endforeach
            </select>
            <input type="number" name="harga_max" value="{{ $hargaMax }}" placeholder="Budget maks (Rp)" step="500000" style="padding:9px 12px;border-radius:10px;border:none;font-size:13.5px;width:180px;color:#111;">
            <button type="submit" style="padding:9px 16px;border-radius:10px;border:none;background:#dc2626;color:#fff;font-weight:800;cursor:pointer;">
                Hitung Ulang
            </button>
        </form>
    </div>

    {{-- Kriteria & Bobot Aktif --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:22px;">
        @foreach ($hasil['kriteria'] as $kode => $kr)
            <div style="background:#ffffff;border:1.5px solid #e5e7eb;border-radius:14px;padding:14px 16px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <strong style="font-size:14px;color:#111;">{{ $kode }} — {{ $kr['nama'] }}</strong>
                    <span style="background:#fee2e2;color:#b91c1c;font-size:11.5px;font-weight:800;padding:3px 9px;border-radius:999px;">{{ $kr['persentase'] }}</span>
                </div>
                <div style="font-size:12px;color:#52525b;margin-top:4px;">Sifat: <strong>{{ strtoupper($kr['atribut']) }}</strong></div>
            </div>
        @endforeach
    </div>

    {{-- Hasil Ranking TOPSIS --}}
    @if (count($hasil['ranking']) > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px;">
            @foreach ($hasil['ranking'] as $idx => $item)
                @php $unit = $produkMap[$item['id_produk']] ?? null; @endphp
                @if ($unit)
                    <div style="background:#ffffff;border:2px solid {{ $idx === 0 ? '#dc2626' : '#e5e7eb' }};border-radius:18px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 6px 18px rgba(0,0,0,0.05);">
                        <div style="position:relative;height:190px;background:#f8fafc;display:flex;align-items:center;justify-content:center;padding:12px;">
                            <span style="position:absolute;top:12px;left:12px;background:{{ $idx < 3 ? '#dc2626' : '#111111' }};color:#fff;font-size:12px;font-weight:900;padding:4px 10px;border-radius:999px;">
                                Peringkat #{{ $item['ranking'] }}
                            </span>
                            <span style="position:absolute;top:12px;right:12px;background:#111111;color:#fff;font-size:11.5px;font-weight:800;padding:4px 10px;border-radius:999px;">
                                Skor V: {{ number_format($item['nilai_preferensi'], 4) }}
                            </span>
                            <img src="{{ $unit->foto ? asset('storage/img-produk/' . $unit->foto) : asset('image/no-image.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                 alt="{{ $unit->nama_motor }}"
                                 style="max-width:100%;max-height:100%;object-fit:contain;">
                        </div>
                        <div style="padding:16px;display:flex;flex-direction:column;flex:1;">
                            <div style="font-size:12px;font-weight:700;color:#dc2626;">{{ $unit->merk }} • {{ $unit->warna ?? 'Standar' }}</div>
                            <h3 style="margin:4px 0 6px;font-size:17px;font-weight:900;color:#111;">{{ $unit->nama_motor }}</h3>
                            <div style="font-size:20px;font-weight:900;color:#dc2626;margin-bottom:10px;">
                                Rp {{ number_format($unit->harga, 0, ',', '.') }}
                            </div>
                            <div style="font-size:12.5px;color:#52525b;margin-bottom:14px;">
                                Tahun {{ $unit->tahun }} • {{ $unit->kapasitas_mesin }} cc • {{ number_format($unit->km, 0, ',', '.') }} km • {{ ucfirst($unit->kondisi) }}
                            </div>
                            <a href="{{ route('produk.detail', $unit->id_produk) }}" style="margin-top:auto;display:block;text-align:center;background:#111111;color:#ffffff;padding:10px 14px;border-radius:10px;font-weight:800;font-size:13.5px;text-decoration:none;">
                                Lihat Detail Unit
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div style="background:#fff;border:1.5px solid #e5e7eb;border-radius:16px;padding:32px;text-align:center;color:#52525b;">
            Tidak ada unit motor tayang yang cocok dengan filter Anda.
        </div>
    @endif
</div>
@endsection
