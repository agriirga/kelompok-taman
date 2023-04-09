<?php

use Illuminate\Database\Seeder;
use App\mUserDivisi;
use App\mUserJabatan;
use App\User;
use App\Role;

use App\Model\Ems\mDivisi;
use App\Model\Ems\mJabatan;
use App\Model\Ems\mDivLevel;
use App\Model\Ems\mUser;

class InkaSyncPejabatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ada pejabat nya 
        $user_divisi  = mUserDivisi::whereNotNull('kadiv_nip')->get();

        $userInkaRole = Role::where('name','user_inka')->first();

        if(!$userInkaRole){
             $userInkaRole = new Role();
             $userInkaRole->name = "user_inka";
             $userInkaRole->display_name = "User INKA";
             $userInkaRole->save();

             echo 'CREATE ROLE ' . $userInkaRole->name .PHP_EOL;
        }
        
        $list_kadiv_nip = array();
        foreach($user_divisi as $div){

            $kadiv_nip  = $div->kadiv_nip;
            array_push($list_kadiv_nip, $kadiv_nip);
            $user = $this->createUpdateUser($div, $userInkaRole);
            
        }

        $list_pejabat_inactive = $this->removeAksesInactiveUser($list_kadiv_nip, $userInkaRole);

        dd($list_kadiv_nip, $list_pejabat_inactive);
    }

    public function createUpdateUser($div, $userInkaRole){
        $kadiv_nip  = $div->kadiv_nip;
        // array_push($list_kadiv_nip, $kadiv_nip);
        
        // car user nya, update create 
        $ems_user = mUser::where('nip', $kadiv_nip)->first();
        $user = User::where('nip',$kadiv_nip)->first();

        if(!$user){
            
            $user = User::create([
                'name' => $ems_user->name,
                'nip' => $ems_user->nip,
                'nik' => $ems_user->nip,
                'user_type_id' => $userInkaRole->id,
                'verified' => 1,
                // 'tempat_lahir' => $ems_user->nip,                    
                'email' => $ems_user->email,
                'password' => bcrypt('rahasia'),
                'div_id' => $div->id

            ]);

            echo 'CREATED' . PHP_EOL;


        }else{
            $user->update([
                'name' => $ems_user->name,
                'nip' => $ems_user->nip,
                'nik' => $ems_user->nip,
                'verified' => 1,
                'user_type_id' => $userInkaRole->id,
                // 'tempat_lahir' => $ems_user->nip,                    
                'email' => $ems_user->email,
                'password' => bcrypt('rahasia'),
                'div_id' => $div->id
            ]);

            
            echo 'UPDATED' . PHP_EOL;
        }

        $has_role = $user->hasRole($userInkaRole);
        if(!$has_role){
         
            try{
                $user->attachRole($userInkaRole);
        
            }catch(Exception $e){
                // continue;
                echo $e . PHP_EOL;
            }
        }
        return $user;
    }

    public function removeAksesInactiveUser($list_kadiv_nip, $userInkaRole){
        $pejabat_inactive = User::whereNotNull('div_id')->whereNotIn('nip', $list_kadiv_nip)->get();
        $list_pejabat = array();

        foreach($pejabat_inactive as $inactive){
            $inactive->update([
                'div_id' => null
            ]);

            $has_role = $user->hasRole($userInkaRole);
            if($has_role){
                $user->detachRole($userInkaRole);
            }

            $inactive->detachRole($userInkaRole);
            array_push($list_pejabat, $inactive->nip);
        }
        return $list_pejabat;
    }
}
