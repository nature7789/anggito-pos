<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kasir_id',
        'tanggal',
        'metode_bayar',
        'bayar_tunai',
        'bayar_qris',
        'total',
        'diskon',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'bayar_tunai' => 'integer',
            'bayar_qris' => 'integer',
            'total' => 'integer',
            'diskon' => 'integer',
        ];
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}
