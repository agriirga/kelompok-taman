<?php

use Illuminate\Database\Seeder;

use App\Jabatan;
use App\Korelasi;

class CsJabatanFixSeeder extends Seeder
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
            if($row->kode_jabatan != 71)
                continue;

                
            if(($row->level || $row->report_to) && !$row->is_top_head){
                echo($key .'--------->'.PHP_EOL.$row) . PHP_EOL;
                $jabatan = Jabatan::where('kode_jabatan', $row->kode_jabatan)->first(); 

                if($jabatan){
                    // dd($jabatan);   
                    'LEVEL : '. PHP_EOL;
                    echo $row->level; 

                    'REPORT TO : '. PHP_EOL;
                    
                    echo $row->report_to;

                    $flag_update = false;

                    if($row->level){
                        // $jabatan->update([
                        //     'level' => $row->level
                        // ]);

                        $jabatan->level = intval($row->level);
                        $status = $jabatan->save();


                        $flag_update = true;
                    }

                    if($row->report_to){
                        // $jabatan->update([
                        //     'report_to' => $row->report_to
                        // ]);

                        $jabatan->report_to = intval($row->report_to);
                        $jabatan->save();

                        // dd($row, $jabatan);
                        

                        $flag_update = true;
                    }

                    if($flag_update){
                        echo '------------UPDATED-------------' . PHP_EOL;
                        echo $jabatan .PHP_EOL;

                        $jabata_update = Jabatan::where('kode_jabatan', $row->kode_jabatan)->first();
                        dd($jabata_update);

                    }
                        
                } 
            }
            else
                continue;

            
             
        }
        
    }
}
