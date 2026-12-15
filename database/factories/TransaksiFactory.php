<?php

namespace Database\Factories;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kasir_id' => User::factory()->kasir(),
            'tanggal' => now(),
            'metode_bayar' => 'tunai',
            'total' => fake()->numberBetween(10, 200) * 1000,
            'diskon' => 0,
            'bayar_tunai' => fn (array $attributes) => $attributes['total'],
            'bayar_qris' => 0,
        ];
    }

    public function qris(): static
    {
        return $this->state(fn (array $attributes) => [
            'metode_bayar' => 'qris',
            'bayar_tunai' => 0,
            'bayar_qris' => $attributes['total'],
        ]);
    }
}
