<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JatahJamaahTaman extends Model
{
    protected $table = 'jatah_jm';
    protected $guarded = [];

    public function getNilaiJatahDapurAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiJatahDesaAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiJatahDaerahAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiDpdLdiiJatimAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiSepedaMotorAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiAnakYatimAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiDhuafaAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiPpgAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiBataMerahAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiBerasPondokAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiSodaqohKegiatanAttribute($value)
    {
        return number_format($value,0,",",".");
    }
}
