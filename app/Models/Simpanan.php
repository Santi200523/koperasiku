<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Simpanan extends Model
{
    protected $fillable = [
        'anggota_id',
        'jenis_simpanan',
        'nominal',
        'tanggal',
        'status',
        'kode_transaksi',
        'keterangan',
        'diverifikasi_oleh',
        'catatan_verifikasi',
        'diverifikasi_pada',
        'dibatalkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'integer',
            'diverifikasi_pada' => 'datetime',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function diverifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}