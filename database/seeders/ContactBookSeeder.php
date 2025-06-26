<?php

namespace Database\Seeders;

use App\Models\ContactBook;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contact_books = array(
            array('id' => '1','first_name' => 'Alamgir Kabir','last_name' => 'Roni','email' => 'kabir.swe@gmail.com','phone_no' => '+8801365874826','nid' => '1234567890123','address' => 'Dhaka, Bangladesh','date_of_birth' => '1990-06-26','gender' => 'Male','image' => NULL,'description' => 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.','created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '2','first_name' => 'G.M.','last_name' => 'Zesan','email' => 'zesan.bitscol7767@gmail.com','phone_no' => '+8801935641587','nid' => '2345678901234','address' => 'Dhaka, Bangladesh','date_of_birth' => '1999-12-31','gender' => 'Male','image' => 'upload/all-user/20240129060727.jpeg','description' => 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.','created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '3','first_name' => 'Foychal','last_name' => 'Ahmed','email' => 'albayanserviceqa@gmail.com','phone_no' => '+9689655 8360','nid' => '3456789012345','address' => 'Barka, Muscat, Sultanate of Oman','date_of_birth' => '1975-01-01','gender' => 'Male','image' => 'upload/all-user/20240821093218.jpeg','description' => 'In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.', 'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '4','first_name' => 'Belal','last_name' => 'Ahmed','email' => 'belal000bd@gmail.com','phone_no' => '+8801711853769','nid' => '4567890123456','address' => 'Dhaka, Bangladesh','date_of_birth' => '1975-01-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),

            // agent
            array('id' => '5','first_name' => 'Rahima','last_name' => 'Khatun','email' => 'rahima.khatun@gmail.com','phone_no' => '+8801711853762','nid' => '5678901234567','address' => 'Rajshahi, Bangladesh','date_of_birth' => '1990-03-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '6','first_name' => 'Salman','last_name' => 'Rahman','email' => 'salman.rahman@gmail.com','phone_no' => '+8801711853763','nid' => '6789012345678','address' => 'Sylhet, Bangladesh','date_of_birth' => '1988-04-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '7','first_name' => 'Badal','last_name' => 'Khan','email' => 'badal.khan@gmail.com','phone_no' => '+8801711853760','nid' => '7890123456789','address' => 'Dhaka, Bangladesh','date_of_birth' => '1985-01-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '8','first_name' => 'Jahelul','last_name' => 'Islam','email' => 'jahelul.islam@gmail.com','phone_no' => '+8801711853761','nid' => '8901234567890','address' => 'Chittagong, Bangladesh','date_of_birth' => '1980-02-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),

            //client
            array('id' => '9','first_name' => 'Nusrat','last_name' => 'Jahan','email' => 'nusrat.jahan@example.com','phone_no' => '+8801711853764','nid' => '9012345678901','address' => 'Khulna, Bangladesh','date_of_birth' => '1995-05-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '10','first_name' => 'Rakib','last_name' => 'Hasan','email' => 'rakib.hasan@example.com','phone_no' => '+8801711853765','nid' => '0123456789012','address' => 'Barisal, Bangladesh','date_of_birth' => '1975-06-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '11','first_name' => 'Farzana','last_name' => 'Parveen','email' => 'farzana.parveen@example.com','phone_no' => '+8801711853766','nid' => '1098765432109','address' => 'Rangpur, Bangladesh','date_of_birth' => '1983-07-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '12','first_name' => 'Imran','last_name' => 'Hossain','email' => 'imran.hossain@example.com','phone_no' => '+8801711853767','nid' => '2198765432108','address' => 'Comilla, Bangladesh','date_of_birth' => '1987-08-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '13','first_name' => 'Tasnim','last_name' => 'Akter','email' => 'tasnim.akter@example.com','phone_no' => '+8801711853768','nid' => '3298765432107','address' => 'Gazipur, Bangladesh','date_of_birth' => '1992-09-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '14','first_name' => 'Rasel','last_name' => 'Mahmud','email' => 'jahid.mahmud@example.com','phone_no' => '+8801719993770','nid' => '4398765432106','address' => 'Narayanganj, Bangladesh','date_of_birth' => '1981-10-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),

            //passenger
            array('id' => '15','first_name' => 'Mim','last_name' => 'Hossain','email' => 'mim.hossain@example.com','phone_no' => '+8801711853770','nid' => '5498765432105','address' => 'Tangail, Bangladesh','date_of_birth' => '1990-11-11','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '16','first_name' => 'Shahin','last_name' => 'Alam','email' => 'shahin.alam@example.com','phone_no' => '+8801711853771','nid' => '6598765432104','address' => 'Jamalpur, Bangladesh','date_of_birth' => '1986-12-12','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '17','first_name' => 'Lima','last_name' => 'Akter','email' => 'lima.akter@example.com','phone_no' => '+8801711853772','nid' => '7698765432103','address' => 'Mymensingh, Bangladesh','date_of_birth' => '1989-01-13','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '18','first_name' => 'Nasir','last_name' => 'Uddin','email' => 'nasir.uddin@example.com','phone_no' => '+8801711853773','nid' => '8798765432102','address' => 'Kishoreganj, Bangladesh','date_of_birth' => '1977-02-14','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '19','first_name' => 'Rubel','last_name' => 'Chowdhury','email' => 'rubel.chowdhury@example.com','phone_no' => '+8801711853774','nid' => '9898765432101','address' => 'Jessore, Bangladesh','date_of_birth' => '1984-03-15','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '20','first_name' => 'Sheuly','last_name' => 'Begum','email' => 'sheuly.begum@example.com','phone_no' => '+8801711853775','nid' => '0987654321098','address' => 'Bogura, Bangladesh','date_of_birth' => '1993-04-16','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '21','first_name' => 'Akash','last_name' => 'Sarker','email' => 'akash.sarker@example.com','phone_no' => '+8801711853776','nid' => '1987654321097','address' => 'Dhaka, Bangladesh','date_of_birth' => '1987-05-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '22','first_name' => 'Sharmin','last_name' => 'Sultana','email' => 'sharmin.sultana@example.com','phone_no' => '+8801711853777','nid' => '2987654321096','address' => 'Chittagong, Bangladesh','date_of_birth' => '1991-06-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '23','first_name' => 'Tareq','last_name' => 'Aziz','email' => 'tareq.aziz@example.com','phone_no' => '+8801711853778','nid' => '3987654321095','address' => 'Khulna, Bangladesh','date_of_birth' => '1983-07-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '24','first_name' => 'Mitu','last_name' => 'Rahman','email' => 'mitu.rahman@example.com','phone_no' => '+8801711853779','nid' => '4987654321094','address' => 'Sylhet, Bangladesh','date_of_birth' => '1992-08-01','gender' => 'Female','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28'),
            array('id' => '25','first_name' => 'Sabbir','last_name' => 'Ahmed','email' => 'sabbir.ahmed@example.com','phone_no' => '+8801711853780','nid' => '5987654321093','address' => 'Barisal, Bangladesh','date_of_birth' => '1985-09-01','gender' => 'Male','image' => NULL,'description' => NULL,'created_at' => '2024-07-29 08:29:28','updated_at' => '2024-07-29 08:29:28')


        );

        foreach ($contact_books as $contact_book) {
            ContactBook::create($contact_book);
        }
    }
}
