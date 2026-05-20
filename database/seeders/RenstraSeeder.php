<?php

namespace Database\Seeders;

use App\Models\Renstra;
use App\Models\Bidang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RenstraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $renstras = [
            [
                'nama_renstra' => 'Penyusunan Rencana Strategis 2024-2029',
                'program_kegiatan' => 'Perencanaan Strategis Instansi',
                'tahun' => 2024,
                'anggaran' => 500000000,
                'bidang_id' => 1,
            ],
            [
                'nama_renstra' => 'Optimalisasi Pengelolaan Keuangan Daerah',
                'program_kegiatan' => 'Penguatan Sistem Perencanaan dan Penganggaran',
                'tahun' => 2024,
                'anggaran' => 750000000,
                'bidang_id' => 2,
            ],
            [
                'nama_renstra' => 'Peningkatan Kompetensi ASN',
                'program_kegiatan' => 'Pengembangan SDM Pemerintahan',
                'tahun' => 2024,
                'anggaran' => 600000000,
                'bidang_id' => 3,
            ],
            [
                'nama_renstra' => 'Pengembangan Sistem Informasi Pemerintahan',
                'program_kegiatan' => 'Digitalisasi Layanan Publik',
                'tahun' => 2024,
                'anggaran' => 800000000,
                'bidang_id' => 4,
            ],
            [
                'nama_renstra' => 'Penguatan Akuntabilitas Kinerja',
                'program_kegiatan' => 'Penjaminan Kualitas Perencanaan',
                'tahun' => 2024,
                'anggaran' => 450000000,
                'bidang_id' => 5,
            ],
            [
                'nama_renstra' => 'Harmonisasi Program Nasional dan Daerah',
                'program_kegiatan' => 'Sinkronisasi Pembangunan',
                'tahun' => 2025,
                'anggaran' => 550000000,
                'bidang_id' => 1,
            ],
            [
                'nama_renstra' => 'Modernisasi Sistem Akuntansi',
                'program_kegiatan' => 'Transformasi Digital Keuangan',
                'tahun' => 2025,
                'anggaran' => 700000000,
                'bidang_id' => 2,
            ],
            [
                'nama_renstra' => 'Implementasi Manajemen Kinerja ASN',
                'program_kegiatan' => 'Sistem Merit dalam birokrasi',
                'tahun' => 2025,
                'anggaran' => 500000000,
                'bidang_id' => 3,
            ],
            [
                'nama_renstra' => 'Penguatan Koordinasi Pembangunan',
                'program_kegiatan' => 'Integrasi Perencanaan Multi-Level',
                'tahun' => 2025,
                'anggaran' => 650000000,
                'bidang_id' => 4,
            ],
            [
                'nama_renstra' => 'Pengembangan Sistem Monitoring Real-Time',
                'program_kegiatan' => 'Dashboard Kinerja Pemerintah',
                'tahun' => 2025,
                'anggaran' => 480000000,
                'bidang_id' => 5,
            ],
        ];

        foreach ($renstras as $renstra) {
            Renstra::create($renstra);
        }
    }
}