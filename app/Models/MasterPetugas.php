<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPetugas extends Model
{
    protected $table = 'master_petugas';

    protected $fillable = [
        'nama',
        'kecamatan',
    ];
}
