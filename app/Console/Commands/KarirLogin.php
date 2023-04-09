<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MailKarirGenerator;
use Carbon\Carbon;
use Excel;

class KarirLogin extends Command
{
    private $karir_generator;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'karir:pengumuman';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Pengumuman Untuk Email dan Password yang digunakan login Karir';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(MailKarirGenerator $mailgen)
    {
        $this->karir_generator = $mailgen;
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        // $rows = Excel::selectSheetsByIndex(0)->load('/public/seeder_file/Data PKWT 02 NOPEMBER 2020 buat IT.xls', function($reader){
        //     //options
        // })->first();
        // dd($rows);

        $nama = [
            
            'ANANG FAJRIAL PRATHAMA',
            
        ]; 

        $email = [
            
            'anang.fajrialmi@gmail.com',
            
        ];
        // dd($nama, $email);
        foreach($nama as $key=>$child){
            $this->karir_generator->infoKarir($email[$key],$child);
        }
    }
}
