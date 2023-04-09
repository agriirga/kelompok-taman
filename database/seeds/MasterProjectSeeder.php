<?php


use Illuminate\Database\Seeder;
use App\mProject;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class MasterProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $filename = env('SEEDER_PROJECT_SAP');
        $path = "storage/app/sap/" . $filename;

        $rows = Excel::selectSheetsByIndex(0)->load($path, function($reader){
            //options
        })->get();

        // dd($rows);

        $rowRules = [
            'project_code' => 'required',
            'project_description' => 'required',
            // 'start_date' => 'required',
            // 'finish_date' => 'required',
            // 'flag_active' => 'required'
        ];

        foreach($rows as $key =>  $row)
        {
            echo $key .PHP_EOL;
            $created = 0;
            $updated = 0;
           
            try{
                // echo $key. PHP_EOL;
            	// $explode_start_date = explode('.', $row['start_date']);
            	// $new_start_date = $explode_start_date[2].'-'.$explode_start_date[1].'-'.$explode_start_date[0];

            	// $explode_finish_date = explode('.', $row['finish_date']);
            	// $new_finish_date = $explode_finish_date[2].'-'.$explode_finish_date[1].'-'.$explode_finish_date[0];

                $project = mProject::where('project_code', $row['project'])->first();

                // dd($row['project']);


                if(!$project){
                    // echo 'CREATE' . PHP_EOL;
                    $project = mProject::create([
                        'project_code' => $row['project'], 
                        'project_description' => $row['description'],
                        // 'start_date' => $row['start_date'],
                        // 'finish_date' => $row['finish_date'],
                        // 'is_active' => $row['flag_active'] == 'Y' ? 1:0 
                    ]);

                    $created++;
                }else{
                    // echo 'UPDATE' . PHP_EOL;
                    
                    $project->update([
                        'project_code' => $row['project'], 
                        'project_description' => $row['description'],
                        // 'start_date' => $row['start_date'],
                        // 'finish_date' => $row['finish_date'],
                        // 'is_active' => $row['flag_active'] == 'Y' ? 1:0
                    ]);

                    $updated++;
                }
                 
            } 

            catch(Exception $e){
                // dd($e);
                continue;
            } 
        }

        echo 'CREATE / UPDATE : '. $created.'/' . $updated.PHP_EOL; 
    
    }
}
