<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Role;

class UserFreelanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $keuRole = Role::where('name','keu')->first();


        if(!$keuRole){
             $keuRole = new Role();
             $keuRole->name = "keu";
             $keuRole->display_name = "KEU";
             $keuRole->save();

             echo 'CREATE ROLE ' . $keuRole->name .PHP_EOL;
        }


        $user_keu = User::where('nik', '999999998')->first();

        if(!$user_keu){
            $user_keu = new User();
            $user_keu->name = 'KEU';
            $user_keu->email = "keu@inka.com";
            $user_keu->nip = 999999998;
            $user_keu->password = bcrypt('rahasia');
            $user_keu->user_type_id = $keuRole->id; 
            $user_keu->nik = 999999998; 
            $user_keu->tempat_lahir = 'MADIUN';
            $user_keu->tgl_lahir = '1990/01/01';
            $user_keu->jenis_kelamin = 'L';
            $user_keu->status_nikah = '-';
            $user_keu->agama = '-';
            $user_keu->alamat = '-';
            $user_keu->kode_pos = '-';
            $user_keu->verified = 1;
            $user_keu->save();
            $user_keu->attachRole($keuRole);

            echo 'CREATE user ' . $user_keu->name .PHP_EOL;
        }

        /*
        $userInkaRole = Role::where('name','user_inka')->first();

           if(!$userInkaRole){
                $userInkaRole = new Role();
                $userInkaRole->name = "user_inka";
                $userInkaRole->display_name = "User INKA";
                $userInkaRole->save();

                echo 'CREATE ROLE ' . $userInkaRole->name .PHP_EOL;
           }

        $freelanceRole = Role::where('name','freelance')->first();

           if(!$freelanceRole){
                $freelanceRole = new Role();
                $freelanceRole->name = "freelance";
                $freelanceRole->display_name = "Freelance";
                $freelanceRole->save();

                echo 'CREATE ROLE ' . $freelanceRole->name .PHP_EOL;
           }

        $mrpRole = Role::where('name','mrp')->first();

           if(!$mrpRole){
                $mrpRole = new Role();
                $mrpRole->name = "mrp";
                $mrpRole->display_name = "Mrp";
                $mrpRole->save();

                echo 'CREATE ROLE ' . $mrpRole->name .PHP_EOL;
           }

        $user_freelance = User::where('nik', '662000001')->first();

        if(!$user_freelance){
            $user_freelance = new User();
            $user_freelance->name = 'Anang Fajrial P';
            $user_freelance->email = "anang@gmail.com";
            $user_freelance->nip = 662000001;
            $user_freelance->password = bcrypt('rahasia');
            $user_freelance->user_type_id = $freelanceRole->id; 
            $user_freelance->nik = 662000001; 
            $user_freelance->tempat_lahir = 'MADIUN';
            $user_freelance->tgl_lahir = '1990/01/01';
            $user_freelance->jenis_kelamin = 'L';
            $user_freelance->status_nikah = '-';
            $user_freelance->agama = '-';
            $user_freelance->alamat = '-';
            $user_freelance->kode_pos = '-';
            $user_freelance->verified = 1;
            $user_freelance->save();
            $user_freelance->attachRole($freelanceRole);

            echo 'CREATE user ' . $user_freelance->name .PHP_EOL;
        }

        $user_inka = User::where('nik', '990900002')->first();
        
        if(!$user_inka){
            $user_inka = new User();
            $user_inka->name = 'Agus Kurniawan';
            $user_inka->email = "ak@inka.com";
            $user_inka->nip = 990900002;
            $user_inka->password = bcrypt('rahasia');
            $user_inka->user_type_id = $userInkaRole->id; 
            $user_inka->nik = 990900002; 
            $user_inka->tempat_lahir = 'MADIUN';
            $user_inka->tgl_lahir = '1990/01/01';
            $user_inka->jenis_kelamin = 'L';
            $user_inka->status_nikah = '-';
            $user_inka->agama = '-';
            $user_inka->alamat = '-';
            $user_inka->kode_pos = '-';
            $user_inka->verified = 1;
            $user_inka->save();
            $user_inka->attachRole($userInkaRole);

            echo 'CREATE user ' . $user_inka->name .PHP_EOL;
        }

        $user_mrp = User::where('nik', '999999999')->first();
        
        if(!$user_mrp){
            $user_mrp = new User();
            $user_mrp->name = 'MRP';
            $user_mrp->email = "mrp@inka.com";
            $user_mrp->nip = 999999999;
            $user_mrp->password = bcrypt('rahasia');
            $user_mrp->user_type_id = $mrpRole->id; 
            $user_mrp->nik = 999999999; 
            $user_mrp->tempat_lahir = 'MADIUN';
            $user_mrp->tgl_lahir = '1990/01/01';
            $user_mrp->jenis_kelamin = 'L';
            $user_mrp->status_nikah = '-';
            $user_mrp->agama = '-';
            $user_mrp->alamat = '-';
            $user_mrp->kode_pos = '-';
            $user_mrp->verified = 1;
            $user_mrp->save();
            $user_mrp->attachRole($mrpRole);

            echo 'CREATE user ' . $user_mrp->name .PHP_EOL;
        }
        */
    }
}
