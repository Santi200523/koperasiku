<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Simpanan extends Model
{
    protected $fillable = [
<<<<<<< HEAD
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
=======
        'anggota_id', 'jenis', 'nominal', 'tanggal', 'status'
>>>>>>> origin/main
    ];

    protected function casts(): array
    {
<<<<<<< HEAD
        return [
            'tanggal' => 'date',
            'nominal' => 'integer',
            'diverifikasi_pada' => 'datetime',
            'dibatalkan_pada' => 'datetime',
        ];
=======
        return ['tanggal' => 'date', 'nominal' => 'integer'];
>>>>>>> origin/main
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }
<<<<<<< HEAD

    public function diverifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
=======
}
>>>>>>> origin/main
