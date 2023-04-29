<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    // protected $guarded = [''];
    protected $fillable = ['level','report_to'];

}
