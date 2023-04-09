<?php

use Illuminate\Database\Seeder;
use App\tKategori;

class tKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $deskripsi_kategori = ['Penyalahgunaan dan Pemalsuan Data','Penyalahgunaan Jabatan','Pembocoran Rahasia',
        'Gratifikasi','Penyelewengan Uang','Penggelapan Aset','Pemerasan','Penipuan','Benturan Kepentingan',
        'Pelanggaran Etika dan Perbuatan Asusila','Korupsi','Pencurian','Kecurangan'];
        
        foreach($deskripsi_kategori as $key=>$kategori){
            $new_kategori = new tKategori();
            $new_kategori->deskripsi_kategori = $kategori;
            $new_kategori->save();
        }
    }
}
