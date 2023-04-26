<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJabatansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->increments('kode_jabatan');
            $table->string('name',150);
            $table->integer('level')->length(11)->nullable(); 
            $table->integer('is_top_head')->nullable();
            $table->string('report_to')->nullable();
            $table->integer('kode_divisi'); 
            $table->tinyInteger('status')->default(1); 
            $table->integer('is_specialist')->nullable();
            $table->string('kualifikasi');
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
        Schema::dropIfExists('jabatan');
    }
}
