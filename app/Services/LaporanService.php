<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class LaporanService
{
    public const PERIODE = ['hari', 'minggu', 'bulan'];

    public const NAMA_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function laporan(string $periode, Carbon $acuan, ?int $perHalaman = null): array
    {
        [$mulai, $selesai] = $this->rentang($periode, $acuan);

        return [
            'periode' => $periode,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'label' => $this->label($periode, $mulai, $selesai),
            'ringkasan' => $this->ringkasan($mulai, $selesai),
            'per_tanggal' => $this->rekapPerTanggal($mulai, $selesai),
            'per_menu' => $this->rekapPerMenu($mulai, $selesai),
            'transaksi' => $this->daftarTransaksi($mulai, $selesai, $perHalaman),
        ];
    }

    public function dashboard(Carbon $sekarang): array
    {
        [$awalHari, $akhirHari] = $this->rentang('hari', $sekarang);
        [$awalBulan, $akhirBulan] = $this->rentang('bulan', $sekarang);

        return [
            'hari_ini' => $this->ringkasan($awalHari, $akhirHari),
            'bulan_ini' => $this->ringkasan($awalBulan, $akhirBulan),
            'tujuh_hari' => $this->rekapPerTanggal($awalHari->copy()->subDays(6), $akhirHari),
            'menu_terlaris' => $this->rekapPerMenu($awalBulan, $akhirBulan, 5),
            'label_bulan' => $this->label('bulan', $awalBulan, $akhirBulan),
        ];
    }

    public function rentang(string $periode, Carbon $acuan): array
    {
        return match ($periode) {
            'hari' => [$acuan->copy()->startOfDay(), $acuan->copy()->endOfDay()],
            'minggu' => [$acuan->copy()->startOfWeek(Carbon::MONDAY), $acuan->copy()->endOfWeek(Carbon::SUNDAY)],
            'bulan' => [$acuan->copy()->startOfMonth(), $acuan->copy()->endOfMonth()],
            default => throw new InvalidArgumentException('Periode tidak valid'),
        };
    }

    public function ringkasan(Carbon $mulai, Carbon $selesai): array
    {
        $hasil = Transaksi::query()
            ->whereBetween('tanggal', $this->antara($mulai, $selesai))
            ->toBase()
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('COALESCE(SUM(total), 0) as total_pendapatan')
            ->selectRaw('COALESCE(SUM(diskon), 0) as total_diskon')
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_bayar = 'tunai' THEN total ELSE 0 END), 0) as pendapatan_tunai")
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_bayar = 'qris' THEN total ELSE 0 END), 0) as pendapatan_qris")
            ->first();

        return [
            'jumlah_transaksi' => (int) $hasil->jumlah_transaksi,
            'total_pendapatan' => (int) $hasil->total_pendapatan,
            'total_diskon' => (int) $hasil->total_diskon,
            'pendapatan_tunai' => (int) $hasil->pendapatan_tunai,
            'pendapatan_qris' => (int) $hasil->pendapatan_qris,
        ];
    }

    public function rekapPerTanggal(Carbon $mulai, Carbon $selesai): Collection
    {
        $data = Transaksi::query()
            ->whereBetween('tanggal', $this->antara($mulai, $selesai))
            ->toBase()
            ->selectRaw('DATE(tanggal) as tgl')
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('COALESCE(SUM(total), 0) as pendapatan')
            ->groupByRaw('DATE(tanggal)')
            ->get()
            ->keyBy(fn ($baris) => (string) $baris->tgl);

        return collect(CarbonPeriod::create($mulai->copy()->startOfDay(), '1 day', $selesai->copy()->startOfDay()))
            ->map(function (CarbonInterface $hari) use ($data) {
                $baris = $data->get($hari->toDateString());

                return [
                    'tanggal' => Carbon::instance($hari),
                    'jumlah_transaksi' => (int) ($baris->jumlah_transaksi ?? 0),
                    'pendapatan' => (int) ($baris->pendapatan ?? 0),
                ];
            })
            ->values();
    }

    public function rekapPerMenu(Carbon $mulai, Carbon $selesai, ?int $limit = null): Collection
    {
        $query = DetailTransaksi::query()
            ->toBase()
            ->join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id')
            ->join('menu', 'menu.id_menu', '=', 'detail_transaksi.menu_id')
            ->join('kategori_menu', 'kategori_menu.id_kategori', '=', 'menu.id_kategori')
            ->whereBetween('transaksi.tanggal', $this->antara($mulai, $selesai))
            ->select('menu.id_menu', 'menu.nama_menu', 'kategori_menu.nama_kategori')
            ->selectRaw('SUM(detail_transaksi.jumlah) as jumlah_terjual')
            ->selectRaw('SUM(detail_transaksi.jumlah * detail_transaksi.harga_saat_transaksi) as penjualan_kotor')
            ->groupBy('menu.id_menu', 'menu.nama_menu', 'kategori_menu.nama_kategori')
            ->orderByDesc('jumlah_terjual')
            ->orderByDesc('penjualan_kotor')
            ->orderBy('menu.nama_menu');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()->map(fn ($baris) => [
            'id_menu' => (int) $baris->id_menu,
            'nama_menu' => $baris->nama_menu,
            'nama_kategori' => $baris->nama_kategori,
            'jumlah_terjual' => (int) $baris->jumlah_terjual,
            'penjualan_kotor' => (int) $baris->penjualan_kotor,
        ]);
    }

    public function daftarTransaksi(Carbon $mulai, Carbon $selesai, ?int $perHalaman = null): Collection|LengthAwarePaginator
    {
        $query = Transaksi::with('kasir:id,nama_lengkap')
            ->whereBetween('tanggal', $this->antara($mulai, $selesai))
            ->orderBy('tanggal')
            ->orderBy('id');

        if ($perHalaman !== null) {
            return $query->paginate($perHalaman)->withQueryString();
        }

        return $query->get();
    }

    public function label(string $periode, Carbon $mulai, Carbon $selesai): string
    {
        if ($periode === 'bulan') {
            return self::NAMA_BULAN[$mulai->month].' '.$mulai->year;
        }

        if ($periode === 'hari') {
            return $this->formatTanggal($mulai);
        }

        if ($mulai->year !== $selesai->year) {
            return $this->formatTanggal($mulai).' – '.$this->formatTanggal($selesai);
        }

        if ($mulai->month !== $selesai->month) {
            return $mulai->day.' '.self::NAMA_BULAN[$mulai->month].' – '.$this->formatTanggal($selesai);
        }

        return $mulai->day.' – '.$this->formatTanggal($selesai);
    }

    public function formatTanggal(CarbonInterface $tanggal): string
    {
        return $tanggal->day.' '.self::NAMA_BULAN[$tanggal->month].' '.$tanggal->year;
    }

    private function antara(Carbon $mulai, Carbon $selesai): array
    {
        return [$mulai->toDateTimeString(), $selesai->toDateTimeString()];
    }
}
