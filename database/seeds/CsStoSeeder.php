<?php

use Illuminate\Database\Seeder;

use App\Jabatan;
use App\Sto;

class CsStoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         //  CCMPS
         $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/bib_sto.xlsx', function($reader){
            //options
        })->get();


        foreach ($rows as $row){

            // $table->string('jabatan_id');
            // $table->string('kode_sto');
            // $table->string('report_to');

            $jabatan = Jabatan::where('name',strtoupper($row->jabatan))->first();
            // dd($jabatan);

            if($jabatan){
                $jabatan = Sto::create([
                    'jabatan_id' => $jabatan->kode_jabatan,
                    'kode_sto' => $jabatan->kode_divisi,
                    'report_to' => $jabatan->report_to
                ]);

                echo $jabatan.PHP_EOL;
            }
            
        }


    }
}
