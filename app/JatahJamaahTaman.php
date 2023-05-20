<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JatahJamaahTaman extends Model
{
    protected $table = 'jatah_jm';
    protected $guarded = [];

    public function getNilaiCkmAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    // nilai_sodaqoh_kegiatan
    public function getNilaiSodaqohKegiatanAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    // nilai_sodaqoh_kegiatan
    public function getNilaiPeramutanMasjidAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiDhuafaAttribute($value)
    {
        return number_format($value,0,",",".");
    }

    public function getNilaiPembinaanGenerusAttribute($value)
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

    public function getNilaiOrganisasiAttribute($value)
    {
        return number_format($value,0,",",".");
    }
}
