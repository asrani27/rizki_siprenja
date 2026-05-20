<?php

namespace Database\Seeders;

use App\Models\Indikator;
use App\Models\Renja;
use App\Models\Renstra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndikatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $renjaIds = DB::table('renja')->pluck('id')->toArray();
        $renstraIds = DB::table('renstra')->pluck('id')->toArray();
        
        $indikators = [
            [
                'renja_id' => $renjaIds[0] ?? 5,
                'renstra_id' => $renstraIds[0] ?? 1,
                'tujuan' => 'Meningkatkan kualitas perencanaan SKPD melalui penyusunan Renja yang integratif dan berbasis data.',
                'keterangan' => 'Indikator ini mengukur tingkat kesesuaian Renja dengan prioritas pembangunan daerah.',
            ],
            [
                'renja_id' => $renjaIds[1] ?? 6,
                'renstra_id' => $renstraIds[1] ?? 2,
                'tujuan' => 'Mewujudkan pengelolaan keuangan yang transparan, akuntabel, dan efisien.',
                'keterangan' => 'Indikator ini mengevaluasi implementasi sistem informasi keuangan terintegrasi.',
            ],
            [
                'renja_id' => $renjaIds[2] ?? 7,
                'renstra_id' => $renstraIds[2] ?? 3,
                'tujuan' => 'Meningkatkan kapasitas dan kompetensi SDM aparatur sesuai standar jabatan.',
                'keterangan' => 'Indikator ini mengukur persentase ASN yang mengikuti pelatihan dan sertifikasi.',
            ],
            [
                'renja_id' => $renjaIds[3] ?? 10,
                'renstra_id' => $renstraIds[3] ?? 4,
                'tujuan' => 'Memastikan sinkronisasi program nasional dengan program daerah.',
                'keterangan' => 'Indikator ini mengevaluasi tingkat pencapaian target nasional di tingkat daerah.',
            ],
            [
                'renja_id' => $renjaIds[4] ?? 11,
                'renstra_id' => $renstraIds[4] ?? 5,
                'tujuan' => 'Menguatkan sistem monitoring dan evaluasi berbasis teknologi informasi.',
                'keterangan' => 'Indikator ini mengukur keakuratan data capaian kinerja SKPD.',
            ],
            [
                'renja_id' => $renjaIds[5] ?? 12,
                'renstra_id' => $renstraIds[5] ?? 6,
                'tujuan' => 'Meningkatkan efektivitas evaluasi kinerja perangkat daerah.',
                'keterangan' => 'Indikator ini mengevaluasi ketepatan waktu pelaporan dan validitas data.',
            ],
            [
                'renja_id' => $renjaIds[0] ?? 5,
                'renstra_id' => $renstraIds[6] ?? 7,
                'tujuan' => 'Meningkatkan Pendapatan Asli Daerah (PAD) melalui optimalisasi.',
                'keterangan' => 'Indikator ini mengukur pertumbuhan PAD dibandingkan target.',
            ],
            [
                'renja_id' => $renjaIds[1] ?? 6,
                'renstra_id' => $renstraIds[7] ?? 8,
                'tujuan' => 'Memastikan kompetensi ASN sesuai dengan kebutuhan organisasi.',
                'keterangan' => 'Indikator ini mengevaluasi implementasi pola karir ASN.',
            ],
            [
                'renja_id' => $renjaIds[2] ?? 7,
                'renstra_id' => $renstraIds[8] ?? 9,
                'tujuan' => 'Mengembangkan RPJMD yang adaptif dan responsif terhadap perubahan.',
                'keterangan' => 'Indikator ini mengukur tingkat pencapaian visi misi kepala daerah.',
            ],
            [
                'renja_id' => $renjaIds[3] ?? 10,
                'renstra_id' => $renstraIds[9] ?? 10,
                'tujuan' => 'Mewujudkan laporan kinerja yang akuntabel dan tepat waktu.',
                'keterangan' => 'Indikator ini mengevaluasi kelengkapan dan akurasi laporan kinerja.',
            ],
        ];

        foreach ($indikators as $indikator) {
            Indikator::create($indikator);
        }
    }
}