<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'أحمد المدير',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'سارة الطالب',
                'password' => Hash::make('12345678'),
                'role' => 'student',
            ]
        );

        $courses = [
            [
                'code' => 'CS101',
                'title' => 'مقدمة في البرمجة',
                'description' => 'مسار تعليمي مبسط يساعدك على فهم أساسيات البرمجة وحل المشكلات بطريقة عملية.',
                'capacity' => 25,
                'credits' => 3,
            ],
            [
                'code' => 'DS201',
                'title' => 'أساسيات علم البيانات',
                'description' => 'تعلّم أساسيات التحليل البياني والتفسير الإحصائي واتخاذ القرارات بناء على البيانات.',
                'capacity' => 20,
                'credits' => 4,
            ],
            [
                'code' => 'UX301',
                'title' => 'أساسيات تصميم واجهات المستخدم',
                'description' => 'اصنع واجهات جذابة وسهلة الاستخدام مع فهم عميق لتجربة المستخدم.',
                'capacity' => 18,
                'credits' => 3,
            ],
            [
                'code' => 'MB401',
                'title' => 'التواصل المهني',
                'description' => 'طور مهارات العرض والكتابة والتواصل الاحترافي في بيئة عمل حديثة.',
                'capacity' => 30,
                'credits' => 2,
            ],
            [
                'code' => 'AI501',
                'title' => 'مقدمة إلى الذكاء الاصطناعي',
                'description' => 'تعرف على المبادئ الأساسية للذكاء الاصطناعي وكيفية تطبيقه في المشاريع العملية.',
                'capacity' => 22,
                'credits' => 4,
            ],
            [
                'code' => 'PM601',
                'title' => 'إدارة المشاريع الرقمية',
                'description' => 'تعلم كيفية تخطيط وتنفيذ المشاريع الرقمية بكفاءة واحتراف.',
                'capacity' => 24,
                'credits' => 3,
            ],
        ];

        foreach ($courses as $courseData) {
            Course::firstOrCreate(
                ['code' => $courseData['code']],
                [
                    'title' => $courseData['title'],
                    'description' => $courseData['description'],
                    'capacity' => $courseData['capacity'],
                    'credits' => $courseData['credits'],
                ]
            );
        }

        $course = Course::where('code', 'CS101')->firstOrFail();
        $secondCourse = Course::where('code', 'DS201')->firstOrFail();

        Enrollment::firstOrCreate(
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
            ],
            [
                'status' => 'enrolled',
                'enrolled_at' => now()->subDays(2),
                'grade' => 'A',
            ]
        );

        Enrollment::firstOrCreate(
            [
                'user_id' => $student->id,
                'course_id' => $secondCourse->id,
            ],
            [
                'status' => 'enrolled',
                'enrolled_at' => now()->subDay(),
                'grade' => 'B',
            ]
        );
    }
}
