<?php

use Illuminate\Database\Seeder;
use App\mFreelanceSkill;

class MasterSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $skill_code = ['INVENTOR','3D','VAULT'];
        $skill_desc = ['Design Inventor', 'Design 3D','Design Vault'];

        foreach($skill_code as $key => $skill){
            $p = mFreelanceSkill::where('skill_code', $skill)->first();

            if(!$p){
                $p = mFreelanceSkill::create([
                    'skill_code' => $skill,
                    'skill_description' => $skill_desc[$key]
                ]);
            }else{
                $p->update([
                    'skill_code' => $skill,
                    'skill_description' => $skill_desc[$key]
                    
                ]);
            }
        }
    }
}
