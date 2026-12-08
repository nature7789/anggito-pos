<?php

namespace Tests\Feature;

use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_menambah_menu_dengan_data_valid(): void
    {
        $kategori = KategoriMenu::factory()->create();

        $response = $this->actingAs($this->admin)->post('/menu', [
            'nama_menu' => 'Es Kopi Aren',
            'id_kategori' => $kategori->id_kategori,
            'harga' => 18000,
        ]);

        $response->assertRedirect(route('menu.index'));
        $response->assertSessionHas('success', 'Menu berhasil ditambahkan');
        $this->assertDatabaseHas('menu', [
            'nama_menu' => 'Es Kopi Aren',
            'id_kategori' => $kategori->id_kategori,
            'harga' => 18000,
        ]);
    }

    public function test_harga_negatif_ditolak(): void
    {
        $kategori = KategoriMenu::factory()->create();

        $response = $this->actingAs($this->admin)->from('/menu/create')->post('/menu', [
            'nama_menu' => 'Es Kopi Aren',
            'id_kategori' => $kategori->id_kategori,
            'harga' => -5000,
        ]);

        $response->assertRedirect('/menu/create');
        $response->assertSessionHasErrors(['harga' => 'Harga harus berupa angka positif']);
        $this->assertDatabaseCount('menu', 0);
    }

    public function test_admin_mengubah_menu(): void
    {
        $menu = Menu::factory()->create();
        $kategoriBaru = KategoriMenu::factory()->create();

        $response = $this->actingAs($this->admin)->put(route('menu.update', $menu), [
            'nama_menu' => 'Kopi Susu Gula Aren',
            'id_kategori' => $kategoriBaru->id_kategori,
            'harga' => 20000,
        ]);

        $response->assertRedirect(route('menu.index'));
        $response->assertSessionHas('success', 'Menu berhasil diupdate');
        $this->assertDatabaseHas('menu', [
            'id_menu' => $menu->id_menu,
            'nama_menu' => 'Kopi Susu Gula Aren',
            'id_kategori' => $kategoriBaru->id_kategori,
            'harga' => 20000,
        ]);
    }

    public function test_admin_menghapus_menu(): void
    {
        $menu = Menu::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('menu.destroy', $menu));

        $response->assertRedirect(route('menu.index'));
        $response->assertSessionHas('success', 'Menu berhasil dihapus');
        $this->assertDatabaseMissing('menu', ['id_menu' => $menu->id_menu]);
    }

    public function test_filter_kategori_hanya_menampilkan_menu_kategori_tersebut(): void
    {
        $kopi = KategoriMenu::factory()->create(['nama_kategori' => 'Kopi']);
        $makanan = KategoriMenu::factory()->create(['nama_kategori' => 'Makanan']);

        $menuKopi = Menu::factory()->create(['id_kategori' => $kopi->id_kategori, 'nama_menu' => 'Es Kopi Aren']);
        Menu::factory()->create(['id_kategori' => $makanan->id_kategori, 'nama_menu' => 'Roti Bakar Coklat']);

        $response = $this->actingAs($this->admin)->get(route('menu.index', ['kategori' => $kopi->id_kategori]));

        $response->assertOk();
        $response->assertSee('Es Kopi Aren');
        $response->assertDontSee('Roti Bakar Coklat');
        $response->assertViewHas('menu', fn ($menu) => $menu->count() === 1 && $menu->first()->is($menuKopi));
    }
}
