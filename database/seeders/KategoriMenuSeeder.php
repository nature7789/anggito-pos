<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    /**
     * Isi data awal kategori menu.
     */
    public function run(): void
    {
        foreach (['Kopi', 'Non Kopi', 'Mocktail', 'Makanan'] as $nama) {
            KategoriMenu::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
