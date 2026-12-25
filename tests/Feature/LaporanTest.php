<?php

namespace Tests\Feature;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kasir;

    private Menu $kopi;

    private Menu $teh;

    private Menu $roti;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-20 12:00:00'));

        $this->admin = User::factory()->admin()->create(['nama_lengkap' => 'Admin Utama']);
        $this->kasir = User::factory()->kasir()->create(['nama_lengkap' => 'Kasir Pagi']);
        $this->kopi = Menu::factory()->create(['nama_menu' => 'Es Kopi Aren', 'harga' => 20000]);
        $this->teh = Menu::factory()->create(['nama_menu' => 'Teh Tarik', 'harga' => 5000]);
        $this->roti = Menu::factory()->create(['nama_menu' => 'Roti Bakar', 'harga' => 12000]);
    }

    private function buatTransaksi(string $tanggal, int $total, string $metode = 'tunai', int $diskon = 0, ?int $bayarTunai = null, ?User $kasir = null): Transaksi
    {
        return Transaksi::factory()->create([
            'kasir_id' => ($kasir ?? $this->kasir)->id,
            'tanggal' => Carbon::parse($tanggal),
            'metode_bayar' => $metode,
            'total' => $total,
            'diskon' => $diskon,
            'bayar_tunai' => $metode === 'tunai' ? ($bayarTunai ?? $total) : 0,
            'bayar_qris' => $metode === 'qris' ? $total : 0,
        ]);
    }

    private function buatDetail(Transaksi $transaksi, Menu $menu, int $jumlah, int $harga): void
    {
        DetailTransaksi::factory()->create([
            'transaksi_id' => $transaksi->id,
            'menu_id' => $menu->id_menu,
            'jumlah' => $jumlah,
            'harga_saat_transaksi' => $harga,
        ]);
    }

    private function laporan(array $parameter = []): TestResponse
    {
        return $this->actingAs($this->admin)->get(route('laporan.index', $parameter));
    }

    private function cetak(array $parameter = []): TestResponse
    {
        return $this->actingAs($this->admin)->get(route('laporan.cetak', $parameter));
    }

    private function rekapTanggal(Collection $perTanggal): array
    {
        return $perTanggal->map(fn ($item) => [
            $item['tanggal']->toDateString(),
            $item['jumlah_transaksi'],
            $item['pendapatan'],
        ])->all();
    }

    private function hitungQuery(callable $aksi): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $aksi();

        $jumlah = count(DB::getQueryLog());
        DB::disableQueryLog();
        DB::flushQueryLog();

        return $jumlah;
    }

    public function test_admin_dapat_membuka_laporan_dan_cetak_laporan(): void
    {
        $response = $this->laporan();

        $response->assertOk()
            ->assertSee('Laporan Penjualan')
            ->assertSee('Ekspor PDF')
            ->assertSee('20 Desember 2026');
        $this->assertSame('hari', $response->viewData('periode'));

        $this->cetak()
            ->assertOk()
            ->assertSee('Laporan Penjualan')
            ->assertSee('Street Coffee Tambak Boyo')
            ->assertSee('20 Desember 2026')
            ->assertSee('Dicetak oleh')
            ->assertSee('Admin Utama')
            ->assertSee('20 Desember 2026, 12:00 WIB')
            ->assertSee('Cetak / Simpan PDF');

        $this->actingAs($this->admin)->get('/transaksi')->assertSee(route('laporan.index'));
    }

    public function test_kasir_mendapat_403_pada_laporan_dan_cetak(): void
    {
        $this->actingAs($this->kasir)->get('/laporan')->assertForbidden();
        $this->actingAs($this->kasir)->get('/laporan/cetak')->assertForbidden();
        $this->actingAs($this->kasir)->get('/transaksi')->assertOk()->assertDontSee(route('laporan.index'));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/laporan')->assertRedirect('/login');
        $this->get('/laporan/cetak')->assertRedirect('/login');
    }

    public function test_laporan_harian_hanya_menghitung_transaksi_pada_tanggal_itu(): void
    {
        $this->buatTransaksi('2026-12-17 00:00:00', 50000, 'tunai', 5000, 100000);
        $this->buatTransaksi('2026-12-17 12:30:00', 30000);
        $this->buatTransaksi('2026-12-17 23:59:59', 40000, 'qris', 2000);
        $this->buatTransaksi('2026-12-16 23:59:59', 99000);
        $this->buatTransaksi('2026-12-18 00:00:00', 77000, 'qris');

        $response = $this->laporan(['periode' => 'hari', 'tanggal' => '2026-12-17']);

        $response->assertOk();
        $laporan = $response->viewData('laporan');

        $this->assertSame([
            'jumlah_transaksi' => 3,
            'total_pendapatan' => 120000,
            'total_diskon' => 7000,
            'pendapatan_tunai' => 80000,
            'pendapatan_qris' => 40000,
        ], $laporan['ringkasan']);
        $this->assertSame([['2026-12-17', 3, 120000]], $this->rekapTanggal($laporan['per_tanggal']));
        $this->assertSame('17 Desember 2026', $laporan['label']);
        $this->assertSame(3, $laporan['transaksi']->total());

        $response->assertSee('Rp 120.000')
            ->assertSee('Rp 7.000')
            ->assertSee('Rp 80.000')
            ->assertSee('Rp 40.000')
            ->assertDontSee('Rp 99.000')
            ->assertDontSee('Rp 77.000');
    }

    public function test_laporan_mingguan_menghitung_senin_sampai_minggu(): void
    {
        $this->buatTransaksi('2026-12-14 00:00:00', 10000);
        $this->buatTransaksi('2026-12-17 09:00:00', 30000, 'qris');
        $this->buatTransaksi('2026-12-20 23:59:59', 20000);
        $this->buatTransaksi('2026-12-13 23:59:59', 99000);
        $this->buatTransaksi('2026-12-21 00:00:00', 88000);

        $response = $this->laporan(['periode' => 'minggu', 'tanggal' => '2026-12-17']);

        $response->assertOk();
        $laporan = $response->viewData('laporan');

        $this->assertSame('2026-12-14 00:00:00', $laporan['mulai']->toDateTimeString());
        $this->assertSame('2026-12-20 23:59:59', $laporan['selesai']->toDateTimeString());
        $this->assertSame('14 – 20 Desember 2026', $laporan['label']);
        $this->assertSame(3, $laporan['ringkasan']['jumlah_transaksi']);
        $this->assertSame(60000, $laporan['ringkasan']['total_pendapatan']);
        $this->assertSame(30000, $laporan['ringkasan']['pendapatan_tunai']);
        $this->assertSame(30000, $laporan['ringkasan']['pendapatan_qris']);
        $this->assertSame([
            ['2026-12-14', 1, 10000],
            ['2026-12-15', 0, 0],
            ['2026-12-16', 0, 0],
            ['2026-12-17', 1, 30000],
            ['2026-12-18', 0, 0],
            ['2026-12-19', 0, 0],
            ['2026-12-20', 1, 20000],
        ], $this->rekapTanggal($laporan['per_tanggal']));

        $response->assertSee('14 – 20 Desember 2026')->assertSee('Rp 60.000');

        foreach (['2026-12-14', '2026-12-20'] as $tanggal) {
            $lain = $this->laporan(['periode' => 'minggu', 'tanggal' => $tanggal])->viewData('laporan');
            $this->assertSame('2026-12-14 00:00:00', $lain['mulai']->toDateTimeString());
            $this->assertSame(60000, $lain['ringkasan']['total_pendapatan']);
        }
    }

    public function test_laporan_bulanan_tidak_memasukkan_bulan_lain(): void
    {
        $this->buatTransaksi('2026-12-01 00:00:00', 15000);
        $this->buatTransaksi('2026-12-15 10:00:00', 10000, 'qris');
        $this->buatTransaksi('2026-12-31 23:59:59', 25000);
        $this->buatTransaksi('2026-11-30 23:59:59', 70000);
        $this->buatTransaksi('2027-01-01 00:00:00', 80000);

        $response = $this->laporan(['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2026]);

        $response->assertOk();
        $laporan = $response->viewData('laporan');

        $this->assertSame('Desember 2026', $laporan['label']);
        $this->assertSame([
            'jumlah_transaksi' => 3,
            'total_pendapatan' => 50000,
            'total_diskon' => 0,
            'pendapatan_tunai' => 40000,
            'pendapatan_qris' => 10000,
        ], $laporan['ringkasan']);

        $rekap = $this->rekapTanggal($laporan['per_tanggal']);
        $this->assertCount(31, $rekap);
        $this->assertSame(['2026-12-01', 1, 15000], $rekap[0]);
        $this->assertSame(['2026-12-15', 1, 10000], $rekap[14]);
        $this->assertSame(['2026-12-31', 1, 25000], $rekap[30]);
        $this->assertSame(50000, array_sum(array_column($rekap, 2)));

        $response->assertSee('Desember 2026')->assertSee('Rp 50.000')->assertDontSee('Rp 70.000')->assertDontSee('Rp 80.000');
    }

    public function test_rekap_per_menu_memakai_harga_saat_transaksi_dan_urut_terbanyak(): void
    {
        $pertama = $this->buatTransaksi('2026-12-17 09:00:00', 65000);
        $this->buatDetail($pertama, $this->kopi, 3, 15000);
        $this->buatDetail($pertama, $this->teh, 4, 5000);

        $kedua = $this->buatTransaksi('2026-12-17 15:00:00', 75000, 'qris');
        $this->buatDetail($kedua, $this->kopi, 2, 18000);
        $this->buatDetail($kedua, $this->roti, 2, 12000);
        $this->buatDetail($kedua, $this->teh, 3, 5000);

        $luar = $this->buatTransaksi('2026-12-16 10:00:00', 120000);
        $this->buatDetail($luar, $this->roti, 10, 12000);

        $this->kopi->update(['harga' => 25000]);
        $this->roti->update(['harga' => 30000]);

        $response = $this->laporan(['periode' => 'hari', 'tanggal' => '2026-12-17']);

        $response->assertOk();
        $perMenu = $response->viewData('laporan')['per_menu'];

        $this->assertSame([
            ['Teh Tarik', 7, 35000],
            ['Es Kopi Aren', 5, 81000],
            ['Roti Bakar', 2, 24000],
        ], $perMenu->map(fn ($item) => [$item['nama_menu'], $item['jumlah_terjual'], $item['penjualan_kotor']])->all());

        $this->assertSame($this->kopi->id_menu, $perMenu[1]['id_menu']);
        $this->assertSame($this->kopi->kategori->nama_kategori, $perMenu[1]['nama_kategori']);

        $response->assertSeeInOrder(['Teh Tarik', 'Es Kopi Aren', 'Roti Bakar'])
            ->assertSee('Penjualan Kotor')
            ->assertSee('Rp 81.000')
            ->assertSee('Penjualan kotor belum dikurangi diskon transaksi.');
    }

    public function test_periode_tanpa_transaksi_menampilkan_nol_dan_pesan_kosong(): void
    {
        $this->buatTransaksi('2026-12-11 10:00:00', 45000);

        $response = $this->laporan(['periode' => 'hari', 'tanggal' => '2026-12-10']);

        $response->assertOk()->assertSee('Belum ada data transaksi untuk periode ini');
        $laporan = $response->viewData('laporan');

        $this->assertSame([
            'jumlah_transaksi' => 0,
            'total_pendapatan' => 0,
            'total_diskon' => 0,
            'pendapatan_tunai' => 0,
            'pendapatan_qris' => 0,
        ], $laporan['ringkasan']);
        $this->assertSame([['2026-12-10', 0, 0]], $this->rekapTanggal($laporan['per_tanggal']));
        $this->assertCount(0, $laporan['per_menu']);
        $this->assertSame(0, $laporan['transaksi']->total());
        $response->assertSee('Rp 0');

        $this->cetak(['periode' => 'hari', 'tanggal' => '2026-12-10'])
            ->assertOk()
            ->assertSee('Belum ada data transaksi untuk periode ini')
            ->assertSee('Rp 0');
    }

    public function test_periode_dan_tanggal_tidak_valid_ditolak(): void
    {
        $kasus = [
            [['periode' => 'tahun'], 'periode', 'Periode tidak valid'],
            [['periode' => 'hari', 'tanggal' => '2026-13-01'], 'tanggal', 'Format tanggal tidak valid'],
            [['periode' => 'hari', 'tanggal' => '17-12-2026'], 'tanggal', 'Format tanggal tidak valid'],
            [['periode' => 'hari', 'tanggal' => '2026-12-21'], 'tanggal', 'Tanggal tidak boleh melebihi hari ini'],
            [['periode' => 'bulan', 'bulan' => 13, 'tahun' => 2026], 'bulan', 'Bulan tidak valid'],
            [['periode' => 'bulan', 'bulan' => 'abc', 'tahun' => 2026], 'bulan', 'Bulan tidak valid'],
            [['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2019], 'tahun', 'Tahun harus antara 2020 sampai 2026'],
            [['periode' => 'bulan', 'bulan' => 1, 'tahun' => 2027], 'tahun', 'Tahun harus antara 2020 sampai 2026'],
        ];

        foreach ($kasus as [$parameter, $kolom, $pesan]) {
            $this->laporan($parameter)
                ->assertRedirect(route('laporan.index'))
                ->assertSessionHasErrors([$kolom => $pesan]);
        }

        $this->cetak(['periode' => 'tahun'])
            ->assertRedirect(route('laporan.index'))
            ->assertSessionHasErrors(['periode' => 'Periode tidak valid']);

        $this->actingAs($this->admin)
            ->followingRedirects()
            ->get(route('laporan.index', ['periode' => 'tahun']))
            ->assertOk()
            ->assertSee('Periode tidak valid');
    }

    public function test_bulan_yang_belum_datang_ditolak(): void
    {
        $this->travelTo(Carbon::parse('2026-06-15 10:00:00'));

        $this->laporan(['periode' => 'bulan', 'bulan' => 7, 'tahun' => 2026])
            ->assertRedirect(route('laporan.index'))
            ->assertSessionHasErrors(['bulan' => 'Bulan tidak boleh melebihi bulan ini']);

        $this->laporan(['periode' => 'bulan', 'bulan' => 6, 'tahun' => 2026])->assertOk();
        $this->laporan(['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2025])->assertOk();
    }

    public function test_halaman_cetak_menampilkan_angka_yang_sama_dengan_laporan(): void
    {
        $pertama = $this->buatTransaksi('2026-12-17 08:15:00', 46000, 'tunai', 4000, 50000);
        $this->buatDetail($pertama, $this->kopi, 2, 20000);
        $this->buatDetail($pertama, $this->teh, 2, 5000);

        $kedua = $this->buatTransaksi('2026-12-17 16:40:00', 24000, 'qris');
        $this->buatDetail($kedua, $this->roti, 2, 12000);

        $ketiga = $this->buatTransaksi('2026-12-15 11:00:00', 25000);
        $this->buatDetail($ketiga, $this->teh, 5, 5000);

        foreach ([['periode' => 'hari', 'tanggal' => '2026-12-17'], ['periode' => 'minggu', 'tanggal' => '2026-12-17']] as $parameter) {
            $layar = $this->laporan($parameter);
            $kertas = $this->cetak($parameter);

            $layar->assertOk()->assertSee(route('laporan.cetak', $parameter));
            $kertas->assertOk();

            $laporan = $layar->viewData('laporan');

            $this->assertSame($laporan['label'], $kertas->viewData('label'));
            $this->assertSame($laporan['ringkasan'], $kertas->viewData('ringkasan'));
            $this->assertSame($this->rekapTanggal($laporan['per_tanggal']), $this->rekapTanggal($kertas->viewData('perTanggal')));
            $this->assertSame($laporan['per_menu']->all(), $kertas->viewData('perMenu')->all());

            $totalPendapatan = 'Rp '.number_format($laporan['ringkasan']['total_pendapatan'], 0, ',', '.');
            $layar->assertSee($totalPendapatan);
            $kertas->assertSee($totalPendapatan);
        }

        $layarHarian = $this->laporan(['periode' => 'hari', 'tanggal' => '2026-12-17']);
        $kertasHarian = $this->cetak(['periode' => 'hari', 'tanggal' => '2026-12-17']);

        $this->assertSame(70000, $kertasHarian->viewData('ringkasan')['total_pendapatan']);
        $this->assertSame(
            $layarHarian->viewData('laporan')['transaksi']->getCollection()->pluck('id')->all(),
            $kertasHarian->viewData('daftarTransaksi')->pluck('id')->all()
        );
        $kertasHarian->assertSee(sprintf('TRX-%06d', $pertama->id))
            ->assertSee(sprintf('TRX-%06d', $kedua->id))
            ->assertDontSee(sprintf('TRX-%06d', $ketiga->id))
            ->assertDontSee('Daftar transaksi per nota tersedia pada laporan harian.');

        $kertasMingguan = $this->cetak(['periode' => 'minggu', 'tanggal' => '2026-12-17']);

        $this->assertSame(95000, $kertasMingguan->viewData('ringkasan')['total_pendapatan']);
        $this->assertNull($kertasMingguan->viewData('daftarTransaksi'));
        $kertasMingguan->assertSee('Daftar transaksi per nota tersedia pada laporan harian.')
            ->assertDontSee(sprintf('TRX-%06d', $pertama->id))
            ->assertDontSee(sprintf('TRX-%06d', $ketiga->id));

        $kertasBulanan = $this->cetak(['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2026]);

        $this->assertSame(
            $this->laporan(['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2026])->viewData('laporan')['ringkasan'],
            $kertasBulanan->viewData('ringkasan')
        );
        $kertasBulanan->assertSee('Daftar transaksi per nota tersedia pada laporan harian.');
    }

    public function test_daftar_transaksi_dipaginasi_dan_periode_terbawa(): void
    {
        $transaksi = collect(range(0, 24))->map(
            fn ($urutan) => $this->buatTransaksi(Carbon::parse('2026-12-15 08:00:00')->addMinutes($urutan * 10)->toDateTimeString(), 10000)
        );

        $parameter = ['periode' => 'minggu', 'tanggal' => '2026-12-17'];

        $halamanPertama = $this->laporan($parameter);
        $daftar = $halamanPertama->viewData('laporan')['transaksi'];

        $this->assertSame(25, $daftar->total());
        $this->assertSame(20, $daftar->perPage());
        $this->assertCount(20, $daftar->items());
        $this->assertSame(2, $daftar->lastPage());
        $this->assertStringContainsString('periode=minggu', $daftar->nextPageUrl());
        $this->assertStringContainsString('tanggal=2026-12-17', $daftar->nextPageUrl());
        $this->assertStringContainsString('page=2', $daftar->nextPageUrl());
        $this->assertSame(250000, $halamanPertama->viewData('laporan')['ringkasan']['total_pendapatan']);

        $halamanPertama->assertSee('page-link', false)
            ->assertSee(sprintf('TRX-%06d', $transaksi[0]->id))
            ->assertDontSee(sprintf('TRX-%06d', $transaksi[20]->id));

        $halamanKedua = $this->laporan($parameter + ['page' => 2]);
        $daftarKedua = $halamanKedua->viewData('laporan')['transaksi'];

        $this->assertCount(5, $daftarKedua->items());
        $this->assertSame(21, $daftarKedua->firstItem());
        $halamanKedua->assertSee(sprintf('TRX-%06d', $transaksi[20]->id))
            ->assertSee(sprintf('TRX-%06d', $transaksi[24]->id))
            ->assertDontSee(sprintf('TRX-%06d', $transaksi[0]->id));
    }

    public function test_jumlah_query_laporan_tidak_bertambah_sesuai_jumlah_transaksi(): void
    {
        $daftarKasir = User::factory()->kasir()->count(5)->create();
        $daftarMenu = [$this->kopi, $this->teh, $this->roti];

        $buat = function (int $dari, int $sampai) use ($daftarKasir, $daftarMenu) {
            foreach (range($dari, $sampai) as $urutan) {
                $transaksi = $this->buatTransaksi(
                    Carbon::parse('2026-12-17 07:00:00')->addMinutes($urutan * 4)->toDateTimeString(),
                    25000,
                    $urutan % 2 === 0 ? 'tunai' : 'qris',
                    0,
                    null,
                    $daftarKasir[$urutan % 5]
                );
                $this->buatDetail($transaksi, $daftarMenu[$urutan % 3], 1, 15000);
                $this->buatDetail($transaksi, $daftarMenu[($urutan + 1) % 3], 2, 5000);
            }
        };

        $halaman = [
            fn () => $this->laporan(['periode' => 'minggu', 'tanggal' => '2026-12-17'])->assertOk(),
            fn () => $this->laporan(['periode' => 'bulan', 'bulan' => 12, 'tahun' => 2026])->assertOk(),
            fn () => $this->cetak(['periode' => 'hari', 'tanggal' => '2026-12-17'])->assertOk(),
        ];

        $buat(0, 9);
        $querySedikit = array_map(fn ($aksi) => $this->hitungQuery($aksi), $halaman);

        $buat(10, 199);
        $queryBanyak = array_map(fn ($aksi) => $this->hitungQuery($aksi), $halaman);

        $this->assertSame(200, Transaksi::count());
        $this->assertSame($querySedikit, $queryBanyak);

        foreach ($queryBanyak as $jumlah) {
            $this->assertLessThanOrEqual(10, $jumlah);
        }

        $laporan = $this->laporan(['periode' => 'hari', 'tanggal' => '2026-12-17'])->viewData('laporan');
        $this->assertSame(200, $laporan['ringkasan']['jumlah_transaksi']);
        $this->assertSame(5000000, $laporan['ringkasan']['total_pendapatan']);
        $this->assertSame(200, $this->cetak(['periode' => 'hari', 'tanggal' => '2026-12-17'])->viewData('daftarTransaksi')->count());
    }
}
