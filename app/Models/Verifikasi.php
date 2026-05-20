<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verifikasi extends Model
{
    use HasFactory;

    protected $table = 'verifikasi';

    protected $fillable = [
        'sasaran_id',
        'indikator_id',
        'validasi',
        'hasil',
        'keterangan',
    ];

    /**
     * Get the sasaran that owns the verifikasi.
     */
    public function sasaran()
    {
        return $this->belongsTo(Sasaran::class);
    }

    /**
     * Get the indikator that owns the verifikasi.
     */
    public function indikator()
    {
        return $this->belongsTo(Indikator::class);
    }
}