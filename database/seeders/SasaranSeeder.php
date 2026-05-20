<?php

namespace Database\Seeders;

use App\Models\Sasaran;
use App\Models\Renja;
use App\Models\Renstra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SasaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $renjaIds = DB::table('renja')->pluck('id')->toArray();
        $renstraIds = DB::table('renstra')->pluck('id')->toArray();
        
        $sasarans = [
            [
                'renja_id' => $renjaIds[0] ?? 5,
                'renstra_id' => $renstraIds[0] ?? 1,
                'tujuan' => 'Terciptanya dokumen Renja SKPD yang berkualitas dan sesuai kebutuhan pembangunan.',
                'keterangan' => 'Sasaran ini mendukung pencapaian target Renstra dalam 5 tahun.',
            ],
            [
                'renja_id' => $renjaIds[1] ?? 6,
                'renstra_id' => $renstraIds[1] ?? 2,
                'tujuan' => 'Meningkatkan kapabilitas pengelolaan keuangan melalui digitalisasi.',
                'keterangan' => 'Sasaran ini mendukung reformasi birokrasi di bidang keuangan.',
            ],
            [
                'renja_id' => $renjaIds[2] ?? 7,
                'renstra_id' => $renstraIds[2] ?? 3,
                'tujuan' => 'Tercapainya standar kompetensi ASN di semua jenjang jabatan.',
                'keterangan' => 'Sasaran ini mendukung implementasi ASN Center of Excellence.',
            ],
            [
                'renja_id' => $renjaIds[3] ?? 10,
                'renstra_id' => $renstraIds[3] ?? 4,
                'tujuan' => 'Terintegrasinya program nasional dalam RPJMD daerah.',
                'keterangan' => 'Sasaran ini memastikan keselarasan pembangunan multilevel governance.',
            ],
            [
                'renja_id' => $renjaIds[4] ?? 11,
                'renstra_id' => $renstraIds[4] ?? 5,
                'tujuan' => 'Memiliki sistem monitoring yang real-time dan akurat.',
                'keterangan' => 'Sasaran ini mendukung pengambilan keputusan berbasis data.',
            ],
            [
                'renja_id' => $renjaIds[5] ?? 12,
                'renstra_id' => $renstraIds[5] ?? 6,
                'tujuan' => 'Meningkatkan kualitas evaluasi kinerja SKPD secara berkala.',
                'keterangan' => 'Sasaran ini mendukung perbaikan kinerja organisasi secara berkelanjutan.',
            ],
            [
                'renja_id' => $renjaIds[0] ?? 5,
                'renstra_id' => $renstraIds[6] ?? 7,
                'tujuan' => 'Meningkatkan pendapatan daerah secara berkelanjutan.',
                'keterangan' => 'Sasaran ini mendukung kemandirian fiskal daerah.',
            ],
            [
                'renja_id' => $renjaIds[1] ?? 6,
                'renstra_id' => $renstraIds[7] ?? 8,
                'tujuan' => 'Terciptanya sistem pengelolaan SDM ASN yang profesional.',
                'keterangan' => 'Sasaran ini mendukung terwujudnya clean government.',
            ],
            [
                'renja_id' => $renjaIds[2] ?? 7,
                'renstra_id' => $renstraIds[8] ?? 9,
                'tujuan' => 'Tercapainya target pembangunan sesuai RPJMD.',
                'keterangan' => 'Sasaran ini mendukung pencapaian target SDGs daerah.',
            ],
            [
                'renja_id' => $renjaIds[3] ?? 10,
                'renstra_id' => $renstraIds[9] ?? 10,
                'tujuan' => 'Terwujudnya transparansi dan akuntabilitas kinerja instansi.',
                'keterangan' => 'Sasaran ini mendukung reformasi birokrasi berbasis kinerja.',
            ],
        ];

        foreach ($sasarans as $sasaran) {
            Sasaran::create($sasaran);
        }
    }
}