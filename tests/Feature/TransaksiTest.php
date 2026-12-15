<?php

namespace Tests\Feature;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    private User $kasir;

    private User $admin;

    private Menu $kopi;

    private Menu $roti;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kasir = User::factory()->kasir()->create();
        $this->admin = User::factory()->admin()->create();
        $this->kopi = Menu::factory()->create(['nama_menu' => 'Es Kopi Aren', 'harga' => 18000]);
        $this->roti = Menu::factory()->create(['nama_menu' => 'Roti Bakar', 'harga' => 15000]);
    }

    private function bayar(array $data): TestResponse
    {
        return $this->actingAs($this->kasir)
            ->from(route('transaksi.index'))
            ->post(route('transaksi.store'), $data);
    }

    public function test_kasir_dan_admin_dapat_membuka_halaman_kasir(): void
    {
        $this->actingAs($this->kasir)->get('/transaksi')->assertOk()->assertSee('Es Kopi Aren');
        $this->actingAs($this->admin)->get('/transaksi')->assertOk()->assertSee('Es Kopi Aren');
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/transaksi')->assertRedirect('/login');

        $this->post('/transaksi', [
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 1]],
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 20000,
        ])->assertRedirect('/login');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_transaksi_tunai_valid_tersimpan_beserta_detail(): void
    {
        $response = $this->bayar([
            'items' => [
                ['menu_id' => $this->kopi->id_menu, 'jumlah' => 2],
                ['menu_id' => $this->roti->id_menu, 'jumlah' => 1],
            ],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 60000,
        ]);

        $transaksi = Transaksi::first();

        $this->assertNotNull($transaksi);
        $response->assertRedirect(route('transaksi.struk', $transaksi));
        $response->assertSessionHas('success', 'Transaksi berhasil disimpan');

        $this->assertDatabaseHas('transaksi', [
            'id' => $transaksi->id,
            'kasir_id' => $this->kasir->id,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 60000,
            'bayar_qris' => 0,
            'total' => 51000,
            'diskon' => 0,
        ]);

        $this->assertDatabaseCount('detail_transaksi', 2);
        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaksi->id,
            'menu_id' => $this->kopi->id_menu,
            'jumlah' => 2,
            'harga_saat_transaksi' => 18000,
        ]);
        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaksi->id,
            'menu_id' => $this->roti->id_menu,
            'jumlah' => 1,
            'harga_saat_transaksi' => 15000,
        ]);
    }

    public function test_total_dihitung_dari_harga_database(): void
    {
        $this->bayar([
            'items' => [
                ['menu_id' => $this->kopi->id_menu, 'jumlah' => 2, 'harga' => 1000],
            ],
            'subtotal' => 1000,
            'total' => 1000,
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 40000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', ['total' => 36000]);
        $this->assertDatabaseHas('detail_transaksi', [
            'menu_id' => $this->kopi->id_menu,
            'harga_saat_transaksi' => 18000,
        ]);
    }

    public function test_diskon_mengurangi_total(): void
    {
        $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 2]],
            'diskon' => 6000,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 30000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'total' => 30000,
            'diskon' => 6000,
            'bayar_tunai' => 30000,
        ]);
    }

    public function test_diskon_melebihi_subtotal_ditolak(): void
    {
        $response = $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 2]],
            'diskon' => 40000,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 50000,
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHasErrors(['diskon' => 'Diskon tidak boleh melebihi subtotal']);
        $response->assertSessionHasInput('items');
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_uang_tunai_kurang_dari_total_ditolak(): void
    {
        $response = $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 2]],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 30000,
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHasErrors(['bayar_tunai' => 'Uang yang diterima kurang dari total']);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_transaksi_qris_menyimpan_bayar_qris_sama_dengan_total(): void
    {
        $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 2]],
            'diskon' => 0,
            'metode_bayar' => 'qris',
            'bayar_tunai' => 100000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'metode_bayar' => 'qris',
            'total' => 36000,
            'bayar_qris' => 36000,
            'bayar_tunai' => 0,
        ]);
    }

    public function test_keranjang_kosong_ditolak(): void
    {
        $response = $this->bayar([
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 10000,
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $response->assertSessionHasErrors(['items' => 'Keranjang masih kosong']);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_menu_yang_tidak_ada_ditolak(): void
    {
        $response = $this->bayar([
            'items' => [['menu_id' => 9999, 'jumlah' => 1]],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 50000,
        ]);

        $response->assertSessionHasErrors(['items.0.menu_id' => 'Menu tidak valid']);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_jumlah_nol_ditolak(): void
    {
        $response = $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 0]],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 50000,
        ]);

        $response->assertSessionHasErrors(['items.0.jumlah' => 'Jumlah harus bilangan bulat minimal 1']);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_jumlah_dan_uang_diterima_melebihi_batas_ditolak(): void
    {
        $response = $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 1000]],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 200000000,
        ]);

        $response->assertSessionHasErrors([
            'items.0.jumlah' => 'Jumlah maksimal 999 per menu',
            'bayar_tunai' => 'Uang yang diterima maksimal Rp 100.000.000',
        ]);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_struk_menampilkan_total_dan_kembalian_yang_benar(): void
    {
        $transaksi = Transaksi::factory()->create([
            'kasir_id' => $this->kasir->id,
            'metode_bayar' => 'tunai',
            'total' => 30000,
            'diskon' => 6000,
            'bayar_tunai' => 50000,
            'bayar_qris' => 0,
        ]);

        DetailTransaksi::factory()->create([
            'transaksi_id' => $transaksi->id,
            'menu_id' => $this->kopi->id_menu,
            'jumlah' => 2,
        ]);

        $response = $this->actingAs($this->kasir)->get(route('transaksi.struk', $transaksi));

        $response->assertOk();
        $response->assertSee(sprintf('TRX-%06d', $transaksi->id));
        $response->assertSee($this->kasir->nama_lengkap);
        $response->assertSee('Es Kopi Aren');
        $response->assertSee('Rp 36.000');
        $response->assertSee('Rp 6.000');
        $response->assertSee('Rp 30.000');
        $response->assertSee('Rp 50.000');
        $response->assertSee('Rp 20.000');
    }

    public function test_harga_saat_transaksi_tidak_berubah_ketika_harga_menu_diubah(): void
    {
        $this->bayar([
            'items' => [['menu_id' => $this->kopi->id_menu, 'jumlah' => 2]],
            'diskon' => 0,
            'metode_bayar' => 'tunai',
            'bayar_tunai' => 40000,
        ])->assertSessionHasNoErrors();

        $transaksi = Transaksi::first();

        $this->actingAs($this->admin)->put(route('menu.update', $this->kopi), [
            'nama_menu' => 'Es Kopi Aren',
            'id_kategori' => $this->kopi->id_kategori,
            'harga' => 25000,
        ])->assertRedirect(route('menu.index'));

        $this->assertDatabaseHas('menu', ['id_menu' => $this->kopi->id_menu, 'harga' => 25000]);
        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaksi->id,
            'menu_id' => $this->kopi->id_menu,
            'harga_saat_transaksi' => 18000,
        ]);
        $this->assertDatabaseHas('transaksi', ['id' => $transaksi->id, 'total' => 36000]);

        $response = $this->actingAs($this->kasir)->get(route('transaksi.struk', $transaksi));

        $response->assertOk();
        $response->assertSee('Rp 18.000');
        $response->assertSee('Rp 36.000');
        $response->assertDontSee('Rp 25.000');
    }

    public function test_menu_yang_sudah_ditransaksikan_tidak_dapat_dihapus(): void
    {
        DetailTransaksi::factory()->create(['menu_id' => $this->kopi->id_menu]);

        $response = $this->actingAs($this->admin)->delete(route('menu.destroy', $this->kopi));

        $response->assertRedirect(route('menu.index'));
        $response->assertSessionHas('error', 'Menu tidak dapat dihapus karena sudah pernah ditransaksikan');
        $this->assertDatabaseHas('menu', ['id_menu' => $this->kopi->id_menu]);
    }
}
