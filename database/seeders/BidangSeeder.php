<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangs = [
            [
                'nama_bidang' => 'Bidang Perencanaan dan Evaluasi',
                'nip_kabid' => '198501012010011001',
                'nama_kabid' => 'Dr. Ahmad Hidayat, M.Si',
            ],
            [
                'nama_bidang' => 'Bidang Keuangan dan Aset',
                'nip_kabid' => '197808152005011002',
                'nama_kabid' => 'Ir. Budi Santoso, M.M',
            ],
            [
                'nama_bidang' => 'Bidang Umum dan Kepegawaian',
                'nip_kabid' => '198203102008011003',
                'nama_kabid' => 'Dra. Siti Aminah, M.Pd',
            ],
            [
                'nama_bidang' => 'Bidang Program dan Pembangunan',
                'nip_kabid' => '197506252004011004',
                'nama_kabid' => 'H. Muhammad Rizki, S.E., M.Si',
            ],
            [
                'nama_bidang' => 'Bidang Monitoring dan Pelaporan',
                'nip_kabid' => '198909152012012005',
                'nama_kabid' => 'Dewi Lestari, S.ST., M.T',
            ],
        ];

        foreach ($bidangs as $bidang) {
            Bidang::create($bidang);
        }
    }
}