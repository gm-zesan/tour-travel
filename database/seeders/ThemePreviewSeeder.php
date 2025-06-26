<?php

namespace Database\Seeders;

use App\Models\ThemePreview;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThemePreviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $theme_previews = array(
            array('id' => '1','theme_id' => '1','image' => 'upload/theme/previews/1144620240511112056.png','created_at' => '2024-05-08 06:29:44','updated_at' => '2024-05-08 06:29:44'),
            array('id' => '2','theme_id' => '1','image' => 'upload/theme/previews/1625420240511112056.png','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '3','theme_id' => '1','image' => 'upload/theme/previews/4810820240508083939.png','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '4','theme_id' => '2','image' => 'upload/theme/previews/7575020240508062944.png','created_at' => '2024-05-08 06:29:44','updated_at' => '2024-05-08 06:29:44'),
            array('id' => '5','theme_id' => '2','image' => 'upload/theme/previews/7016820240508083939.png','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '6','theme_id' => '2','image' => 'upload/theme/previews/5762620240418064732.png','created_at' => '2024-05-08 08:39:39','updated_at' => '2024-05-08 08:39:39'),
            array('id' => '7','theme_id' => '3','image' => 'upload/theme/previews/7542420240525083128.png','created_at' => '2024-05-25 08:31:28','updated_at' => '2024-05-25 08:31:28'),
            array('id' => '8','theme_id' => '3','image' => 'upload/theme/previews/8989020240525083128.png','created_at' => '2024-05-25 08:31:28','updated_at' => '2024-05-25 08:31:28'),
            array('id' => '9','theme_id' => '3','image' => 'upload/theme/previews/6872720240525083128.png','created_at' => '2024-05-25 08:31:28','updated_at' => '2024-05-25 08:31:28'),
            array('id' => '10','theme_id' => '4','image' => 'upload/theme/previews/6655820240525083411.png','created_at' => '2024-05-25 08:34:11','updated_at' => '2024-05-25 08:34:11'),
            array('id' => '11','theme_id' => '4','image' => 'upload/theme/previews/6707220240525083411.png','created_at' => '2024-05-25 08:34:11','updated_at' => '2024-05-25 08:34:11'),
            array('id' => '12','theme_id' => '4','image' => 'upload/theme/previews/3256020240525083411.png','created_at' => '2024-05-25 08:34:11','updated_at' => '2024-05-25 08:34:11'),
            array('id' => '13','theme_id' => '5','image' => 'upload/theme/previews/5818120240525083923.png','created_at' => '2024-05-25 08:39:23','updated_at' => '2024-05-25 08:39:23'),
            array('id' => '14','theme_id' => '5','image' => 'upload/theme/previews/5992520240525083923.png','created_at' => '2024-05-25 08:39:23','updated_at' => '2024-05-25 08:39:23'),
            array('id' => '15','theme_id' => '5','image' => 'upload/theme/previews/4305820240525083923.png','created_at' => '2024-05-25 08:39:23','updated_at' => '2024-05-25 08:39:23'),
            array('id' => '16','theme_id' => '5','image' => 'upload/theme/previews/2242220240525083923.png','created_at' => '2024-05-25 08:39:23','updated_at' => '2024-05-25 08:39:23'),
            array('id' => '17','theme_id' => '6','image' => 'upload/theme/previews/9312220240525092103.png','created_at' => '2024-05-25 09:21:03','updated_at' => '2024-05-25 09:21:03'),
            array('id' => '18','theme_id' => '6','image' => 'upload/theme/previews/7024720240525092103.png','created_at' => '2024-05-25 09:21:03','updated_at' => '2024-05-25 09:21:03'),
            array('id' => '19','theme_id' => '7','image' => 'upload/theme/previews/1150120240525092308.png','created_at' => '2024-05-25 09:23:08','updated_at' => '2024-05-25 09:23:08'),
            array('id' => '20','theme_id' => '7','image' => 'upload/theme/previews/9262520240525092308.png','created_at' => '2024-05-25 09:23:08','updated_at' => '2024-05-25 09:23:08'),
            array('id' => '21','theme_id' => '7','image' => 'upload/theme/previews/1275320240525092308.png','created_at' => '2024-05-25 09:23:08','updated_at' => '2024-05-25 09:23:08'),
            array('id' => '22','theme_id' => '8','image' => 'upload/theme/previews/7922520240525092604.png','created_at' => '2024-05-25 09:26:04','updated_at' => '2024-05-25 09:26:04'),
            array('id' => '23','theme_id' => '8','image' => 'upload/theme/previews/4637320240525092604.png','created_at' => '2024-05-25 09:26:04','updated_at' => '2024-05-25 09:26:04'),
            array('id' => '24','theme_id' => '8','image' => 'upload/theme/previews/4281320240525092604.png','created_at' => '2024-05-25 09:26:04','updated_at' => '2024-05-25 09:26:04'),
            array('id' => '25','theme_id' => '9','image' => 'upload/theme/previews/8392820240525092758.png','created_at' => '2024-05-25 09:27:58','updated_at' => '2024-05-25 09:27:58'),
            array('id' => '26','theme_id' => '9','image' => 'upload/theme/previews/3260720240525092758.png','created_at' => '2024-05-25 09:27:58','updated_at' => '2024-05-25 09:27:58'),
            array('id' => '27','theme_id' => '9','image' => 'upload/theme/previews/5040120240525092758.png','created_at' => '2024-05-25 09:27:58','updated_at' => '2024-05-25 09:27:58'),
            array('id' => '28','theme_id' => '10','image' => 'upload/theme/previews/4017820240525092946.png','created_at' => '2024-05-25 09:29:46','updated_at' => '2024-05-25 09:29:46'),
            array('id' => '29','theme_id' => '10','image' => 'upload/theme/previews/4884620240525092946.png','created_at' => '2024-05-25 09:29:46','updated_at' => '2024-05-25 09:29:46'),
            array('id' => '30','theme_id' => '10','image' => 'upload/theme/previews/5501520240525092946.png','created_at' => '2024-05-25 09:29:46','updated_at' => '2024-05-25 09:29:46')
        );

        foreach ($theme_previews as $theme_preview) {
            ThemePreview::create($theme_preview);
        }
    }
}
