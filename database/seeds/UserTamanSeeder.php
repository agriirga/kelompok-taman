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
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/user_taman.xlsx', function($reader){
            //options
        })->get();
        
        $i= 0;
        foreach($rows as $row)
        {

            // dd($row);
            $user_id = intval($row->user_id);
            // dd($user_id);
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
            
         
        }
    }
}
