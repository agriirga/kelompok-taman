<?php

use Illuminate\Database\Seeder;
use App\mUserDivisi;
use App\mUserJabatan;

use App\Model\Ems\mDivisi;
use App\Model\Ems\mJabatan;
use App\Model\Ems\mDivLevel;

class InkaSyncStoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // divisi (lvl 2), dept (lvl 3)
        $divisi_inka = mDivisi::where('is_virtual',0)
            ->where('div_code','like','INKA%')
            ->whereIn('level',[2,3])->get();
        
        foreach($divisi_inka as $key => $div){
            echo '-----------------'. PHP_EOL;
            echo $key .").  ". $div . PHP_EOL;

            $user_divisi  = mUserDivisi::where('division_code', $div->div_code)->first();
            if(!$user_divisi){
                $user_divisi = mUserDivisi::create([
                    'division_name' => $div->div_name,
                    'division_code' => $div->div_code,
                    // 'parent_id' => null
                    'kadiv_nip' => $div->head_nip,
                    'level' => $div->level,
                    'ems_id' => $div->id,
                    'ems_parent_id' => $div->parent_id
                ]);
            }else{
                $user_divisi->update([
                    'division_name' => $div->div_name,
                    'division_code' => $div->div_code,
                    // 'parent_id' => null
                    'kadiv_nip' => $div->head_nip,
                    'level' => $div->level,
                    'ems_id' => $div->id,
                    'ems_parent_id' => $div->parent_id                    
                ]);
            }


        }

    }
}
