<?php

namespace Tests\Feature;

use App\Models\KategoriMenu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_diarahkan_ke_menu(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'username' => $admin->username,
            'password' => 'password',
        ]);

        $response->assertRedirect('/menu');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_kasir_login_diarahkan_ke_transaksi(): void
    {
        $kasir = User::factory()->kasir()->create();

        $response = $this->post('/login', [
            'username' => $kasir->username,
            'password' => 'password',
        ]);

        $response->assertRedirect('/transaksi');
        $this->assertAuthenticatedAs($kasir);
    }

    public function test_beranda_diarahkan_sesuai_role(): void
    {
        $admin = User::factory()->admin()->create();
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($admin)->get('/')->assertRedirect('/menu');
        $this->actingAs($kasir)->get('/')->assertRedirect('/transaksi');
    }

    public function test_login_salah_mengembalikan_error_dan_tetap_tamu(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->from('/login')->post('/login', [
            'username' => $admin->username,
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['username' => 'Username atau password salah']);
        $this->assertGuest();
    }

    public function test_login_salah_menampilkan_pesan_error_di_halaman_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->from('/login')->followingRedirects()->post('/login', [
            'username' => $admin->username,
            'password' => 'password-salah',
        ]);

        $response->assertOk();
        $response->assertSee('Username atau password salah');
        $this->assertGuest();
    }

    public function test_halaman_internal_tanpa_login_diarahkan_ke_login(): void
    {
        foreach (['/', '/menu', '/menu/create', '/transaksi'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->assertGuest();
    }

    public function test_kasir_tidak_bisa_membuka_kelola_menu(): void
    {
        $kasir = User::factory()->kasir()->create();
        $kategori = KategoriMenu::factory()->create();

        $this->actingAs($kasir)->get('/menu')->assertForbidden()->assertSee('Akses Ditolak');
        $this->actingAs($kasir)->get('/menu/create')->assertForbidden();

        $this->actingAs($kasir)->post('/menu', [
            'nama_menu' => 'Es Kopi Aren',
            'id_kategori' => $kategori->id_kategori,
            'harga' => 18000,
        ])->assertForbidden();

        $this->assertDatabaseCount('menu', 0);
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/menu')->assertRedirect('/login');
    }

    public function test_password_tersimpan_dalam_bentuk_hash(): void
    {
        User::create([
            'nama_lengkap' => 'Pengguna Uji',
            'username' => 'penggunauji',
            'password' => 'rahasia123',
            'role' => 'kasir',
        ]);

        $passwordTersimpan = DB::table('users')->where('username', 'penggunauji')->value('password');

        $this->assertNotSame('rahasia123', $passwordTersimpan);
        $this->assertTrue(Hash::check('rahasia123', $passwordTersimpan));
    }
}
