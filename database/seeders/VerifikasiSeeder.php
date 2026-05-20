<?php

namespace Database\Seeders;

use App\Models\Verifikasi;
use App\Models\Sasaran;
use App\Models\Indikator;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VerifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing verifikasi data first
        Verifikasi::truncate();
        
        $sasaranIds = DB::table('sasaran')->pluck('id')->toArray();
        $indikatorIds = DB::table('indikator')->pluck('id')->toArray();
        
        $verifikasis = [
            [
                'sasaran_id' => $sasaranIds[0] ?? 1,
                'indikator_id' => $indikatorIds[0] ?? 1,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Dokumen Renja SKPD telah diverifikasi dan dinyatakan memenuhi persyaratan teknis sesuai Permendagri No. 86 Tahun 2017.',
                'keterangan' => 'Dokumen siap diajukan untuk proses pemandangan umum.',
            ],
            [
                'sasaran_id' => $sasaranIds[1] ?? 2,
                'indikator_id' => $indikatorIds[1] ?? 2,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Sistem informasi keuangan telah diuji dan berfungsi sesuai standar yang ditetapkan. Tingkat akurasi data mencapai 98%.',
                'keterangan' => 'Perlu dilakukan integrasi dengan sistem daerah.',
            ],
            [
                'sasaran_id' => $sasaranIds[2] ?? 3,
                'indikator_id' => $indikatorIds[2] ?? 3,
                'validasi' => 'Perlu Perbaikan',
                'hasil' => 'Sebanyak 75% ASN telah mengikuti pelatihan sesuai standar kompetensi. Masih diperlukan pelatihan tambahan untuk 25% ASN restantes.',
                'keterangan' => 'Perlu koordinasi dengan pusat pengembangan SDM untuk penjadwalan pelatihan tambahan.',
            ],
            [
                'sasaran_id' => $sasaranIds[3] ?? 4,
                'indikator_id' => $indikatorIds[3] ?? 4,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Program nasional telah terintegrasi dalam RPJMD daerah dengan tingkat kesesuaian 95%.',
                'keterangan' => 'Monitoring berkala diperlukan untuk memastikan implementasi sesuai.',
            ],
            [
                'sasaran_id' => $sasaranIds[4] ?? 5,
                'indikator_id' => $indikatorIds[4] ?? 5,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Dashboard monitoring telah dikembangkan dengan fitur real-time update. Tingkat akurasi data 97%.',
                'keterangan' => 'Perlu penambahan fitur notifikasi otomatis.',
            ],
            [
                'sasaran_id' => $sasaranIds[5] ?? 6,
                'indikator_id' => $indikatorIds[5] ?? 6,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Evaluasi kinerja SKPD triwulanan telah dilaksanakan sesuai jadwal dengan hasil yang valid dan reliable.',
                'keterangan' => 'Rekomendasi perbaikan telah dikirimkan ke masing-masing SKPD.',
            ],
            [
                'sasaran_id' => $sasaranIds[6] ?? 7,
                'indikator_id' => $indikatorIds[6] ?? 7,
                'validasi' => 'Perlu Perbaikan',
                'hasil' => 'PAD tahun berjalan tercapai 85% dari target. Diperlukan upaya intensifikasi dan ekstensifikasi.',
                'keterangan' => 'Perlu evaluasi kebijakan insentif untuk meningkatkan Pendapatan daerah.',
            ],
            [
                'sasaran_id' => $sasaranIds[7] ?? 8,
                'indikator_id' => $indikatorIds[7] ?? 8,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Sistem pengelolaan SDM ASN telah terintegrasi dengan sistem nasional. Tingkat kepatuhan mencapai 100%.',
                'keterangan' => 'Monitoring berkala diperlukan untuk memastikan kepatuhan.',
            ],
            [
                'sasaran_id' => $sasaranIds[8] ?? 9,
                'indikator_id' => $indikatorIds[8] ?? 9,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Target pembangunan RPJMD tercapai 92% pada tahun berjalan. Capaian melampaui target nasional.',
                'keterangan' => 'Strategi pencapaian dapat direplikasi untuk program lainnya.',
            ],
            [
                'sasaran_id' => $sasaranIds[9] ?? 10,
                'indikator_id' => $indikatorIds[9] ?? 10,
                'validasi' => 'Lulus Verifikasi',
                'hasil' => 'Laporan kinerja instansi pemerintah (LKjIP) telah disusun sesuai standar dan mendapatkan nilai B dari Inspektorat.',
                'keterangan' => 'Perlu peningkatan menuju nilai A pada tahun berikutnya.',
            ],
        ];

        foreach ($verifikasis as $verifikasi) {
            Verifikasi::create($verifikasi);
        }
    }
}