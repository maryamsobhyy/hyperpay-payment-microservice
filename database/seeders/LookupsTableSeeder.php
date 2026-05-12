<?php

namespace Database\Seeders;

use App\Models\Lookup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LookupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'gender', 'display_name' => '{"en":"Gender","ar":"النوع"}', 'details' => '{"en":"Gender","ar":"النوع"}',
                'child' => [
                    ['name' => 'male', 'display_name' => '{"en":"Male","ar":"ذكر"}', 'details' => '{"en":"Male","ar":"ذكر"}'],
                    ['name' => 'female', 'display_name' => '{"en":"Female","ar":"انثي"}', 'details' => '{"en":"Female","ar":"انثي"}'],
                ],
            ],
            ['name' => 'languages', 'display_name' => '{"en":"languages","ar":"اللغات"}', 'details' => '{"en":"languages","ar":"اللغات"}',
                'child' => [
                    ['name' => 'en', 'display_name' => '{"en":"Englishِ","ar":"انجليزي"}', 'details' => '{"en":"Englishِ","ar":"انجليزي"}'],
                    ['name' => 'ar', 'display_name' => '{"en":"Englishِ","ar":"عربي"}', 'details' => '{"en":"Englishِ","ar":"عربي"}'],
                ],
            ],
            ['name' => 'organization_types', 'display_name' => '{"en":"Organization types","ar":"انواع الاشتراكات"}', 'details' => '{"en":"Organization types","ar":"انواع الاشتراكات"}',
                'child' => [
                    ['name' => 'company', 'display_name' => '{"en":"Company","ar":"شركة"}', 'details' => '{"en":"Company","ar":"شركة"}'],
                    ['name' => 'individual', 'display_name' => '{"en":"Individual","ar":"افراد"}', 'details' => '{"en":"Individual","ar":"افراد"}'],
                    ['name' => 'group', 'display_name' => '{"en":"Group","ar":"مجموعة"}', 'details' => '{"en":"Group","ar":"مجموعة"}'],
                ],
            ],
            ['name' => 'package_life_times', 'display_name' => '{"en":"Package life times","ar":"ايام الباقة"}', 'details' => '{"en":"Package life times","ar":"ايام الباقة"}',
                'child' => [
                    ['name' => 'daily', 'display_name' => '{"en":"Daily","ar":"يومي"}', 'details' => '{"en":"Daily","ar":"يومي"}'],
                    ['name' => 'weekly', 'display_name' => '{"en":"Weekly","ar":"اسبوعي"}', 'details' => '{"en":"Weekly","ar":"اسبوعي"}'],
                    ['name' => 'monthly', 'display_name' => '{"en":"Monthly","ar":"شهري"}', 'details' => '{"en":"Monthly","ar":"شهري"}'],
                    ['name' => 'yearly', 'display_name' => '{"en":"Yearly","ar":"سنوي"}', 'details' => '{"en":"Yearly","ar":"سنوي"}'],
                ],
            ],
            ['name' => 'organization_activities', 'display_name' => '{"en":"Organization activities","ar":"نشاطات الشركات"}', 'details' => '{"en":"Organization activities","ar":"نشاطات الشركات"}',
                'child' => [
                    ['name' => 'restaurants_series', 'display_name' => '{"en":"Restaurants series","ar":"سلسلة مطاعم"}', 'details' => '{"en":"Restaurants series","ar":"سلسلة مطاعم"}'],
                    ['name' => 'employment_facilities', 'display_name' => '{"en":"Employment facilities","ar":"منشآة توظيف"}', 'details' => '{"en":"Employment facilities","ar":"منشآة توظيف"}'],
                    ['name' => 'contracting_company', 'display_name' => '{"en":"Contracting company","ar":"شركة مقاولات"}', 'details' => '{"en":"Monthly","ar":"شركة مقاولات"}'],
                    ['name' => 'super_market', 'display_name' => '{"en":"Super Market","ar":"سوبر ماركت"}', 'details' => '{"en":"Super Market","ar":"سوبر ماركت"}'],
                ],
            ],
            ['name' => 'support', 'display_name' => '{"en":"support","ar":"نذكرة دعم"}', 'details' => '{"en":"Ticket Support","ar":"نذكرة دعم"}',
                'child' => [
                    ['name' => 'app_problem', 'display_name' => '{"en":"App Problem","ar":"مشكلة في التطبيق"}', 'details' => '{"en":"App Problem","ar":"مشكلة في التطبيق"}'],
                    ['name' => 'app_delay', 'display_name' => '{"en":"App Delay","ar":"تاخير في التطبيق"}', 'details' => '{"en":"App Delay","ar":"تاخير في التطبيق"}'],
                ],
            ],
            ['name' => 'ad_places', 'display_name' => '{"en":"Ad places","ar":"اماكن الاعلانات"}', 'details' => '{"en":"Ad places","ar":"اماكن الاعلانات"}',
                'child' => [
                    ['name' => 'top_header', 'display_name' => '{"en":"Top header","ar":"اعلي العناوين"}', 'details' => '{"en":"Top header","ar":"اعلي العناوين"}'],
                ],
            ], ['name' => 'social', 'display_name' => '{"en":"Social","ar":"روابط التواصل"}', 'details' => '{"en":"Social","ar":"روابط التواصل"}',
                'child' => [
                    ['name' => 'facebook', 'display_name' => '{"en":"https://www.facebook.com/","ar":"https://www.facebook.com/"}', 'details' => '{"en":"https://www.facebook.com/","ar":"https://www.facebook.com/"}', 'image' => 'image.png'],
                    ['name' => 'instagram', 'display_name' => '{"en":"https://www.instagram.com/","ar":"https://www.instagram.com/"}', 'details' => '{"en":"https://www.instagram.com/","ar":"https://www.instagram.com/"}', 'image' => 'instagram.png'],
                    ['name' => 'email', 'display_name' => '{"en":"ido@org.com","ar":"ido@org.com"}', 'details' => '{"en":"ldaan@org.com","ar":"ldaan@org.com"}', 'image' => 'email.png'],
                    ['name' => 'whatsapp', 'display_name' => '{"en":"+966565555255","ar":"+966565555255"}', 'details' => '{"en":"+966565555255","ar":"+966565555255"}', 'image' => 'whatsapp.png'],
                    ['name' => 'youtube', 'display_name' => '{"en":"https://youtube.com/","ar":"https://youtube.com/"}', 'details' => '{"en":"https://youtube.com/","ar":"https://youtube.com/"}', 'image' => 'youtube.png'],
                    ['name' => 'website', 'display_name' => '{"en":"https://ido.com/","ar":"https://ido.com/"}', 'details' => '{"en":"https://ldaan.com/","ar":"https://ldaan.com/"}', 'image' => 'website.png'],
                ],
            ],
            ['name' => 'payment_methods', 'display_name' => '{"en":"Payment Methods","ar":"طرق الدفع"}', 'details' => '{"en":"Payment Methods","ar":"طرق الدفع"}',
                'child' => [
                    ['name' => 'stc_pay', 'display_name' => '{"en":"STC pay","ar":"STC pay"}', 'details' => '{"en":"STC pay","ar":"STC pay"}'],
                    ['name' => 'visa', 'display_name' => '{"en":"Visa / MasterCard","ar":"فيزا / ماستر كارد"}', 'details' => '{"en":"Visa / MasterCard","ar":"فيزا / ماستر كارد"}'],
                    ['name' => 'mada', 'display_name' => '{"en":"Mada","ar":"مدى"}', 'details' => '{"en":"Mada","ar":"مدى"}'],
                ],
            ],
            ['name' => 'entity_types', 'display_name' => '{"en":"Entity Types","ar":"أنواع الممتلكات"}', 'details' => '{"en":"Entity Types","ar":"أنواع الممتلكات"}',
                'child' => [
                    ['name' => 'offices', 'display_name' => '{"en":"Offices","ar":"مكاتب"}', 'details' => '{"en":"Offices","ar":"مكاتب"}'],
                    ['name' => 'cars', 'display_name' => '{"en":"Cars","ar":"سيارات"}', 'details' => '{"en":"Cars","ar":"سيارات"}'],
                ],
            ],['name' => 'job_titles', 'display_name' => '{"en":"Job Titles","ar":"المسميات الوظيفى"}', 'details' => '{"en":"Job Titles","ar":"المسميات الوظيفى"}',
                'child' => [
                    ['name' => 'employee', 'display_name' => '{"en":"Employee","ar":"موظف"}', 'details' => '{"en":"Employee","ar":"موظف"}'],
                    ['name' => 'moderator', 'display_name' => '{"en":"Moderator","ar":"مشرف"}', 'details' => '{"en":"Moderator","ar":"مشرف"}'],
                    ['name' => 'driver', 'display_name' => '{"en":"Driver","ar":"سائق"}', 'details' => '{"en":"Driver","ar":"سائق"}'],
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
