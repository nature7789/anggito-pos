<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan – {{ $label }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    @php
        $rupiah = fn ($nilai) => 'Rp '.number_format($nilai, 0, ',', '.');
        $angka = fn ($nilai) => number_format($nilai, 0, ',', '.');
        $namaPeriode = ['hari' => 'Harian', 'minggu' => 'Mingguan', 'bulan' => 'Bulanan'][$periode];
    @endphp

    <div class="d-flex justify-content-center gap-2 py-3 d-print-none">
        <button type="button" class="btn btn-primary" id="tombolCetak">
            <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
        </button>
    </div>

    <div class="laporan-cetak container bg-white border rounded-3 p-4 mb-4" style="max-width: 210mm">
        <header class="border-bottom pb-3 mb-3">
            <h1 class="h3 fw-bold mb-1">Laporan Penjualan</h1>
            <div class="fs-5">Street Coffee Tambak Boyo</div>
            <table class="table table-sm table-borderless w-auto mb-0 mt-2">
                <tbody>
                    <tr>
                        <td class="ps-0 pe-3 text-body-secondary">Periode</td>
                        <td class="fw-semibold">{{ $namaPeriode }} · {{ $label }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 pe-3 text-body-secondary">Dicetak</td>
                        <td>{{ $dicetakPada }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 pe-3 text-body-secondary">Dicetak oleh</td>
                        <td>{{ $dicetakOleh }}</td>
                    </tr>
                </tbody>
            </table>
        </header>

        <section class="mb-4">
            <h2 class="h5 fw-bold mb-2">Ringkasan</h2>
            <table class="table table-sm table-bordered mb-0">
                <tbody>
                    <tr>
                        <th class="w-50 fw-normal">Jumlah Transaksi</th>
                        <td class="text-end fw-semibold">{{ $angka($ringkasan['jumlah_transaksi']) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-normal">Total Pendapatan</th>
                        <td class="text-end fw-semibold">{{ $rupiah($ringkasan['total_pendapatan']) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-normal">Total Diskon</th>
                        <td class="text-end">{{ $rupiah($ringkasan['total_diskon']) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-normal">Pendapatan Tunai</th>
                        <td class="text-end">{{ $rupiah($ringkasan['pendapatan_tunai']) }}</td>
                    </tr>
                    <tr>
                        <th class="fw-normal">Pendapatan QRIS</th>
                        <td class="text-end">{{ $rupiah($ringkasan['pendapatan_qris']) }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        @if ($ringkasan['jumlah_transaksi'] === 0)
            <p class="text-center text-body-secondary border rounded-3 py-4 mb-0">Belum ada data transaksi untuk periode ini</p>
        @else
            <section class="mb-4">
                <h2 class="h5 fw-bold mb-2">Rekap per Tanggal</h2>
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-end">Transaksi</th>
                            <th class="text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perTanggal as $item)
                            <tr>
                                <td>{{ $item['tanggal']->format('d/m/Y') }}</td>
                                <td class="text-end">{{ $angka($item['jumlah_transaksi']) }}</td>
                                <td class="text-end text-nowrap">{{ $rupiah($item['pendapatan']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total</td>
                            <td class="text-end">{{ $angka($perTanggal->sum('jumlah_transaksi')) }}</td>
                            <td class="text-end text-nowrap">{{ $rupiah($perTanggal->sum('pendapatan')) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </section>

            <section class="mb-4">
                <h2 class="h5 fw-bold mb-2">Rekap per Menu</h2>
                <table class="table table-sm table-bordered mb-1">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th class="text-end">Terjual</th>
                            <th class="text-end">Penjualan Kotor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perMenu as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item['nama_menu'] }}</td>
                                <td>{{ $item['nama_kategori'] }}</td>
                                <td class="text-end">{{ $angka($item['jumlah_terjual']) }}</td>
                                <td class="text-end text-nowrap">{{ $rupiah($item['penjualan_kotor']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3">Total</td>
                            <td class="text-end">{{ $angka($perMenu->sum('jumlah_terjual')) }}</td>
                            <td class="text-end text-nowrap">{{ $rupiah($perMenu->sum('penjualan_kotor')) }}</td>
                        </tr>
                    </tfoot>
                </table>
                <p class="small text-body-secondary mb-0">Penjualan kotor belum dikurangi diskon transaksi.</p>
            </section>

            <section>
                <h2 class="h5 fw-bold mb-2">Daftar Transaksi</h2>
                @if ($daftarTransaksi !== null)
                    <table class="table table-sm table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>No. Transaksi</th>
                                <th>Waktu</th>
                                <th>Kasir</th>
                                <th>Metode</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarTransaksi as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-nowrap">{{ sprintf('TRX-%06d', $item->id) }}</td>
                                    <td class="text-nowrap">{{ $item->tanggal->format('H:i') }}</td>
                                    <td>{{ $item->kasir->nama_lengkap }}</td>
                                    <td>{{ $item->metode_bayar === 'tunai' ? 'Tunai' : 'QRIS' }}</td>
                                    <td class="text-end text-nowrap">{{ $rupiah($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="5">Total</td>
                                <td class="text-end text-nowrap">{{ $rupiah($daftarTransaksi->sum('total')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <p class="text-body-secondary mb-0">Daftar transaksi per nota tersedia pada laporan harian.</p>
                @endif
            </section>
        @endif

        <footer class="border-top text-body-secondary small pt-2 mt-4">Dicetak dari Anggito POS</footer>
    </div>

    <script>
        document.getElementById('tombolCetak').addEventListener('click', function () {
            window.print();
        });
    </script>
</body>
</html>
