<?php

namespace App\Services;

use App\Models\Reference;
use App\Models\Spk;
use Illuminate\Support\Facades\DB;

class SpkService
{
    public function getAllSpk()
    {
        return Spk::orderBy('id', 'asc')->get();
    }

    private function fullnoSPK($number)
    {
        return "SPK/BSTM/" . str_pad($number, 4, "0", STR_PAD_LEFT);
    }

    public function generateNoSPK()
    {
        $maxNo = Spk::select('no_spk')->max('no_spk');
        if (!$maxNo) {
            return $this->fullnoSPK(1);
        }

        $stringSpk = explode('/', $maxNo);

        return $this->fullnoSPK((int) $stringSpk[sizeof($stringSpk) - 1] + 1);
    }

    public function saveSpk($data)
    {
        return Spk::insert($data);
    }

    public function deleteSpk(int $id)
    {
        return Spk::destroy($id);
    }

    public function changeStatus($id)
    {
        $statusOrder = [
            'MENUNGGU',
            'PRODUKSI',
            'SELESAI'
        ];

        $spk = Spk::find($id);
        if (!in_array($spk->status, $statusOrder)) {
            throw new \Exception("Status SPK tidak ditemukan");
        }

        $index = array_search($spk->status, $statusOrder);
        if ($index > sizeof($statusOrder)) {
            throw new \Exception("Status SPK sudah selesai");
        }
        $nexStatus = $statusOrder[$index + 1];

        $spk->status = $nexStatus;
        return $spk->save();

    }

    public function getDashboardSpk()
    {
        $query = "
            SELECT status, sum(jumlah) as jumlah from trx_spk group by status
        ";
        return DB::select($query);
    }

//    public function getReference($id)
}
