<?php

use Illuminate\Database\Seeder;
use App\User;

class UserTamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*$rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/user_taman.xlsx', function($reader){
            //options
        })->get();
        
        $i= 0;

        foreach($rows as $row)
        {

            $user_id = intval($row->user_id);
            $user = User::where('email', $user_id)->first();
            if(!$user){
                $user = User::create([
                    'name' => $row->nama,
                    'email' => $user_id,
                    'password' => $user_id . '@taman',
                    'verified' => 1
                ]);
            }else{
                $user->update([
                    'name' => $row->nama,
                    'email' => $user_id,
                    'password' => bcrypt($user_id . '@taman'),
                    'verified' => 1
                ]);
            }

            echo $user . PHP_EOL;
            
         
        }*/

        // set kode pengguna

        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/kode_pengguna.xls', function($reader){
            //options
        })->get();
        
        $i= 0;

        foreach($rows as $row){
            $user = User::where('username', $row->username)->first();
            
            if($user){
                // $user->nik = $row->nik;
                // $user->password = bcrypt('password' . $row->nik);
                // $user->save();
                $user->update([
                    'nik' => $row->nik,
                    'password' => bcrypt('taman' . $row->nik)
                ]);

                /*
                if($row->pengurus)
                {
                    $user->update([
                        'nik' => $row->nik,
                        'password' => bcrypt('taman' . $row->nik)
                    ]);

                    echo "Pengurus: ". $user->name . '-'. $user->nik . PHP_EOL;

                }else{
                    $user->update([
                        'nik' => $row->nik,
                        // 'password' => bcrypt('taman' . $row->nik)
                    ]);

                    echo "Bukan Pengurus: ". $user->name . PHP_EOL;
                }*/

                echo "Kode: ". $user->nik . PHP_EOL;
            }else{
                echo "User not Found: ". $row->username . PHP_EOL;
            }

        }



    }
}
