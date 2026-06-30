<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reference extends Model
{
    protected $table = 'mst_reference';

    public static function getByJenis($jenis)
    {
        return Reference::where('jenis', $jenis)->get();
    }
}
