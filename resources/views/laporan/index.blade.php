@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    @php
        $ringkasan = $laporan['ringkasan'];
        $daftarTransaksi = $laporan['transaksi'];
        $kartu = [
            ['label' => 'Jumlah Transaksi', 'nilai' => number_format($ringkasan['jumlah_transaksi'], 0, ',', '.'), 'ikon' => 'bi-receipt'],
            ['label' => 'Total Pendapatan', 'nilai' => 'Rp '.number_format($ringkasan['total_pendapatan'], 0, ',', '.'), 'ikon' => 'bi-wallet2'],
            ['label' => 'Total Diskon', 'nilai' => 'Rp '.number_format($ringkasan['total_diskon'], 0, ',', '.'), 'ikon' => 'bi-tag'],
            ['label' => 'Tunai', 'nilai' => 'Rp '.number_format($ringkasan['pendapatan_tunai'], 0, ',', '.'), 'ikon' => 'bi-cash'],
            ['label' => 'QRIS', 'nilai' => 'Rp '.number_format($ringkasan['pendapatan_qris'], 0, ',', '.'), 'ikon' => 'bi-qr-code'],
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Laporan Penjualan</h1>
            <div class="text-body-secondary">
                Periode {{ ['hari' => 'harian', 'minggu' => 'mingguan', 'bulan' => 'bulanan'][$periode] }}: <span class="fw-semibold text-body">{{ $laporan['label'] }}</span>
            </div>
        </div>
        <a href="{{ route('laporan.cetak', $periode === 'bulan' ? ['periode' => 'bulan', 'bulan' => $bulan, 'tahun' => $tahun] : ['periode' => $periode, 'tanggal' => $tanggal]) }}" target="_blank" rel="noopener" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="d-flex gap-2">
                <i class="bi bi-x-circle"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="GET" action="{{ route('laporan.index') }}" class="card-panel p-3 mb-4" id="formPeriode">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-auto">
                <span class="form-label d-block">Periode</span>
                <div class="btn-group w-100" role="group" aria-label="Pilih periode">
                    @foreach (['hari' => 'Hari', 'minggu' => 'Minggu', 'bulan' => 'Bulan'] as $nilai => $teks)
                        <input type="radio" class="btn-check" name="periode" id="periode-{{ $nilai }}" value="{{ $nilai }}" autocomplete="off" @checked($periode === $nilai)>
                        <label class="btn btn-outline-primary" for="periode-{{ $nilai }}">{{ $teks }}</label>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-md-auto" data-untuk="hari minggu">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ $tanggal }}" max="{{ now()->toDateString() }}">
            </div>

            <div class="col-6 col-md-auto" data-untuk="bulan">
                <label for="bulan" class="form-label">Bulan</label>
                <select class="form-select @error('bulan') is-invalid @enderror" id="bulan" name="bulan">
                    @foreach ($namaBulan as $angka => $nama)
                        <option value="{{ $angka }}" @selected($bulan === $angka)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-auto" data-untuk="bulan">
                <label for="tahun" class="form-label">Tahun</label>
                <select class="form-select @error('tahun') is-invalid @enderror" id="tahun" name="tahun">
                    @foreach ($daftarTahun as $item)
                        <option value="{{ $item }}" @selected($tahun === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-auto">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </div>
        </div>
    </form>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        @foreach ($kartu as $item)
            <div class="col">
                <div class="card-panel h-100 p-3">
                    <div class="d-flex align-items-center gap-2 text-body-secondary mb-1">
                        <i class="bi {{ $item['ikon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </div>
                    <div class="fs-5 fw-bold text-break">{{ $item['nilai'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($ringkasan['jumlah_transaksi'] === 0)
        <div class="card-panel text-center text-body-secondary py-5">
            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
            Belum ada data transaksi untuk periode ini
        </div>
    @else
        <div class="row g-4 mb-4">
            <div class="col-12 col-xl-6">
                <div class="card-panel h-100">
                    <h2 class="h5 fw-bold px-3 pt-3 mb-2">Rekap per Tanggal</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Tanggal</th>
                                    <th class="text-end">Transaksi</th>
                                    <th class="text-end pe-3">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporan['per_tanggal'] as $item)
                                    <tr @class(['text-body-secondary' => $item['jumlah_transaksi'] === 0])>
                                        <td class="ps-3 text-nowrap">{{ $item['tanggal']->format('d/m/Y') }}</td>
                                        <td class="text-end">{{ number_format($item['jumlah_transaksi'], 0, ',', '.') }}</td>
                                        <td class="text-end text-nowrap pe-3">Rp {{ number_format($item['pendapatan'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="card-panel h-100">
                    <h2 class="h5 fw-bold px-3 pt-3 mb-2">Rekap per Menu</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="kolom-no ps-3">No</th>
                                    <th>Menu</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Terjual</th>
                                    <th class="text-end pe-3">Penjualan Kotor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporan['per_menu'] as $item)
                                    <tr>
                                        <td class="ps-3">{{ $loop->iteration }}</td>
                                        <td class="fw-medium">{{ $item['nama_menu'] }}</td>
                                        <td><span class="badge badge-kategori">{{ $item['nama_kategori'] }}</span></td>
                                        <td class="text-end">{{ number_format($item['jumlah_terjual'], 0, ',', '.') }}</td>
                                        <td class="text-end text-nowrap pe-3">Rp {{ number_format($item['penjualan_kotor'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-body-secondary px-3 py-2 mb-0">Penjualan kotor belum dikurangi diskon transaksi.</p>
                </div>
            </div>
        </div>

        <div class="card-panel">
            <h2 class="h5 fw-bold px-3 pt-3 mb-2">Daftar Transaksi</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="kolom-no ps-3">No</th>
                            <th>No. Transaksi</th>
                            <th>Waktu</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th class="text-end">Total</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTransaksi as $item)
                            <tr>
                                <td class="ps-3">{{ $daftarTransaksi->firstItem() + $loop->index }}</td>
                                <td class="fw-medium text-nowrap">{{ sprintf('TRX-%06d', $item->id) }}</td>
                                <td class="text-nowrap">{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->kasir->nama_lengkap }}</td>
                                <td><span class="badge badge-kategori">{{ $item->metode_bayar === 'tunai' ? 'Tunai' : 'QRIS' }}</span></td>
                                <td class="text-end text-nowrap">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                <td class="text-end text-nowrap pe-3">
                                    <a href="{{ route('transaksi.struk', $item) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-receipt me-1"></i>Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-body-secondary py-5">Tidak ada transaksi di halaman ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($daftarTransaksi->hasPages())
                <div class="px-3 pt-3">
                    {{ $daftarTransaksi->links() }}
                </div>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('formPeriode');
            var grupInput = form.querySelectorAll('[data-untuk]');

            function aturInput() {
                var terpilih = form.querySelector('input[name="periode"]:checked');
                var periode = terpilih ? terpilih.value : 'hari';

                grupInput.forEach(function (grup) {
                    var tampil = grup.dataset.untuk.split(' ').indexOf(periode) !== -1;
                    grup.classList.toggle('d-none', ! tampil);
                    grup.querySelectorAll('input, select').forEach(function (el) {
                        el.disabled = ! tampil;
                    });
                });
            }

            form.querySelectorAll('input[name="periode"]').forEach(function (el) {
                el.addEventListener('change', aturInput);
            });

            aturInput();
        })();
    </script>
@endpush
