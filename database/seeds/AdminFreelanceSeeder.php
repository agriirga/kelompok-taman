<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Role;

class AdminFreelanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin_freelance = Role::where('name','admin_freelance')->first();

           if(!$admin_freelance){
                $admin_freelance = new Role();
                $admin_freelance->name = "admin_freelance";
                $admin_freelance->display_name = "Admin Freelance";
                $admin_freelance->save();

                echo 'CREATE ROLE ' . $admin_freelance->name .PHP_EOL;
           }

        $admin = User::where('nik', '777777777')->first();

        if(!$admin){
            $admin = new User();
            $admin->name = 'Admin Freelance';
            $admin->email = "admin_freelance@inka.co.id";
            $admin->nip = 777777777;
            $admin->password = bcrypt('rahasia');
            $admin->user_type_id = 1; 
            $admin->nik = 777777777; 
            $admin->tempat_lahir = 'MADIUN';
            $admin->tgl_lahir = '1990/01/01';
            $admin->jenis_kelamin = 'L';
            $admin->status_nikah = '-';
            $admin->agama = '-';
            $admin->alamat = '-';
            $admin->kode_pos = '-';
            $admin->verified = 1;
            $admin->save();
            $admin->attachRole($admin_freelance);

            echo 'CREATE user ' . $admin->name .PHP_EOL;
        }
    }
}
