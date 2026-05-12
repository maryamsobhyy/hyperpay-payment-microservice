<?php

namespace Database\Seeders;

use App\Models\Mission;
use App\Models\MissionStatus;
use Illuminate\Database\Seeder;

class MissionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::table('mission_statuses')->truncate();

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        $data = [
            ['status' => '{"en":"New","ar":"جديدة"}', 'color' => 'fd7900'],
            ['status' => '{"en":"Work In Progress","ar":"جاري الإنجاز"}', 'color' => 'fd7900'],
            ['status' => '{"en":"Under review by the supervisor","ar":"قيد المراجعه من قبل المشرف"}', 'color' => 'FD7900'],
            ['status' => '{"en":"Refused","ar":"مرفوضة"}', 'color' => 'CB0706'],
//            ['status' => '{"en":"Late","ar":"متأخرة"}', 'color' => 'd87777'],
            ['status' => '{"en":"Completed","ar":"تم الانتهاء"}', 'color' => '2EA024'],
        ];

        foreach ($data as $datum) {
            MissionStatus::create([
                'status' => $datum['status'],
                'color' => $datum['color']
            ]);
        }
    }
}
