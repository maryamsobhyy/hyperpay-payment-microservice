<?php

namespace Database\Seeders;

use App\Models\Lookup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductivityLookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'productivity', 'display_name' => '{"en":"Productivity","ar":"الإنتاجية"}', 'details' => '{"en":"Productivity","ar":"إنتاجية - فعل إيجابي"}',
                'child' => [
                    ['name' => 'productivity1', 'display_name' => '{"en":"productivity1","ar":"إنتاجيه1"}', 'details' => '{"en":"productivity1","ar":"إنتاجيه1"}'],
                    ['name' => 'productivity2', 'display_name' => '{"en":"productivity2","ar":"إنتاجية2"}', 'details' => '{"en":"productivity2","ar":"إنتاجية2"}'],
                ],
            ],
            ['name' => 'note', 'display_name' => '{"en":"Note","ar":"ملاحظة"}', 'details' => '{"en":"Note","ar":"ملاحظة"}',
                'child' => [
                    ['name' => 'note1', 'display_name' => '{"en":"note1","ar":"ملاحظة1"}', 'details' => '{"en":"note1","ar":"ملاحظة1"}'],
                    ['name' => 'note2', 'display_name' => '{"en":"note2","ar":"ملاحظة2"}', 'details' => '{"en":"note2","ar":"ملاحظة2"}'],
                ],
            ],
            ['name' => 'mission', 'display_name' => '{"en":"mission","ar":"مهمة"}', 'details' => '{"en":"mission","ar":"مهمة"}',
                'child' => [
                    ['name' => 'mission1', 'display_name' => '{"en":"mission1","ar":"مهمة1"}', 'details' => '{"en":"mission1","ar":"مهمة1"}'],
                    ['name' => 'mission2', 'display_name' => '{"en":"mission2","ar":"مهمة2"}', 'details' => '{"en":"mission2","ar":"مهمة2"}'],
                ],
            ],
            ['name' => 'violation', 'display_name' => '{"en":"violation","ar":"مخالفة"}', 'details' => '{"en":"violation","ar":"مخالفة - فعل سلبي"}',
                'child' => [
                    ['name' => 'violation1', 'display_name' => '{"en":"violation1","ar":"مخالفة1"}', 'details' => '{"en":"violation1","ar":"مخالفة1"}'],
                    ['name' => 'violation2', 'display_name' => '{"en":"violation2","ar":"مخالفة2"}', 'details' => '{"en":"violation2","ar":"مخالفة2"}'],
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
