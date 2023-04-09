<?php

use Illuminate\Database\Seeder;
use App\mFreelanceSkill;

class KeahlianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/MASTER_KEAHLIAN.xlsx', function($reader){
            //options
        })->get();
        
        $i= 0;
        foreach($rows as $row)
        {
            $skill = mFreelanceSkill::where('skill_code', $row->code)->first();

            if(!$skill){
                try{
                    $skill = mFreelanceSkill::create([
                        'skill_description' => $row['description'],
                        'skill_code' => $row['code'],
                    ]);

                    echo 'CREATE ' . $skill->skill_description .PHP_EOL;
                } 
    
                catch(Exception $e){
                     //ada yg sn nya double dd()
                    //  dd($e);
                    continue;
                }
                $i++;
            }  
        }
    }
}
