<?php

use Illuminate\Database\Seeder;
use App\tFaqQuestion;
use App\tFaqAnswer;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       
        
        $questions = ["Apakah aplikasi Whistle Blowing System (WBS) PT Industri Kereta Api (Persero)?",
                    "Apakah kerahasiaan identitas saya sebagai pengadu/pelapor terjaga?"];
        $answers = ["Aplikasi yang disediakan oleh PT INKA (Persero) bagi Anda yang memiliki 
                    informasi dan ingin melaporkan suatu perbuatan berindikasi pelanggaran 
                    yang dilakukan oleh INSAN INKA.",
                    "............................................"];

        
        $i=0;
        foreach($questions as $question){
            // insert question
            $q = new tFaqQuestion();
            $q->sort_priority = $i +1;
            $q->question = $question;
            $q->question_creator_id = 1; // default user
            $q->save();
            
            //insert answer
            $a = new tFaqAnswer();
            $a->question_id = $q->id;
            $a->sort_priority = $i+1;
            $a->answer = $answers[0];
            $a->answer_creator_id = 1 ;// default user
            $a->save();

            $i++;
        }

    }
}
