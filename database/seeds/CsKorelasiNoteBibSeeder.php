<?php

use Illuminate\Database\Seeder;
use App\Jabatan;
use App\KorelasiNote;

class CsKorelasiNoteBibSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // BIB
        // $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/bib_db_korelasi_bib.xlsx', function($reader){
        //     //options
        // })->get();
       
        // HSE
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/bib_db_korelasi_mdc.xlsx', function($reader){
            //options
        })->get();
       
        $i= 0;

        foreach($rows as $row)
        {

            $from_jabatan = Jabatan::where('name',strtoupper($row->jabatan_actual))->first();
            $to_jabatan = Jabatan::where('name',strtoupper($row->jabatan_korelasi))->first();
            
            if($from_jabatan && $to_jabatan){
                $korelasi_exist = KorelasiNote::where('jabatan_actual', $from_jabatan->kode_jabatan)->where('to_jabatan',$to_jabatan->kode_jabatan)->first();
            
                if(!$korelasi_exist){
                    $korelasi_exist = KorelasiNote::create([
                        'nama_jabatan' => $from_jabatan->name,
                        'jabatan_aktual' => $from_jabatan->kode_jabatan,
                        'divisi_aktual' => $from_jabatan->kode_divisi,
                        'jabatan_korelasi' => $to_jabatan->kode_jabatan,
                        'divisi_korelasi' => $to_jabatan->kode_divisi,
                        'tipe_korelasi' => $row->type
                    ]);

                    echo $korelasi_exist . PHP_EOL;
                }
            }else{
                dd($from_jabatan, $to_jabatan, $row);
            }
        
        }
    }
}
