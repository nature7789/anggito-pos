<?php

namespace Database\Factories;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailTransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_id' => Transaksi::factory(),
            'menu_id' => Menu::factory(),
            'jumlah' => fake()->numberBetween(1, 5),
            'harga_saat_transaksi' => fn (array $attributes) => Menu::find($attributes['menu_id'])->harga,
        ];
    }
}
