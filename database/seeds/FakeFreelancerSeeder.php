<?php

use Illuminate\Database\Seeder;
// use Faker\Generator as Faker;
use App\User;
use App\Role;

class FakeFreelancerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $freelanceRole = Role::where('name','freelance')->first();
        $faker = Faker\Factory::create();


        for($i = 1;$i<=10;$i++){
            $user_freelance = new User();
            $user_freelance->name = $faker->name;
            $user_freelance->email = $faker->unique()->safeEmail;
            $user_freelance->nip = 661100000 + $i;
            $user_freelance->password = bcrypt('rahasia');
            $user_freelance->user_type_id = $freelanceRole->id; 
            $user_freelance->nik = 661100000 + $i; 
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



    }
}
