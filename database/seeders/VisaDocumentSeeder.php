<?php

namespace Database\Seeders;

use App\Models\VisaDocument;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisaDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visa_documents = array(
            array('id' => '1','visa_id' => '1','name' => 'doc name','documents' => 'document-1.pdf','created_at' => '2024-05-08 05:21:10','updated_at' => '2024-05-08 05:21:10'),
            array('id' => '2','visa_id' => '1','name' => 'doc name','documents' => 'document-2.pdf','created_at' => '2024-05-08 05:21:10','updated_at' => '2024-05-08 05:21:10'),
            array('id' => '3','visa_id' => '1','name' => 'doc name another','documents' => 'document-1.jpg','created_at' => '2024-05-08 05:21:10','updated_at' => '2024-05-08 05:21:10'),
            array('id' => '4','visa_id' => '2','name' => 'doc name','documents' => 'document-1.png','created_at' => '2024-05-08 05:21:10','updated_at' => '2024-05-08 05:21:10'),
            array('id' => '5','visa_id' => '3','name' => 'Visa','documents' => 'upload/visa/documents/1836120240508061150.jpg','created_at' => '2024-05-08 06:11:50','updated_at' => '2024-05-08 06:11:50'),
            array('id' => '6','visa_id' => '3','name' => 'Visa','documents' => 'upload/visa/documents/6398920240508061150.jpeg','created_at' => '2024-05-08 06:11:50','updated_at' => '2024-05-08 06:11:50'),
            array('id' => '7','visa_id' => '2','name' => 'Dev Test','documents' => 'upload/visa/documents/5760720240508062944.jpg','created_at' => '2024-05-08 06:29:44','updated_at' => '2024-05-08 06:29:44'),
            array('id' => '8','visa_id' => '2','name' => 'Dev Test','documents' => 'upload/visa/documents/2217520240508062944.jpg','created_at' => '2024-05-08 06:29:44','updated_at' => '2024-05-08 06:29:44'),
            array('id' => '9','visa_id' => '2','name' => 'Dev Test','documents' => 'upload/visa/documents/7575020240508062944.jpeg','created_at' => '2024-05-08 06:29:44','updated_at' => '2024-05-08 06:29:44'),
            array('id' => '10','visa_id' => '3','name' => 'New Document','documents' => 'upload/visa/documents/4810820240508083939.jpg','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '11','visa_id' => '3','name' => 'New Document','documents' => 'upload/visa/documents/7016820240508083939.jpg','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '12','visa_id' => '3','name' => 'New Document','documents' => 'upload/visa/documents/5430520240508083939.pdf','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39')
        );

        foreach ($visa_documents as $visa_document) {
            VisaDocument::create($visa_document);
        }
          
    }
}
