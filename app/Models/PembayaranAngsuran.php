<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranAngsuran extends Model
{
    protected $table = 'pembayaran_angsurans';

    protected $fillable = [
        'angsuran_id',
        'kode_kwitansi',
        'tanggal_bayar',
        'pokok_dibayar',
        'bunga_dibayar',
        'total_bayar',
        'status',
        'user_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'pokok_dibayar' => 'decimal:2',
            'bunga_dibayar' => 'decimal:2',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function angsuran(): BelongsTo
    {
        return $this->belongsTo(Angsuran::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}