<?php

use Illuminate\Database\Seeder;
use App\User;
use App\tPendidikanFormal;
use App\Role;

class RegisteredUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $registered = tPendidikanFormal::select('user_id')->get();
        $registered_user = User::whereIn('id',$registered->pluck('user_id'))->get();


        // dd($registered_user->count());


        $registeredRole = Role::where('name','register')->first();

        if(!$registeredRole){
             $registeredRole = new Role();
             $registeredRole->name = "register";
             $registeredRole->display_name = "User Pendaftar";
             $registeredRole->save();
        }

        foreach($registered_user as $user){
            echo $user->name . PHP_EOL;

            try{
                
                if(!$user->hasRole($registeredRole)){
                    $user->attachRole($registeredRole);

                    echo 'Registered User :' . $user->name.PHP_EOL;
                }
            }catch(Exception $ex){
                echo $ex.PHP_EOL;
            }
        }

    }
}
