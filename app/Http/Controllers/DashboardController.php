<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LaporanService $laporanService): View
    {
        $sekarang = now();
        $dashboard = $laporanService->dashboard($sekarang);

        $grafikPendapatan = $dashboard['tujuh_hari']->map(fn ($item) => [
            'label' => $item['tanggal']->format('d/m'),
            'judul' => $laporanService->formatTanggal($item['tanggal']),
            'pendapatan' => $item['pendapatan'],
        ])->values();

        $grafikMenu = $dashboard['menu_terlaris']->map(fn ($item) => [
            'nama_menu' => $item['nama_menu'],
            'jumlah_terjual' => $item['jumlah_terjual'],
            'penjualan_kotor' => $item['penjualan_kotor'],
        ])->values();

        return view('dashboard.index', [
            'hariIni' => $dashboard['hari_ini'],
            'bulanIni' => $dashboard['bulan_ini'],
            'labelBulan' => $dashboard['label_bulan'],
            'labelHariIni' => $laporanService->formatTanggal($sekarang),
            'grafikPendapatan' => $grafikPendapatan,
            'grafikMenu' => $grafikMenu,
            'adaPendapatan' => $dashboard['tujuh_hari']->sum('jumlah_transaksi') > 0,
        ]);
    }
}
