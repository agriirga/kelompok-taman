<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailLaporan;
use App\tLaporan;
use App\tResponseLaporan;
use Carbon\Carbon;

class NotifMailLaporan implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $laporan_id;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($laporan_id)
    {
        $this->laporan_id = $laporan_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
    
        $wbs_data = tLaporan::with('kategori')->find($this->laporan_id);
        $mail_to = $wbs_data->user_email;
       
        if(!is_null($wbs_data->nama_terlapor_2))
            $terlapor = 'Nama Terlapor : &nbsp; '.$wbs_data->nama_terlapor_1 .','. $wbs_data->nama_terlapor_2;
        else
            $terlapor = 'Nama Terlapor : &nbsp; '.$wbs_data->nama_terlapor_1;
            
        $laporan = 
            'Laporan tersampaikan !! <br>' . 
            'Kategori : &nbsp;'. $wbs_data->kategori->deskripsi_kategori. '<br>'. 
            'di : &nbsp;'.$wbs_data->tempat_kejadian .'<br>'. 
            'pada: &nbsp; ' . $wbs_data->waktu_kejadian . '<br>' 
            //.'Nama Terlapor : '. $wbs_data->nama_terlapor_1. ','. $wbs_data->nama_terlapor_2.'<br>'
            . $terlapor . '<br>'
            .'<p>'.$wbs_data->chronology_description . '</p>' .'<br>';

        $list_response = tResponseLaporan::with('doc_status')
                ->where('tlaporan_id', $this->laporan_id)->get();

        try{
            Mail::to($mail_to)
            // ->cc('whistleblowing@inka.co.id')    
            ->send(new MailLaporan($laporan, $list_response));
            

        }catch(Exception $e){
            echo('Error send mail' .  $e). PHP_EOL;
        }
    }
}
