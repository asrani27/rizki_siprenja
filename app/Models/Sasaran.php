<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sasaran extends Model
{
    use HasFactory;

    protected $table = 'sasaran';

    protected $fillable = [
        'renja_id',
        'renstra_id',
        'tujuan',
        'keterangan',
    ];

    /**
     * Get the renja that owns the sasaran.
     */
    public function renja()
    {
        return $this->belongsTo(Renja::class);
    }

    /**
     * Get the renstra that owns the sasaran.
     */
    public function renstra()
    {
        return $this->belongsTo(Renstra::class);
    }
}
