<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tVerifikasiIr extends Model
{
    use SoftDeletes;
    protected $table = 't_verifikasi_ir';
    protected $guarded = [];
}
