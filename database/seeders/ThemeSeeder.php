<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $themes = array(
            array('id' => '1','name' => 'Visadoc Theme','slug' => 'visadoc-theme','subtitle' => 'Subtitle Visadoc Theme','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstr the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available. Wikipedia
            </p>','image' => 'upload/theme/20240330071845.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-03-30 07:18:45','updated_at' => '2024-05-21 05:09:26'),
            array('id' => '2','name' => 'Visadoc Theme (Dark)','slug' => 'visadoc-theme-dark','subtitle' => 'Subtitle Visadoc Theme (Dark)','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstr the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available. Wikipedia </p>','image' => 'upload/theme/20240330073935.png','light_or_dark' => 'dark','status' => '0','created_at' => '2024-03-30 07:39:35','updated_at' => '2024-05-19 09:38:59'),
            array('id' => '3','name' => 'Kluyuran','slug' => 'kluyuran','subtitle' => 'Subtitle for Kluyuran','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240519084602.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-19 08:46:02','updated_at' => '2024-05-21 06:02:39'),
            array('id' => '4','name' => 'Bookme','slug' => 'bookme','subtitle' => 'Subtitle for Bookme','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240519100313.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-19 10:03:13','updated_at' => '2024-05-19 10:38:40'),
            array('id' => '5','name' => 'Corah Holiday','slug' => 'corah-holiday','subtitle' => 'Subtitle for Corah Holiday','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240519101838.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-19 10:18:38','updated_at' => '2024-05-19 10:47:58'),
            array('id' => '6','name' => 'Explora','slug' => 'explora','subtitle' => 'Subtitle for Explora','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240519104745.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-19 10:47:45','updated_at' => '2024-05-21 03:52:32'),
            array('id' => '7','name' => 'Best Travels','slug' => 'best-travels','subtitle' => 'Subtitle for Best Travels','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240521035217.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-21 03:52:17','updated_at' => '2024-05-21 04:16:31'),
            array('id' => '8','name' => 'Budget Tour','slug' => 'budget-tour','subtitle' => 'Subtitle for Budget Tour','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240521041110.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-21 04:11:10','updated_at' => '2024-05-21 04:16:11'),
            array('id' => '9','name' => 'M4 Travel','slug' => 'm4-travel','subtitle' => 'Subtitle for M4 Travel','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content. Lorem ipsum may be used as a placeholder before the final copy is available.</p>','image' => 'upload/theme/20240521050914.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-21 05:09:14','updated_at' => '2024-05-21 05:43:12'),
            array('id' => '10','name' => 'Travelle','slug' => 'travelle','subtitle' => 'Subtitle for Travelle','description' => '<p>In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content.</p>','image' => 'upload/theme/20240521060235.png','light_or_dark' => 'light','status' => '0','created_at' => '2024-05-21 06:02:35','updated_at' => '2024-05-21 06:02:39'),
            array('id' => '11','name' => 'Hajj & Umrah','slug' => 'hajj-umrah','subtitle' => 'Subtitle for Hajj & Umrah','description' => '<p>Hajj and Umrah are sacred Islamic pilgrimages to Mecca with distinct rituals and timings. Hajj, performed annually from the 8th to the 12th of Dhu al-Hijjah, involves a series of rituals including Ihram, Tawaf, Sa&rsquo;i, standing at Arafat, and the stoning of the pillars, concluding with the Eid sacrifice. It is one of the Five Pillars of Islam and mandatory for Muslims who are physically and financially able. Umrah, which can be undertaken at any time of the year, includes similar rites but is shorter and not obligatory. Both pilgrimages symbolize spiritual devotion, purification, and submission to Allah.</p>','image' => 'upload/theme/20240821095754.png','light_or_dark' => 'light','status' => '1','created_at' => '2024-08-21 09:57:54','updated_at' => '2024-08-21 09:57:54'),
        );

        foreach ($themes as $theme) {
            Theme::create($theme);
        }
    }
}
