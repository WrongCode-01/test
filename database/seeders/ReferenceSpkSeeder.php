<?php

namespace Database\Seeders;

use App\Models\Reference;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReferenceSpkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisNamaKain = "SPK_NAMA_KAIN";
        $dataNamaKain = [
            ['jenis' => $jenisNamaKain, 'kode' => 'KATUN', 'nama' => 'Katun', 'display_order' => 1],
            ['jenis' => $jenisNamaKain, 'kode' => 'POLYESTER', 'nama' => 'Polyester', 'display_order' => 2],
            ['jenis' => $jenisNamaKain, 'kode' => 'SUTRA', 'nama' => 'Sutra', 'display_order' => 3],
        ];

        Reference::insert($dataNamaKain);

        $jenisStatusSPK = "SPK_STATUS";
        $dataStatus = [
            ['jenis' => $jenisStatusSPK, 'kode' => 'MENUNGGU', 'nama' => 'Menunggu', 'display_order' => 1],
            ['jenis' => $jenisStatusSPK, 'kode' => 'PRODUKSI', 'nama' => 'Produksi', 'display_order' => 2],
            ['jenis' => $jenisStatusSPK, 'kode' => 'SELESAI', 'nama' => 'Selesai', 'display_order' => 3],
        ];
        Reference::insert($dataStatus);
    }
}
