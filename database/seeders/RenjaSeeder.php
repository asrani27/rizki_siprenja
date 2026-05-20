<?php

namespace Database\Seeders;

use App\Models\Renja;
use App\Models\Bidang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RenjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $renjas = [
            [
                'nama_renja' => 'Penyusunan Rencana Kerja Tahunan SKPD',
                'program_kegiatan' => 'Perencanaan dan Penganggaran',
                'tahun' => 2026,
                'anggaran' => 150000000,
                'bidang_id' => 1,
            ],
            [
                'nama_renja' => 'Pengelolaan Sistem Informasi Keuangan',
                'program_kegiatan' => 'Pengelolaan Keuangan Daerah',
                'tahun' => 2026,
                'anggaran' => 250000000,
                'bidang_id' => 2,
            ],
            [
                'nama_renja' => 'Peningkatan SDM Pegawai',
                'program_kegiatan' => 'Pengembangan Sumber Daya Manusia',
                'tahun' => 2026,
                'anggaran' => 180000000,
                'bidang_id' => 3,
            ],
            [
                'nama_renja' => 'Pelaksanaan Musrenbangnas',
                'program_kegiatan' => 'Sinkronisasi Program Nasional',
                'tahun' => 2026,
                'anggaran' => 120000000,
                'bidang_id' => 4,
            ],
            [
                'nama_renja' => 'Monitoring dan Evaluasi Program',
                'program_kegiatan' => 'Pengawasan dan Evaluasi Capaian Kinerja',
                'tahun' => 2026,
                'anggaran' => 200000000,
                'bidang_id' => 5,
            ],
            [
                'nama_renja' => 'Evaluasi Kinerja Perangkat Daerah',
                'program_kegiatan' => 'Penilaian Kinerja SKPD',
                'tahun' => 2026,
                'anggaran' => 175000000,
                'bidang_id' => 1,
            ],
            [
                'nama_renja' => 'Optimalisasi Pendapatan Daerah',
                'program_kegiatan' => 'Peningkatan PAD',
                'tahun' => 2026,
                'anggaran' => 300000000,
                'bidang_id' => 2,
            ],
            [
                'nama_renja' => 'Pelatihan dan Sertifikasi Kompetensi',
                'program_kegiatan' => 'Peningkatan Kapasitas ASN',
                'tahun' => 2026,
                'anggaran' => 220000000,
                'bidang_id' => 3,
            ],
            [
                'nama_renja' => 'Pengembangan RPJMD',
                'program_kegiatan' => 'Penyusunan Rencana Jangka Menengah',
                'tahun' => 2026,
                'anggaran' => 160000000,
                'bidang_id' => 4,
            ],
            [
                'nama_renja' => 'Penyusunan Laporan Kinerja',
                'program_kegiatan' => 'Pelaporan dan Accountability',
                'tahun' => 2026,
                'anggaran' => 140000000,
                'bidang_id' => 5,
            ],
        ];

        foreach ($renjas as $renja) {
            Renja::create($renja);
        }
    }
}