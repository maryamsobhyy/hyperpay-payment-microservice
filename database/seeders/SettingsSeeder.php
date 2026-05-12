<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'about_ar', 'value' => 'عن التطبيق'],
            ['name' => 'about_en', 'value' => 'About app'],
            ['name' => 'terms_ar', 'value' => 'الشروط والاحكام'],
            ['name' => 'terms_en', 'value' => 'Terms and conditions'],
            ['name' => 'vat', 'value' => '14'],
            ['name' => 'tax_number', 'value' => '123456789632142'],
        ];
        foreach ($data as $datum) {
            if (!Setting::where('name', $datum['name'])->first()) {
                Setting::create([
                    'name' => $datum['name'],
                    'value' => $datum['value']
                ]);
            }
        }
    }
}
