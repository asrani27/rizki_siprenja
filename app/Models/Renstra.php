<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Renstra extends Model
{
    use HasFactory;

    protected $table = 'renstra';

    protected $fillable = [
        'nama_renstra',
        'program_kegiatan',
        'tahun',
        'anggaran',
        'bidang_id',
    ];

    protected $casts = [
        'anggaran' => 'integer',
        'tahun' => 'integer',
    ];

    /**
     * Get the bidang that owns the renstra.
     */
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }
}