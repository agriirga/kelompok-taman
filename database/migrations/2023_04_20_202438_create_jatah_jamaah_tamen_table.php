<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJatahJamaahTamenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jatah_jm', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            // $table->string('komponen');
            $table->double('nilai_jatah_daerah');
            $table->double('nilai_dpd_ldii_jatim');
            $table->double('nilai_sepeda_motor');
            $table->double('nilai_jatah_desa');
            $table->double('nilai_jatah_dapur');
            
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
        Schema::dropIfExists('jatah_jm');
    }
}
