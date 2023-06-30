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
            $user = User::where('email', $row->username)->first();
            
            if(!$user)
                break;


            /*$user->update([
                'name' => $row->nama,
                'email' => $row->username,
                'password' => bcrypt('taman')
            ]);*/

            $user_id = intval($row->user_id);
            // dd($user_id);
            $jatah = JatahJamaahTaman::where('user_id', $user->id)->first();

            // dd($jatah);
            if(!$jatah){

               $jatah = JatahJamaahTaman::create([
                    'user_id' => $user->id,
                    'nilai_organisasi' => $row->organisasi,
                    'nilai_dhuafa' => $row->dhuafa,
                    'nilai_pembinaan_generus' => $row->pembinaan_generus,
                    'nilai_bata_merah' => $row->bata_merah,
                    'nilai_beras_pondok' => $row->beras_pondok,
                    'nilai_sodaqoh_kegiatan'=> $row->sodaqoh_kegiatan,
                    'nilai_peramutan_masjid' => $row->peramutan_masjid,
                    'nilai_ckm' => $row->ckm     
                ]);

                echo $jatah .PHP_EOL;
            }
            else{
                $jatah->update([
                    'user_id' => $user->id,
                    'nilai_organisasi' => $row->organisasi,
                    'nilai_dhuafa' => $row->dhuafa,
                    'nilai_pembinaan_generus' => $row->pembinaan_generus,
                    'nilai_bata_merah' => $row->bata_merah,
                    'nilai_beras_pondok' => $row->beras_pondok,
                    'nilai_sodaqoh_kegiatan'=> $row->sodaqoh_kegiatan,
                    'nilai_peramutan_masjid' => $row->peramutan_masjid,
                    'nilai_ckm' => $row->ckm     
                ]);
            }

            echo $jatah . PHP_EOL;
            
         
        }
    }
}
