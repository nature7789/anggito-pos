<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kasir_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('tanggal');
            $table->enum('metode_bayar', ['tunai', 'qris']);
            $table->unsignedInteger('bayar_tunai')->default(0);
            $table->unsignedInteger('bayar_qris')->default(0);
            $table->unsignedInteger('total');
            $table->unsignedInteger('diskon')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
