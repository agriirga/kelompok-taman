<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDivisisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('divisi', function (Blueprint $table) {
            // $table->increments('id');
            $table->string('code_divisi',10)->primary();
            $table->string('name',150);
            $table->string('jenis');
            $table->string('keterangan',255);
            $table->tinyInteger('status')->length(1); /** 1 => aktif | 0 => tidak aktif **/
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
        Schema::dropIfExists('divisi');
    }
}
