<?php

use Illuminate\Database\Seeder;
use App\JatahJamaahTaman;

class JatahTamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/jatah_user_taman.xlsx', function($reader){
            //options
        })->get();
        
        $i= 0;
        foreach($rows as $row)
        {
            // dd($row);

            $user_id = intval($row->user_id);
            // dd($user_id);
            $jatah = JatahJamaahTaman::where('user_id', $user_id)->first();
            if(!$jatah){

                /* // $table->string('komponen');
            $table->double('nilai_jatah_daerah');
            $table->double('nilai_dpd_ldii_jatim');
            $table->double('nilai_sepeda_motor');
            $table->double('nilai_jatah_desa');
            $table->double('nilai_jatah_dapur'); */
                $jatah = JatahJamaahTaman::create([
                    'user_id' => $row->user_id,
                    'nilai_jatah_daerah' => $row->daerah,
                    'nilai_dpd_ldii_jatim' => $row->dpd_ldii_jatim,
                    'nilai_sepeda_motor' => $row->sepeda_motor,
                    'nilai_jatah_desa' => $row->jatah_desa,
                    'nilai_jatah_dapur' => $row->jatah_dapur,
                    
                    
                ]);
            }else{
                $jatah->update([
                    'user_id' => $row->user_id,
                    'nilai_jatah_daerah' => $row->daerah,
                    'nilai_dpd_ldii_jatim' => $row->dpd_ldii_jatim,
                    'nilai_sepeda_motor' => $row->sepeda_motor,
                    'nilai_jatah_desa' => $row->jatah_desa,
                    'nilai_jatah_dapur' => $row->jatah_dapur,
                    
                ]);
            }

            echo $jatah . PHP_EOL;
            
         
        }
    }
}
