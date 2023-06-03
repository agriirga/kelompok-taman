<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class tIrDetail extends Model
{
    use SoftDeletes;
    protected $table = 't_ir_detail';
    protected $guarded = [];
}
