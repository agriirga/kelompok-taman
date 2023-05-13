<?php

use Illuminate\Database\Seeder;
use App\JatahJamaahTaman;
use App\User;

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

        // dd($rows);
        
        $i= 0;
        foreach($rows as $row)
        {
            $user = User::where('email', $row->user_id)->first();
            
            if(!$user)
                break;


            $user->update([
                'name' => $row->nama
            ]);
            $user_id = intval($row->user_id);
            // dd($user_id);
            $jatah = JatahJamaahTaman::where('user_id', $user_id)->first();

            // dd($jatah);
            if(!$jatah){

               $jatah = JatahJamaahTaman::create([
                    'user_id' => $row->user_id,
                    'nilai_anak_yatim' => $row->anak_yatim,
                    'nilai_dhuafa' => $row->dhuafa,
                    'nilai_ppg' => $row->ppg,
                    'nilai_bata_merah' => $row->bata_merah,
                    'nilai_beras_pondok' => $row->beras_pondok,
                    'nilai_sodaqoh_kegiatan'=> $row->sodaqoh_kegiatan,
                    'nilai_jatah_daerah' => $row->daerah,
                    'nilai_dpd_ldii_jatim' => $row->dpd_ldii_jatim,
                    'nilai_sepeda_motor' => $row->sepeda_motor,
                    'nilai_jatah_desa' => $row->jatah_desa,
                    'nilai_jatah_dapur' => $row->jatah_dapur     
                ]);
            }
            else{
                $jatah->update([
                    // 'user_id' => $row->user_id,
                    'nilai_anak_yatim' => $row->anak_yatim,
                    'nilai_dhuafa' => $row->dhuafa,
                    'nilai_ppg' => $row->ppg,
                    'nilai_bata_merah' => $row->bata_merah,
                    'nilai_beras_pondok' => $row->beras_pondok,
                    'nilai_sodaqoh_kegiatan'=> $row->sodaqoh_kegiatan,
                    'nilai_jatah_daerah' => $row->daerah,
                    'nilai_dpd_ldii_jatim' => $row->dpd_ldii_jatim,
                    'nilai_sepeda_motor' => $row->sepeda_motor,
                    'nilai_jatah_desa' => $row->jatah_desa,
                    'nilai_jatah_dapur' => $row->jatah_dapur
                ]);
            }

            echo $jatah . PHP_EOL;
            
         
        }
    }
}
