<?php

use Illuminate\Database\Seeder;
use App\Jabatan;

class CsJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/bib_db_jabatan.xlsx', function($reader){
            //options
        })->get();
        

        $i= 0;

        foreach($rows as $row)
        {

            $kualifikasi = (explode("\n",$row->kualifikasi));


            $clean_kualifikasi = '';

            foreach($kualifikasi as $key => $q){
                $clean_kualifikasi = $clean_kualifikasi . '-' . $q .';'.PHP_EOL;
            }


            $jabatan = Jabatan::where('name', $row->jabatan)->first(); 

            if(!$jabatan){
                $jabatan = Jabatan::create([
                    'name' => strtoupper($row->jabatan),
                    'kode_divisi' => $row->divisi,
                    'report_to' => $row->report_to,
                    'is_top_head'=> $row->is_div_head,
                    'is_specialist' => $row->is_specialist,
                    'kualifikasi' => $clean_kualifikasi
                ]);

                echo 'NEW:' . $jabatan.PHP_EOL;

            }else{

                dd($jabatan);
                
                echo 'OLD:' . $jabatan.PHP_EOL;

            }
        }
    }
}
