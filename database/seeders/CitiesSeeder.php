<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\City;
use Illuminate\Database\Seeder;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \DB::table('cities')->truncate();
        \DB::table('areas')->truncate();

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');






        $data = [
            ['name' => "cairo", 'display_name' => '{"en":"Cairo","ar":"القاهرة"}', 'child' => [
                ['name' => 'Maadi', 'display_name' => '{"en":"Maadi","ar":"المعادي"}', 'details' => '{"en":"Maadi","ar":"المعادي"}'],
                ['name' => 'Zamalek', 'display_name' => '{"en":"Zamalek","ar":"الزمالك"}', 'details' => '{"en":"Zamalek","ar":"الزمالك"}'],
            ],],
            ['name' => "Maka", 'display_name' => '{"en":"Maka","ar":"مكة"}', 'child' => [
                ['name' => 'North', 'display_name' => '{"en":"North","ar":"الشمال"}', 'details' => '{"en":"North","ar":"الشمال"}'],
                ['name' => 'South', 'display_name' => '{"en":"South","ar":"الجنوب"}', 'details' => '{"en":"South","ar":"الجنوب"}'],
            ],],
        ];


        foreach ($data as $datum) {
            if (!City::where('name', $datum['name'])->first()) {
                $city = City::create([
                    'uuid' => (string)\Illuminate\Support\Str::uuid(),
                    'name' => $datum['name'],
                    'display_name' => $datum['display_name']
                ]);


                foreach ($datum['child'] as $child) {
                    Area::create([
                        'uuid' => (string)\Illuminate\Support\Str::uuid(),
                        'name' => $child['name'],
                        'display_name' => $child['display_name'],
                        'city_id' => $city->id,
                    ]);
                }


            }
        }
    }
}
