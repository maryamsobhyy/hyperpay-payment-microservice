<?php

namespace Database\Seeders;

use App\Models\MissionReviewStatus;
use App\Models\MissionStatus;
use Illuminate\Database\Seeder;

class MissionReviewStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {



        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::table('mission_review_statuses')->truncate();

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [
            ['status' => '{"en":"Pending","ar":"منتظر"}', 'color' => 'FD7900'],
            ['status' => '{"en":"Matching","ar":"مطابقة"}', 'color' => '2EA024'],
            ['status' => '{"en":"Refused","ar":"مرفوضة"}', 'color' => 'CB0706'],
        ];

        foreach ($data as $datum) {
            MissionReviewStatus::create([
                'status' => $datum['status'],
                'color' => $datum['color']
            ]);
        }
    }

}
