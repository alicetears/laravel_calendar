<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CalendarEvent;

class CalendarEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'การประชุมทีมวางแผนโปรเจคใหม่',
                'description' => 'การประชุมทีมวางแผนโปรเจคใหม่',
                'full_description' => '<section><strong>การประชุมทีม</strong> เพื่อวางแผนโปรเจคใหม่และกำหนดเป้าหมาย</section>',
                'start_date' => '2024-12-17',
                'end_date' => '2024-12-17',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 1
            ],
            [
                'title' => 'การวิเคราะห์และวิจัยตลาด',
                'description' => 'การวิเคราะห์และวิจัยตลาด',
                'full_description' => '<section>การวิเคราะห์และวิจัยตลาด เพื่อหาข้อมูลและแนวโน้มที่สำคัญ</section>',
                'start_date' => '2024-10-22',
                'end_date' => '2025-01-28',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 2
            ],
            [
                'title' => 'การสำรวจพื้นที่และชุมชน',
                'description' => 'การสำรวจพื้นที่และชุมชน',
                'full_description' => '<section>การสำรวจพื้นที่และชุมชน เพื่อทำความเข้าใจความต้องการของลูกค้า</section>',
                'start_date' => '2024-10-22',
                'end_date' => '2025-01-31',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 3
            ],
            [
                'title' => 'การกำหนดกลยุทธ์และแผนการดำเนินงาน',
                'description' => 'การกำหนดกลยุทธ์และแผนการดำเนินงาน',
                'full_description' => '<section>การกำหนดกลยุทธ์และแผนการดำเนินงาน เพื่อให้บรรลุเป้าหมายที่ตั้งไว้</section>',
                'start_date' => '2024-10-22',
                'end_date' => '2024-12-03',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 4
            ],
            [
                'title' => 'การจัดทำแผนบูรณาการ',
                'description' => 'การจัดทำแผนบูรณาการ',
                'full_description' => '<section>การจัดทำแผนบูรณาการ เพื่อให้ทุกส่วนงานทำงานร่วมกันอย่างมีประสิทธิภาพ</section>',
                'start_date' => '2024-12-11',
                'end_date' => '2025-01-31',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 5
            ],
            [
                'title' => 'การจัดทำแผนระยะปานกลาง',
                'description' => 'การจัดทำแผนระยะปานกลาง',
                'full_description' => '<section>การจัดทำแผนระยะปานกลาง เพื่อกำหนดทิศทางในอนาคต</section>',
                'start_date' => '2024-10-22',
                'end_date' => '2024-12-24',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 6
            ],
            [
                'title' => 'การประมาณการรายได้และกำหนดนโยบาย',
                'description' => 'การประมาณการรายได้และกำหนดนโยบาย',
                'full_description' => '<section>การประมาณการรายได้และกำหนดนโยบาย เพื่อให้การดำเนินงานมีประสิทธิภาพ</section>',
                'start_date' => '2024-12-24',
                'end_date' => '2025-01-15',
                'color' => '#ff595e',
                'category' => 'planning',
                'order' => 7
            ],
            [
                'title' => 'การจัดทำรายละเอียดโปรเจค',
                'description' => 'การจัดทำรายละเอียดโปรเจค',
                'full_description' => '<section>การจัดทำรายละเอียดโปรเจค เพื่อให้ทีมงานเข้าใจและดำเนินการได้อย่างถูกต้อง</section>',
                'start_date' => '2024-12-01',
                'end_date' => '2025-01-31',
                'color' => '#ffca3a',
                'category' => 'development',
                'order' => 8
            ],
            [
                'title' => 'การพัฒนาและทดสอบระบบ',
                'description' => 'การพัฒนาและทดสอบระบบ',
                'full_description' => '<section>การพัฒนาและทดสอบระบบ เพื่อให้แน่ใจว่าทำงานได้อย่างถูกต้อง</section>',
                'start_date' => '2025-02-01',
                'end_date' => '2025-03-25',
                'color' => '#ffca3a',
                'category' => 'development',
                'order' => 9
            ],
            [
                'title' => 'การปรับปรุงและแก้ไขระบบ',
                'description' => 'การปรับปรุงและแก้ไขระบบ',
                'full_description' => '<section>การปรับปรุงและแก้ไขระบบ ตามผลการทดสอบและข้อเสนอแนะ</section>',
                'start_date' => '2025-03-25',
                'end_date' => '2025-04-01',
                'color' => '#ffca3a',
                'category' => 'development',
                'order' => 10
            ],
            [
                'title' => 'การรับฟังความคิดเห็นจากผู้ใช้',
                'description' => 'การรับฟังความคิดเห็นจากผู้ใช้',
                'full_description' => '<section>การรับฟังความคิดเห็นจากผู้ใช้ เพื่อปรับปรุงและพัฒนาระบบให้ดีขึ้น</section>',
                'start_date' => '2025-04-02',
                'end_date' => '2025-04-29',
                'color' => '#ffca3a',
                'category' => 'development',
                'order' => 11
            ],
            [
                'title' => 'การจัดทำเอกสารและคู่มือ',
                'description' => 'การจัดทำเอกสารและคู่มือ',
                'full_description' => '<section>การจัดทำเอกสารและคู่มือ เพื่อให้ผู้ใช้สามารถใช้งานได้อย่างถูกต้อง</section>',
                'start_date' => '2025-04-30',
                'end_date' => '2025-05-20',
                'color' => '#ffca3a',
                'category' => 'development',
                'order' => 12
            ],
            [
                'title' => 'การนำเสนอโปรเจคครั้งที่ 1',
                'description' => 'การนำเสนอโปรเจคครั้งที่ 1',
                'full_description' => '<section><strong>การนำเสนอโปรเจค</strong> ครั้งที่ 1 เพื่อแสดงความคืบหน้าและผลงานเบื้องต้น</section>',
                'start_date' => '2025-05-28',
                'end_date' => '2025-05-30',
                'color' => '#8ac926',
                'category' => 'presentation',
                'order' => 13
            ],
            [
                'title' => 'การนำเสนอโปรเจคครั้งที่ 2-3',
                'description' => 'การนำเสนอโปรเจคครั้งที่ 2-3',
                'full_description' => '<section><strong>การนำเสนอโปรเจค</strong> ครั้งที่ 2-3 เพื่อแสดงผลงานที่สมบูรณ์และรับฟังข้อเสนอแนะ</section>',
                'start_date' => '2025-08-13',
                'end_date' => '2025-08-15',
                'color' => '#8ac926',
                'category' => 'presentation',
                'order' => 14
            ],
            [
                'title' => 'การตรวจสอบและประเมินผล',
                'description' => 'การตรวจสอบและประเมินผล',
                'full_description' => '<section><strong>การตรวจสอบและประเมินผล</strong> เพื่อให้แน่ใจว่าโปรเจคบรรลุเป้าหมายที่ตั้งไว้</section>',
                'start_date' => '2025-08-25',
                'end_date' => '2025-08-26',
                'color' => '#8ac926',
                'category' => 'presentation',
                'order' => 15
            ],
            [
                'title' => 'การส่งมอบโปรเจคและสรุปผลงาน',
                'description' => 'การส่งมอบโปรเจคและสรุปผลงาน',
                'full_description' => '<section><strong>การส่งมอบโปรเจคและสรุปผลงาน</strong> เพื่อปิดโปรเจคและบันทึกบทเรียนที่ได้<br />&nbsp;</section>',
                'start_date' => '2025-09-08',
                'end_date' => '2025-09-08',
                'color' => '#8ac926',
                'category' => 'presentation',
                'order' => 16
            ]
        ];

        foreach ($events as $event) {
            CalendarEvent::create($event);
        }
    }
}
