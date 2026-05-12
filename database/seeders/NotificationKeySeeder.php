<?php

namespace Database\Seeders;

use App\Models\NotificationMessage;
use Illuminate\Database\Seeder;

class NotificationKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['key' => 'create_campaign',
                'title' => '{"en":"Create Campaign","ar":"انشاء حملة اعلانية"}',
                'content' => '{"en":"Create Campaign","ar":"انشاء حملة اعلانية"}'
            ],

            ['key' => 'mission_created',
                'title' => '{"en":"Mission Created","ar":"انشاء مهمة"}',
                'content' => '{"en":"Mission has been created","ar":"تم انشاء مهمة"}'
            ],

            ['key' => 'support_reply',
                'title' => '{"en":"Ticket Support Reply","ar":"تم الرد على تذكرة الدعم"}',
                'content' => '{"en":"Ticket Support has been replied","ar":"تم الرد على تذكرة الدعم"}'
            ],
            ['key' => 'organization_registered',
                'title' => '{"en":"Organization Registered","ar":"تسجل مؤسسة"}',
                'content' => '{"en":"New organization registered","ar":"تم تسجيل منشأة جديدة"}'
            ],
            ['key' => 'mission_chat',
                'title' => '{"en":"Mission Message","ar":"ملاحظات المهمة"}',
                'content' => '{"en":"New note is sent for message","ar":"تم إرسال ملاحظة جديده علي المهمه"}'
            ],
            ['key' => 'deAttach_employee_group',
                'title' => '{"en":"DeAttached From Group","ar":"تم الحذف من المجموعة"}',
                'content' => '{"en":"DeAttached From Group","ar":"تم الحذف من المجموعة"}'
            ],
            ['key' => 'upgrade_employee',
                'title' => '{"en":"Employee Upgraded","ar":"تمت ترقية الموظف"}',
                'content' => '{"en":"Employee upgraded in group","ar":"تمت ترقية الموظف في المجموعة"}'
            ],
            ['key' => 'productivity_created',
                'title' => '{"en":"Productivity Created","ar":"انشاء فعل إيجابي"}',
                'content' => '{"en":"Productivity has been created","ar":"تم إنشاء فعل ايجابي"}'
            ], ['key' => 'violation_created',
                'title' => '{"en":"Violation Created","ar":"انشاء فعل سلبي"}',
                'content' => '{"en":"Violation has been created","ar":"تم إنشاء فعل سلبي"}'
            ]
            , ['key' => 'note_created',
                'title' => '{"en":"Note Created","ar":"انشاء  ملاحظة"}',
                'content' => '{"en":"Note has been created","ar":"تم إنشاء ملاحظة جديدة"}'
            ],
            ['key' => 'mission_review_created',
                'title' => '{"en":"Mission Review","ar":"مراجعة لمهمة"}',
                'content' => '{"en":"Mission review has been created","ar":"تم إنشاء مراجعه لمهمه"}'
            ], ['key' => 'productivity_review_created',
                'title' => '{"en":"Productivity Review","ar":"مراجعة لإنتاجية"}',
                'content' => '{"en":"Productivity review has been created","ar":"تم إنشاء مراجعه لإنتاجية"}'
            ], ['key' => 'violation_review_created',
                'title' => '{"en":"Violation Review","ar":"مراجعة لمخالفة"}',
                'content' => '{"en":"Violation review has been created","ar":"تم إنشاء مراجعه لمخالفة"}'
            ], ['key' => 'note_review_created',
                'title' => '{"en":"Note Review","ar":"مراجعة لملاحظة"}',
                'content' => '{"en":"Note review has been created","ar":"تم إنشاء مراجعه لملاحظة"}'
            ],
            ['key' => 'mission_notify_created',
                'title' => '{"en":"Mission Notify","ar":"تنبية لمهمة"}',
                'content' => '{"en":"Mission notify has been created","ar":"تم إنشاء تنبية  لمهمه"}'
            ],

            ['key' => 'support_created',
                'title' => '{"en":"Support Ticket","ar":"تذكرة دعم"}',
                'content' => '{"en":"Support ticket has been created","ar":"تم إنشاء تذكرة دعم جديدة"}'
            ],
            ['key' => 'deAttach_mission',
                'title' => '{"en":"DeAttach Mission","ar":" حذف الانتاجية"}',
                'content' => '{"en":"DeAttach mission from employee","ar":"تم حذف الانتاجية من الموظف"}'
            ],

            ['key' => 'confirm_mission',
                'title' => '{"en":"Confirm Mission","ar":" تأكيد المهمه"}',
                'content' => '{"en":"Confirm mission from employee","ar":"تم تأكيد المهمه بنجاح"}'
            ], ['key' => 'confirm_productivity',
                'title' => '{"en":"Confirm Productivity","ar":" تأكيد الانتاجية"}',
                'content' => '{"en":"Confirm productivity from employee","ar":"تم تأكيد الانتاجية بنجاح"}'
            ], ['key' => 'confirm_violation',
                'title' => '{"en":"Confirm Violation","ar":" تأكيد المخالفه"}',
                'content' => '{"en":"Confirm violation from employee","ar":"تم تأكيد المخالفه بنجاح"}'
            ], ['key' => 'confirm_note',
                'title' => '{"en":"Confirm Note","ar":" تأكيد الملاحظة"}',
                'content' => '{"en":"Confirm note from employee","ar":"تم تأكيد الملاحظة بنجاح"}'
            ],
            ['key' => 'matching_mission_review',
                'title' => '{"en":"Mission Reviewed","ar":" مراجعة المهمة"}',
                'content' => '{"en":"Mission Reviewed Matched","ar":"تم تأكيد تطابق المهمة بنجاح"}'
            ]
            , ['key' => 'refused_mission_review',
                'title' => '{"en":"Mission Reviewed","ar":" مراجعة المهمة"}',
                'content' => '{"en":"Mission Reviewed Refused","ar":"تم رفض تطابق المهمة بنجاح"}'
            ],
            ['key' => 'reviewer_accept_mission',
                'title' => '{"en":"Reviewer Accepted Mission","ar":"المراجع قبل المهمة"}',
                'content' => '{"en":"Reviewer Accepted Mission","ar":"تم قبول المهمة من قبل المراجعه"}'
            ],
            ['key' => 'in_progress_mission',
                'title' => '{"en":"Mission in progress","ar":"المهمة قيد التنفيذ"}',
                'content' => '{"en":"Mission is in progress now","ar":"المهم قيد التنفيذ"}'
            ], ['key' => 'work_in_progress_mission',
                'title' => '{"en":"Mission is working in progress","ar":"جاري تنفيذ المهمة  "}',
                'content' => '{"en":"Mission is working in progress","ar":"جاري تنفيذ المهمة"}'
            ], ['key' => 'underReviewByTheSupervisor',
                'title' => '{"en":"Mission is under review by the supervisor","ar":"المهمه تحت المراجعة  "}',
                'content' => '{"en":"Mission is under review by the supervisor","ar":"المهمه تحت مراجعه المشرفين"}'
            ], ['key' => 'mission_refused',
                'title' => '{"en":"Mission is refused","ar":"تم رفض المهمة  "}',
                'content' => '{"en":"Mission is refused","ar":"تم رفض المهمة"}'
            ], ['key' => 'mission_late',
                'title' => '{"en":"Mission is late","ar":"تم تأخير المهمة  "}',
                'content' => '{"en":"Mission is late","ar":"تم تأخير المهمة"}'
            ], ['key' => 'mission_completed',
                'title' => '{"en":"Mission is completed","ar":"تم إنتهاء المهمة  "}',
                'content' => '{"en":"Mission is completed","ar":"تم إنتهاء المهمة"}'
            ],

            ['key' => 'mission_extend_duration',
                'title' => '{"en":"Mission extend duration","ar":"طلب تمديد وقت  "}',
                'content' => '{"en":"Mission extend duration request","ar":"طلب تمديد للمهمة"}'
            ],

            ['key' => 'accept_mission_extend_duration',
                'title' => '{"en":"Mission extend duration accepted","ar":"الموافقة علي طلب التمديد  "}',
                'content' => '{"en":"Mission extend duration request is accepted","ar":"تم الموفقة علي طلب التمديد"}'
            ],

            ['key' => 'refused_mission_extend_duration',
                'title' => '{"en":"Mission extend duration refused","ar":"رفض  طلب التمديد  "}',
                'content' => '{"en":"Mission extend duration request is refused","ar":"تم رفض طلب التمديد"}'
            ],

            ['key' => 'accept_re_assign_mission',
                'title' => '{"en":"Re-Assign mission request accepted","ar":"تم الموافقه علي المهمه  "}',
                'content' => '{"en":"Re-Assign mission request accepted","ar":"تم الموافقة علي المهمه"}'
            ],
            ['key' => 're_assign_mission',
                'title' => '{"en":"Re-Assign mission request ","ar":"لديك طلب إسناد مهمه جديد  "}',
                'content' => '{"en":"Re-Assign mission request ","ar":"لديك طلب إسناد مهمه جديد"}'
            ],
            ['key' => 'mission_revoked',
                'title' => '{"en":"The mission is revoked from you to someone else ","ar":"تم إسناد المهمة إلى شخص آخر  "}',
                'content' => '{"en":"The mission is revoked from you to someone else ","ar":"تم إسناد المهمة إلى شخص آخر"}'
            ],
            ['key' => 'new_reminder',
                'title' => '{"en":"You have a new reminder ","ar":"لديك تذكير جديد  "}',
                'content' => '{"en":"You have a new reminder","ar":"لديك تذكير جديد"}'
            ],
            ['key' => 'new_mention',
                'title' => '{"en":"You have a new mention ","ar":"لديك إشاره جديد  "}',
                'content' => '{"en":"You have a new mention","ar":"لديك إشاره جديد"}'
            ],


        ];


        foreach ($data as $row_key => $row) {
            $key = $row['key'];
            $exists = NotificationMessage::where('key', $key)->first();

            if (!$exists) {
                $resource = NotificationMessage::create([
                    'uuid' => (string)\Illuminate\Support\Str::uuid(),

                    'title' => $row['title'],
                    'content' => $row['content'],
                    'key' => $key,
                    'is_active' => 1,
                ]);


            }
        }
    }
}
