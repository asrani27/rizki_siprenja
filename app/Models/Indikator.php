<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indikator extends Model
{
    use HasFactory;

    protected $table = 'indikator';

    protected $fillable = [
        'renja_id',
        'renstra_id',
        'tujuan',
        'keterangan',
    ];

    /**
     * Get the renja that owns the indikator.
     */
    public function renja()
    {
        return $this->belongsTo(Renja::class);
    }

    /**
     * Get the renstra that owns the indikator.
     */
    public function renstra()
    {
        return $this->belongsTo(Renstra::class);
    }
}