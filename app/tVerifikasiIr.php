<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tVerifikasiIr extends Model
{
    use SoftDeletes;
    protected $table = 't_verifikasi_ir';
    protected $guarded = [];


    public function ir_header(){
        return $this->belongsTo('App\tInfaqRutin','ir_id','id');
    }

    public function bulan(){
        return $this->belongsTo('App\mBulan','month','id');
    }
}
