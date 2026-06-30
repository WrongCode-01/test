<?php

namespace App\Services;

use App\Models\Reference;

class ReferenceService
{
    const string JENIS_SPK_STATUS = "SPK_STATUS";
    const string JENIS_SPK_NAMA_KAIN = "SPK_NAMA_KAIN";

    public function getAllSpkStatus()
    {
        return Reference::getByJenis(self::JENIS_SPK_STATUS);
    }

    public function getAllSpkNamaKain()
    {
        return Reference::getByJenis(self::JENIS_SPK_NAMA_KAIN);
    }
}
