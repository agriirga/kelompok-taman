<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Role;

class AdminRekrutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
     
        $guestRole = Role::where('name','guest')->first();

           if(!$guestRole){
                $guestRole = new Role();
                $guestRole->name = "guest";
                $guestRole->display_name = "Guest";
                $guestRole->save();
           }

           $superAdminrole = Role::where('name','admin')->first();

           if(!$superAdminrole){
                $superAdminrole = new Role();
                $superAdminrole->name = "admin";
                $superAdminrole->display_name = "Admin";
                $superAdminrole->save();
           }

           $adminrole = Role::where('name','super_admin')->first();

           if(!$adminrole){
                $adminrole = new Role();
                $adminrole->name = "super_admin";
                $adminrole->display_name = "Super Admin";
                $adminrole->save();
           }

           $adminUser = User::where('nip', '991200022')->first();
            if(!$adminUser){
                $user = new User();
                $user->name = $superAdminrole->name;
                $user->email = "admin@inka.com";
                $user->nip = 991200022;
                $user->password = bcrypt('@20karir20@');
                $user->user_type_id = $superAdminrole->id; 
                $user->nik = 991200022; 
                $user->tempat_lahir = 'MADIUN';
                $user->tgl_lahir = '1990/01/01';
                $user->jenis_kelamin = 'P';
                $user->status_nikah = '-';
                $user->agama = '-';
                $user->alamat = '-';
                $user->kode_pos = '-';
                $user->verified = 1;
                $user->save();
                $user->attachRole($superAdminrole);
            }else{
                 $adminUser->password = bcrypt('@20karir20@');
                 $adminUser->save();
            }

            $adminsdm = User::where('nip', '111111111')->first();
            if(!$adminsdm){
               $user = new User();
               $user->name = "Admin SDM";
               $user->email = "adminsdm@inka.com";
               $user->nip = 111111111;
               $user->password = bcrypt('@20sdmadmin20@');
               $user->user_type_id = $superAdminrole->id; 
               $user->nik = 111111111; 
               $user->tempat_lahir = 'MADIUN';
               $user->tgl_lahir = '1990/01/01';
               $user->jenis_kelamin = 'P';
               $user->status_nikah = '-';
               $user->agama = '-';
               $user->alamat = '-';
               $user->kode_pos = '-';
               $user->verified = 1;
               $user->save();
               $user->attachRole($superAdminrole);
           }else{
                $adminsdm->name = "Admin SDM";
                $adminsdm->password = bcrypt('@20sdmadmin20@');
                $adminsdm->save();
           }
    }
}
