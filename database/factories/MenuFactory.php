<?php

namespace Database\Factories;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_kategori' => KategoriMenu::factory(),
            'nama_menu' => ucwords(fake()->words(2, true)),
            'harga' => fake()->numberBetween(5, 50) * 1000,
        ];
    }
}
