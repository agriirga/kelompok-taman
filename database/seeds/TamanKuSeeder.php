<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Role;

class TamanKuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        // $KURole = Role::where('name','KU')->first();


        // if(!$KURole){
        //      $KURole = new Role();
        //      $KURole->name = "KU";
        //      $KURole->display_name = "KU Kelompok";
        //      $KURole->save();

        //      echo 'CREATE ROLE ' . $KURole->name .PHP_EOL;
        // }


        // $user_ku = User::where('email', '61001')->first();

        // if(!$user_ku){
        //     $user_ku = new User();
        //     $user_ku->name = 'KU KELOMPOK';
        //     $user_ku->email = "61001";
        //     // $user_keu->nip = 999999998;
        //     $user_ku->password = bcrypt('ku.taman@2023');
        //     // $user_keu->user_type_id = $KURole->id; 
        //     // $user_keu->nik = 999999998; 
        //     // $user_keu->tempat_lahir = 'MADIUN';
        //     // $user_keu->tgl_lahir = '1990/01/01';
        //     // $user_keu->jenis_kelamin = 'L';
        //     // $user_keu->status_nikah = '-';
        //     // $user_keu->agama = '-';
        //     // $user_keu->alamat = '-';
        //     // $user_keu->kode_pos = '-';
        //     $user_ku->verified = 1;
        //     $user_ku->save();
        //     $user_ku->attachRole($KURole);

        //     echo 'CREATE user ' . $user_ku->name .PHP_EOL;
        // }

        $SaRole = Role::where('name','SA')->first();


        if(!$SaRole){
             $SaRole = new Role();
             $SaRole->name = "SA";
             $SaRole->display_name = "Super Admin";
             $SaRole->save();

             echo 'CREATE ROLE ' . $SaRole->name .PHP_EOL;
        }


        $user_sa = User::where('email', '61002')->first();

        if(!$user_sa){
            $user_sa = new User();
            $user_sa->name = 'SA KELOMPOK';
            $user_sa->email = "61002";
            // $user_keu->nip = 999999998;
            $user_sa->password = bcrypt('sa.taman@2023');
            // $user_keu->user_type_id = $KURole->id; 
            // $user_keu->nik = 999999998; 
            // $user_keu->tempat_lahir = 'MADIUN';
            // $user_keu->tgl_lahir = '1990/01/01';
            // $user_keu->jenis_kelamin = 'L';
            // $user_keu->status_nikah = '-';
            // $user_keu->agama = '-';
            // $user_keu->alamat = '-';
            // $user_keu->kode_pos = '-';
            $user_sa->verified = 1;
            $user_sa->save();
            $user_sa->attachRole($SaRole);

            echo 'CREATE user ' . $user_sa->name .PHP_EOL;
        }
    }
}
