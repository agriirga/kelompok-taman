<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTInfaqRutinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t_infaq_rutin', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('bulan');
            $table->integer('tahun');
            $table->double('jumlah_total');
            $table->integer('status_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_infaq_rutin');
    }
}
