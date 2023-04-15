<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{

    protected $table = 'divisi';

    protected $guarded = [''];

    public function jenis_divisi(){
        return $this->belongsTo('App\Models\JenisDivisi','id_jenis','id_jenis');
    }
}
