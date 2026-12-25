<?php

namespace Tests\Feature;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kasir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-20 12:00:00'));

        $this->admin = User::factory()->admin()->create(['nama_lengkap' => 'Admin Utama']);
        $this->kasir = User::factory()->kasir()->create(['nama_lengkap' => 'Kasir Pagi']);
    }

    private function buatTransaksi(string $tanggal, int $total, string $metode = 'tunai'): Transaksi
    {
        return Transaksi::factory()->create([
            'kasir_id' => $this->kasir->id,
            'tanggal' => Carbon::parse($tanggal),
            'metode_bayar' => $metode,
            'total' => $total,
            'diskon' => 0,
            'bayar_tunai' => $metode === 'tunai' ? $total : 0,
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

    private function dashboard(): TestResponse
    {
        return $this->actingAs($this->admin)->get(route('dashboard'));
    }

    public function test_admin_dapat_membuka_dashboard(): void
    {
        $this->dashboard()
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('20 Desember 2026')
            ->assertSee('Pendapatan 7 Hari Terakhir')
            ->assertSee('5 Menu Terlaris');

        $this->actingAs($this->admin)->get('/transaksi')->assertSee(route('dashboard'));
    }

    public function test_kasir_mendapat_403_dan_tidak_melihat_menu_dashboard(): void
    {
        $this->actingAs($this->kasir)->get('/dashboard')->assertForbidden();
        $this->actingAs($this->kasir)->get('/transaksi')->assertOk()->assertDontSee(route('dashboard'));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_kartu_ringkasan_hari_ini_dan_bulan_ini_benar(): void
    {
        $this->buatTransaksi('2026-12-20 00:00:00', 30000);
        $this->buatTransaksi('2026-12-20 11:00:00', 20000, 'qris');
        $this->buatTransaksi('2026-12-19 23:59:59', 10000);
        $this->buatTransaksi('2026-12-01 00:00:00', 15000);
        $this->buatTransaksi('2026-11-30 23:59:59', 99000);

        $response = $this->dashboard();

        $response->assertOk();
        $hariIni = $response->viewData('hariIni');
        $bulanIni = $response->viewData('bulanIni');

        $this->assertSame(2, $hariIni['jumlah_transaksi']);
        $this->assertSame(50000, $hariIni['total_pendapatan']);
        $this->assertSame(4, $bulanIni['jumlah_transaksi']);
        $this->assertSame(75000, $bulanIni['total_pendapatan']);
        $this->assertSame('Desember 2026', $response->viewData('labelBulan'));

        $response->assertSeeInOrder(['Pendapatan Hari Ini', 'Rp 50.000', 'Transaksi Hari Ini', '2', 'Pendapatan Bulan Ini', 'Rp 75.000', 'Transaksi Bulan Ini', '4'])
            ->assertDontSee('Rp 99.000');
    }

    public function test_grafik_tujuh_hari_benar_dan_hari_kosong_bernilai_nol(): void
    {
        $this->buatTransaksi('2026-12-14 08:00:00', 10000);
        $this->buatTransaksi('2026-12-14 20:00:00', 5000, 'qris');
        $this->buatTransaksi('2026-12-17 10:00:00', 25000);
        $this->buatTransaksi('2026-12-20 00:00:00', 40000);
        $this->buatTransaksi('2026-12-13 23:59:59', 99000);

        $response = $this->dashboard();

        $response->assertOk();
        $grafik = $response->viewData('grafikPendapatan')->all();

        $this->assertSame([
            ['label' => '14/12', 'judul' => '14 Desember 2026', 'pendapatan' => 15000],
            ['label' => '15/12', 'judul' => '15 Desember 2026', 'pendapatan' => 0],
            ['label' => '16/12', 'judul' => '16 Desember 2026', 'pendapatan' => 0],
            ['label' => '17/12', 'judul' => '17 Desember 2026', 'pendapatan' => 25000],
            ['label' => '18/12', 'judul' => '18 Desember 2026', 'pendapatan' => 0],
            ['label' => '19/12', 'judul' => '19 Desember 2026', 'pendapatan' => 0],
            ['label' => '20/12', 'judul' => '20 Desember 2026', 'pendapatan' => 40000],
        ], $grafik);
        $this->assertTrue($response->viewData('adaPendapatan'));

        $response->assertSee('id="grafikPendapatan"', false)
            ->assertSee('"pendapatan":15000', false)
            ->assertSee('"pendapatan":0', false)
            ->assertSee('"pendapatan":40000', false)
            ->assertDontSee('"pendapatan":99000', false)
            ->assertDontSee('Belum ada transaksi dalam 7 hari terakhir');
    }

    public function test_dashboard_tanpa_data_menampilkan_pesan_kosong(): void
    {
        $this->buatTransaksi('2026-11-10 10:00:00', 45000);

        $response = $this->dashboard();

        $response->assertOk()
            ->assertSee('Belum ada transaksi dalam 7 hari terakhir')
            ->assertSee('Belum ada menu terjual bulan ini')
            ->assertSee('Rp 0')
            ->assertDontSee('id="grafikPendapatan"', false)
            ->assertDontSee('id="grafikMenu"', false);

        $this->assertFalse($response->viewData('adaPendapatan'));
        $this->assertSame(0, $response->viewData('hariIni')['total_pendapatan']);
        $this->assertSame(0, $response->viewData('bulanIni')['jumlah_transaksi']);
        $this->assertCount(0, $response->viewData('grafikMenu'));
        $this->assertSame([0, 0, 0, 0, 0, 0, 0], $response->viewData('grafikPendapatan')->pluck('pendapatan')->all());
    }

    public function test_lima_menu_terlaris_bulan_ini_urut_benar(): void
    {
        $data = [
            ['Es Kopi Aren', 9, 18000],
            ['Teh Tarik', 7, 5000],
            ['Roti Bakar', 5, 10000],
            ['Kentang Goreng', 5, 8000],
            ['Matcha Latte', 3, 22000],
            ['Air Mineral', 1, 4000],
        ];

        $menu = [];
        foreach ($data as $urutan => [$nama, $jumlah, $harga]) {
            $menu[$nama] = Menu::factory()->create(['nama_menu' => $nama, 'harga' => $harga]);
            $transaksi = $this->buatTransaksi(Carbon::parse('2026-12-01 09:00:00')->addDays($urutan * 3)->toDateTimeString(), $jumlah * $harga);
            $this->buatDetail($transaksi, $menu[$nama], $jumlah, $harga);
        }

        $bulanLalu = Menu::factory()->create(['nama_menu' => 'Susu Jahe', 'harga' => 7000]);
        $this->buatDetail($this->buatTransaksi('2026-11-30 23:59:59', 350000), $bulanLalu, 50, 7000);

        $response = $this->dashboard();

        $response->assertOk();

        $this->assertSame([
            ['nama_menu' => 'Es Kopi Aren', 'jumlah_terjual' => 9, 'penjualan_kotor' => 162000],
            ['nama_menu' => 'Teh Tarik', 'jumlah_terjual' => 7, 'penjualan_kotor' => 35000],
            ['nama_menu' => 'Roti Bakar', 'jumlah_terjual' => 5, 'penjualan_kotor' => 50000],
            ['nama_menu' => 'Kentang Goreng', 'jumlah_terjual' => 5, 'penjualan_kotor' => 40000],
            ['nama_menu' => 'Matcha Latte', 'jumlah_terjual' => 3, 'penjualan_kotor' => 66000],
        ], $response->viewData('grafikMenu')->all());

        $response->assertSee('id="grafikMenu"', false)
            ->assertSee('"nama_menu":"Es Kopi Aren"', false)
            ->assertDontSee('Air Mineral')
            ->assertDontSee('Susu Jahe')
            ->assertDontSee('Belum ada menu terjual bulan ini');
    }
}
