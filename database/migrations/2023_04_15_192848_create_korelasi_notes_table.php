<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKorelasiNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('korelasi_note', function (Blueprint $table) {
            $table->increments('id');

            $table->string('nama_jabatan',10);
            $table->integer('jabatan_aktual'); 
            $table->string('divisi_aktual');
            $table->string('level_aktual',10)->nullable();
            $table->integer('jabatan_korelasi'); 
            $table->string('divisi_korelasi');
            $table->string('tipe_korelasi');
            $table->string('level_korelasi',10)->nullable();
            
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
        Schema::dropIfExists('korelasi_notes');
    }
}
