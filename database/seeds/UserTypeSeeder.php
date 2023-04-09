<?php

use Illuminate\Database\Seeder;
use App\mUserType;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user_type = ['USER_INKA','FREELANCE','MRP'];

        foreach($user_type as $type){
            $type_user = mUserType::where('types_description', $type)->first();
            // dd($type_user);
            if(!$type_user){
                $utype = new mUserType();
                $utype->types_description = $type;
                $utype->save();

                echo 'Create ' .  $utype->types_description . PHP_EOL;
            }
        }
    }
}
