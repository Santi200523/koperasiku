<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Angsuran extends Model
{
    protected $fillable = [
        'pinjaman_id',
        'angsuran_ke',
        'jatuh_tempo',
        'jumlah_tagihan',
        'jumlah_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jatuh_tempo' => 'date',
            'jumlah_tagihan' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function pinjaman(): BelongsTo
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(PembayaranAngsuran::class);
    }
}
=======

class Angsuran extends Model
{
    protected $fillable = ['pinjaman_id', 'angsuran_ke', 'jatuh_tempo', 'jumlah_tagihan', 'jumlah_bayar', 'status'];

    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }
}
>>>>>>> origin/main
