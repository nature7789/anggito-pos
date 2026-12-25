@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $kartu = [
            ['label' => 'Pendapatan Hari Ini', 'nilai' => 'Rp '.number_format($hariIni['total_pendapatan'], 0, ',', '.'), 'ikon' => 'bi-wallet2'],
            ['label' => 'Transaksi Hari Ini', 'nilai' => number_format($hariIni['jumlah_transaksi'], 0, ',', '.'), 'ikon' => 'bi-receipt'],
            ['label' => 'Pendapatan Bulan Ini', 'nilai' => 'Rp '.number_format($bulanIni['total_pendapatan'], 0, ',', '.'), 'ikon' => 'bi-calendar3'],
            ['label' => 'Transaksi Bulan Ini', 'nilai' => number_format($bulanIni['jumlah_transaksi'], 0, ',', '.'), 'ikon' => 'bi-receipt-cutoff'],
        ];
    @endphp

    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Dashboard</h1>
        <div class="text-body-secondary">{{ $labelHariIni }}</div>
    </div>

    <div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
        @foreach ($kartu as $item)
            <div class="col">
                <div class="card-panel h-100 p-3">
                    <div class="d-flex align-items-center gap-2 text-body-secondary mb-1">
                        <i class="bi {{ $item['ikon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </div>
                    <div class="fs-4 fw-bold text-break">{{ $item['nilai'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="card-panel h-100 p-3">
                <h2 class="h5 fw-bold mb-3">Pendapatan 7 Hari Terakhir</h2>
                @if ($adaPendapatan)
                    <div class="position-relative" style="height: 300px">
                        <canvas id="grafikPendapatan" role="img" aria-label="Grafik garis pendapatan 7 hari terakhir"></canvas>
                    </div>
                @else
                    <div class="text-center text-body-secondary py-5">
                        <i class="bi bi-graph-up fs-2 d-block mb-2"></i>
                        Belum ada transaksi dalam 7 hari terakhir
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="card-panel h-100 p-3">
                <h2 class="h5 fw-bold mb-1">5 Menu Terlaris</h2>
                <div class="text-body-secondary mb-3">{{ $labelBulan }}</div>
                @if ($grafikMenu->isNotEmpty())
                    <div class="position-relative" style="height: 300px">
                        <canvas id="grafikMenu" role="img" aria-label="Grafik batang 5 menu terlaris bulan ini"></canvas>
                    </div>
                @else
                    <div class="text-center text-body-secondary py-5">
                        <i class="bi bi-bar-chart fs-2 d-block mb-2"></i>
                        Belum ada menu terjual bulan ini
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            var dataPendapatan = @json($grafikPendapatan);
            var dataMenu = @json($grafikMenu);
            var angka = new Intl.NumberFormat('id-ID');
            var biru = '#4169E1';
            var garisGrid = '#F2F2F2';
            var teksSekunder = 'rgba(0, 0, 0, 0.65)';

            function rupiah(nilai) {
                return 'Rp ' + angka.format(nilai);
            }

            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.font.size = 14;
            Chart.defaults.color = teksSekunder;

            var tooltipDasar = {
                backgroundColor: '#FFFFFF',
                titleColor: '#000000',
                bodyColor: '#000000',
                borderColor: garisGrid,
                borderWidth: 1,
                padding: 10,
                displayColors: false
            };

            var kanvasPendapatan = document.getElementById('grafikPendapatan');
            if (kanvasPendapatan) {
                new Chart(kanvasPendapatan, {
                    type: 'line',
                    data: {
                        labels: dataPendapatan.map(function (item) { return item.label; }),
                        datasets: [{
                            label: 'Pendapatan',
                            data: dataPendapatan.map(function (item) { return item.pendapatan; }),
                            borderColor: biru,
                            backgroundColor: 'rgba(65, 105, 225, 0.1)',
                            fill: true,
                            borderWidth: 2,
                            tension: 0.25,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: biru,
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: Object.assign({}, tooltipDasar, {
                                callbacks: {
                                    title: function (items) { return dataPendapatan[items[0].dataIndex].judul; },
                                    label: function (konteks) { return rupiah(konteks.parsed.y); }
                                }
                            })
                        },
                        scales: {
                            x: {
                                grid: { display: false }
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: garisGrid },
                                ticks: { callback: function (nilai) { return rupiah(nilai); } }
                            }
                        }
                    }
                });
            }

            var kanvasMenu = document.getElementById('grafikMenu');
            if (kanvasMenu) {
                new Chart(kanvasMenu, {
                    type: 'bar',
                    data: {
                        labels: dataMenu.map(function (item) { return item.nama_menu; }),
                        datasets: [{
                            label: 'Terjual',
                            data: dataMenu.map(function (item) { return item.jumlah_terjual; }),
                            backgroundColor: biru,
                            hoverBackgroundColor: '#3457C8',
                            borderRadius: 4,
                            maxBarThickness: 32
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: Object.assign({}, tooltipDasar, {
                                callbacks: {
                                    label: function (konteks) {
                                        var item = dataMenu[konteks.dataIndex];
                                        return [angka.format(item.jumlah_terjual) + ' terjual', rupiah(item.penjualan_kotor)];
                                    }
                                }
                            })
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: garisGrid },
                                ticks: { precision: 0, callback: function (nilai) { return angka.format(nilai); } }
                            },
                            y: {
                                grid: { display: false },
                                ticks: { color: '#000000' }
                            }
                        }
                    }
                });
            }
        })();
    </script>
@endpush
