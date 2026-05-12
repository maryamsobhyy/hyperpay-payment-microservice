<?php

namespace Database\Seeders;

use App\Models\Lookup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountryCodeLookupsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'country_code', 'display_name' => '{"en":"Country Code","ar":"كود الدولة"}', 'details' => '{"en":"Country Code","ar":"كود الدولة"}',
                'child' => [
                    ['name' => 'saudi_arabia', 'display_name' => '{"en":"+966","ar":"+966"}', 'details' => '{"en":"saudi_arabia","ar":"السعودية"}'],
                    ['name' => 'egypt', 'display_name' => '{"en":"+20","ar":"+20"}', 'details' => '{"en":"egypt","ar":"مصر"}'],
                ],
            ],

        ];

        foreach ($data as $row_key => $row) {
            $key = Str::slug($row['name'], '_');
            $exists = Lookup::where('key', $key)->first();

            if (!$exists) {
                $resource = Lookup::create([
                    'uuid' => (string)\Illuminate\Support\Str::uuid(),
                    'parent_id' => 0,
                    'name' => $row['name'],
                    'display_name' => $row['display_name'],
                    'key' => $key,
                    'details' => $row['details'],
                ]);

                // Child
                foreach ($row['child'] as $sub_row_key => $sub_row) {
                    $sub_key = Str::slug($sub_row['name'], '_');
                    $sub_exists = Lookup::where('key', $sub_key)->first();
                    if ($sub_exists) {
                        $sub_key = $sub_key . rand(1111, 9999);
                    }

                    $sub_resource = Lookup::create([
                        'uuid' => (string)\Illuminate\Support\Str::uuid(),
                        'parent_id' => $resource->id,
                        'name' => $sub_row['name'],
                        'display_name' => $sub_row['display_name'],
                        'key' => $sub_key,
                        'details' => $sub_row['details'],
                    ]);

                    if (isset($sub_row['child'])) {
                        // Child
                        foreach ($sub_row['child'] as $sub_row_key1 => $sub_row1) {
                            $sub_key1 = Str::slug($sub_row1['name'], '_');
                            $sub_exists1 = Lookup::where('key', $sub_key1)->first();
                            if ($sub_exists1) {
                                $sub_key1 = $sub_key1 . rand(1111, 9999);
                            }

                            $sub_resource1 = Lookup::create([
                                'uuid' => (string)\Illuminate\Support\Str::uuid(),
                                'parent_id' => $sub_resource->id,
                                'name' => $sub_row1['name'],
                                'display_name' => $sub_row1['display_name'],
                                'key' => $sub_key1,
                                'details' => $sub_row1['details'],
                            ]);

                            if (isset($sub_row1['child'])) {
                                // Child
                                foreach ($sub_row1['child'] as $sub_row_key2 => $sub_row2) {
                                    $sub_key2 = Str::slug($sub_row2['name'], '_');
                                    $sub_exists2 = Lookup::where('key', $sub_key2)->first();
                                    if ($sub_exists2) {
                                        $sub_key2 = $sub_key2 . rand(1111, 9999);
                                    }

                                    $sub_resource2 = Lookup::create([
                                        'uuid' => (string)\Illuminate\Support\Str::uuid(),
                                        'parent_id' => $sub_resource1->id,
                                        'name' => $sub_row2['name'],
                                        'display_name' => $sub_row2['display_name'],
                                        'key' => $sub_key2,
                                        'details' => $sub_row2['details'],
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
