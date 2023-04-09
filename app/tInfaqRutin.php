<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class tInfaqRutin extends Model
{
    protected $table = 't_infaq_rutin';
    protected $guarded = [];

    public function bulan(){
        return $this->belongsTo('App\mBulan','bulan','id');
    }

    public function status(){
        return $this->belongsTo('App\mStatusIr','status_id','id');
    }
}
