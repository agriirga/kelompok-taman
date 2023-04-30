<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tInfaqRutin extends Model
{
    use SoftDeletes;
    protected $table = 't_infaq_rutin';
    protected $guarded = [];

    public function month(){
        return $this->belongsTo('App\mBulan','bulan','id');
    }

    public function status(){
        return $this->belongsTo('App\mStatusIr','status_id','id');
    }
}
