<?php

use Illuminate\Database\Seeder;
use App\mStatusLaporan;

class StatusLaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $status_desc = ['Draft','Laporan Ditolak','Laporan Diterima',
            'Laporan Dalam Proses','Laporan Selesai'];
        
        $status_code = ['DR','NA','S','P','D'];

        foreach($status_desc as $key => $status){
            $doc_status = new mStatusLaporan();
            $doc_status->description = $status;
            $doc_status->code = $status_code[$key];
            $doc_status->save();
        }
    }
}
