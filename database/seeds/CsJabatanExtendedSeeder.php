<?php

use Illuminate\Database\Seeder;

use App\Jabatan;
use App\Korelasi;

class CsJabatanExtendedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/kode_jabatan_BIB_fix.xlsx', function($reader){
            //     //options
            })->get();
        $i= 0;

        foreach($rows as $key =>$row)
        {
            // $kualifikasi = (explode("\n",$row->kualifikasi));


            // $clean_kualifikasi = '';

            // foreach($kualifikasi as $key => $q){
            //     $clean_kualifikasi = $clean_kualifikasi . '-' . $q .';'.PHP_EOL;
            // }


            $jabatan = Jabatan::where('name', $row->kode_jabatan)->first(); 

            if(!$jabatan){
                $jabatan = Jabatan::create([
                    'kode_jabatan' => $row->kode_jabatan,
                    'name' => strtoupper($row->name),
                    'kode_divisi' => $row->kode_divisi,
                    'level' => $row->level,                    
                    'report_to' => $row->report_to,
                    'is_top_head'=> $row->is_top_head,
                    'is_specialist' => $row->is_specialist,
                    'kualifikasi' => is_null($row->kualifikasi) ? ' ' : $row->kualifikasi
                ]);

                echo 'NEW:' . $jabatan.PHP_EOL;

            }else{

                dd($jabatan);
                
                echo 'OLD:' . $jabatan.PHP_EOL;

            }
                
            
             
        }
    }
}
