<?php

use Illuminate\Database\Seeder;
use App\Divisi;

class CsDivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/bib_db_div.xlsx', function($reader){
            //options
        })->get();
        
        $i= 0;
        // dd($rows);
        foreach($rows as $row)
        {
            // dd($row->kode_divisi);
            echo $row->kode_divisi .PHP_EOL;

            $divisi = Divisi::where('code_divisi', $row->kode_divisi)->first();
            // dd($divisi);
            // echo $divisi;
            if(!$divisi){
                $divisi = Divisi::create([
                    'code_divisi' => $row->kode_divisi,
                    'name' =>$row->nama_divisi,
                    'jenis' => $row->type == 'CORE' ? 1 : 2,
                    'keterangan' => $row->nama_divisi,
                    'status' => 1

                ]);

                echo 'NEW : ' . $divisi . PHP_EOL;
            }else{
                echo 'OLD : ' . $divisi . PHP_EOL;
            }
            
        }
       
    }
}
