<?php

use Illuminate\Database\Seeder;
use App\Model\mAttachmentType;

class mDocTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $document_code = ['IJS','KTP','BHS','TRN','ORG','WRK','FTO','PIN','KOM','PER','SKCK','SSH','ANN','FREELANCER_PROPOSAL',
        'FREELANCER_JOB','FREELANCER_CONTRACT','FREELANCER_UPLOAD','FREELANCER_NPWP','KEU_PAYMENT','FREELANCER_PI','FREELANCER_SP'];
        
        $document_name = ['Ijasah','Kartu Tanda Penduduk','Sertifikat Bahasa',
                        'Sertifikat Pelatihan','Organisasi','Pengalaman Kerja',
                        'Foto','Pakta Integritas','Surat Rekomendasi','Surat Pernyataan',
                        'SKCK','Surat Sehat','Pengumuman','Freelancer-Proposal MRP',
                        'Freelancer-Job Description','Freelancer-CONTRACT','Freelancer-Upload',
                        'Freelancer-NPWP','Keu PAYMENT','Freelancer-Pakta Integritas','Freelancer-Surat Perjanjian'];

        foreach($document_code as $key => $doc){
            $att_type = mAttachmentType::where('document_code', $doc)->first();


            if(!$att_type){
                $att_type = mAttachmentType::create([
                    'document_code' => $doc,
                    'document_name' => $document_name[$key]
                ]);

                echo('Create ' .  $att_type->document_name). PHP_EOL;

            }else{
                $att_type->update([
                    'document_code' => $doc,
                    'document_name' => $document_name[$key]
                ]);

                echo('Update ' .  $att_type->document_name). PHP_EOL;
            }

        }
    }
}
