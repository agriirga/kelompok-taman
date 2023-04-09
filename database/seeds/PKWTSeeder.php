<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Role;
use App\vKeshcDataPribadi;
use Carbon\Carbon;

class PKWTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/Data PKWT 02 NOPEMBER 2020 buat IT.xls', function($reader){
            //options
        })->get();

        foreach($rows as $row)
        {
            $guestRole = Role::where('name','guest')->first();

           if(!$guestRole){
                $guestRole = new Role();
                $guestRole->name = "guest";
                $guestRole->display_name = "Guest";
                $guestRole->save();
           }
           
            $emp = vKeshcDataPribadi::select('NAME','REGNO','IDNO','LOCATION',
                                            'BIRTHDAY','EMAIL','SEX','ALAMAT','CATATAN')
                ->where('REGNO', $row['nip'])->first();

            $ultah = Carbon::parse($emp->BIRTHDAY)->format('dmY');

            $user = User::where('nip', $row['nip'])->first();

            if(!$user){
                $user = new User();
                $user->name = trim($emp->NAME);
                $user->nik = trim($emp->IDNO);
                $user->nip = trim($emp->REGNO);
                $user->tempat_lahir = trim($emp->LOCATION);
                $user->tgl_lahir = Carbon::parse($emp->BIRTHDAY)->format('d/m/Y');
                $user->jenis_kelamin = trim($emp->SEX);
                // $user->status_nikah = $row['status_pernikahan'];
                $user->agama = $row['agama'];
                $user->alamat = trim($emp->ALAMAT);
                $user->email = trim($emp->EMAIL);
                $user->no_telp = trim($emp->CATATAN);
                $user->user_type_id = 1;
                $user->verified = 1;
                $user->password = bcrypt($ultah);
                $user->save();
                $user->attachRole($guestRole);

                echo('Create ' .  $user->name). PHP_EOL;
            }else{
                $user->name = trim($emp->NAME);
                $user->nik = trim($emp->IDNO);
                $user->nip = trim($emp->REGNO);
                $user->tempat_lahir = trim($emp->LOCATION);
                $user->tgl_lahir = Carbon::parse($emp->BIRTHDAY)->format('d/m/Y');;
                $user->jenis_kelamin = trim($emp->SEX);
                // $user->status_nikah = $row['status_pernikahan'];
                $user->agama = $row['agama'];
                $user->alamat = trim($emp->ALAMAT);
                $user->email = trim($emp->EMAIL);
                $user->no_telp = trim($emp->CATATAN);
                $user->user_type_id = 1;
                $user->verified = 1;
                $user->password = bcrypt($ultah);
                $user->save();

                echo('Update ' .  $user->name). PHP_EOL;
            }

            
        }
    }
}
