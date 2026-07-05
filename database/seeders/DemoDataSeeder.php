<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Assignment;
use App\Models\Banner;
use App\Models\Course;
use App\Models\CourseBuy;
use App\Models\CustomNotification;
use App\Models\Questions;
use App\Models\Quizze;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for local / Swagger testing.
 *
 * Admin login:
 *   email: admin@lionsforcesacademy.com
 *   password: admin123456
 *
 * All 20 users password: 123456789
 * User #1: alikhanbloch1233@gmail.com | device_id: xyz
 *
 * Run: php artisan db:seed
 * Fresh: php artisan migrate:fresh --seed
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@lionsforcesacademy.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123456'),
            ]
        );

        $users = $this->seedUsers();
        $courses = $this->seedCourses();
        $this->seedSyllabi($courses);
        $this->seedBanners();
        $this->seedCourseBuys($users, $courses);
        $this->seedAssignments($courses);
        $quizzes = $this->seedQuizzes($courses);
        $this->seedQuizQuestions($quizzes);
        $this->seedNotifications($users);

        $this->command?->info('Demo data seeded successfully.');
        $this->command?->info('Admin: admin@lionsforcesacademy.com / admin123456');
        $this->command?->info('Users: 20 accounts — password 123456789 for all');
        $this->command?->info('Test user: alikhanbloch1233@gmail.com | device_id: xyz');
    }

    private function seedUsers(): array
    {
        $names = [
            'Ali Abid Khan', 'Ahmed Hassan', 'Fatima Zahra', 'Usman Malik', 'Ayesha Bibi',
            'Bilal Ahmed', 'Sana Khan', 'Hassan Raza', 'Maryam Noor', 'Omar Sheikh',
            'Zainab Ali', 'Imran Qureshi', 'Hira Shah', 'Kamran Butt', 'Nida Akram',
            'Saad Mehmood', 'Rabia Tariq', 'Faisal Iqbal', 'Amna Siddiqui', 'Tariq Javed',
        ];

        $cities = ['Sahiwal', 'Lahore', 'Karachi', 'Islamabad', 'Multan', 'Faisalabad', 'Rawalpindi', 'Peshawar'];

        $users = [];

        foreach ($names as $index => $name) {
            $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $email = $index === 0
                ? 'alikhanbloch1233@gmail.com'
                : 'student' . $num . '@demo.lionsforcesacademy.com';

            $users[] = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'city' => $cities[$index % count($cities)],
                    'phone' => '0316' . str_pad((string) (6988900 + $index), 7, '0', STR_PAD_LEFT),
                    'password' => Hash::make('123456789'),
                    'email_verified_at' => now(),
                    'device_id' => $index === 0 ? 'xyz' : 'device-' . $num,
                    'device_token' => 'demo-fcm-token-' . $num,
                    'is_blocked' => $index === 19,
                ]
            );
        }

        return $users;
    }

    private function seedCourses(): array
    {
        $coursesData = [
            ['title' => 'Introduction to Physics', 'is_paid' => 0, 'price' => 0, 'author' => 'Dr. Khan'],
            ['title' => 'Basic Mathematics', 'is_paid' => 0, 'price' => 0, 'author' => 'Prof. Ahmed'],
            ['title' => 'English Grammar Basics', 'is_paid' => 0, 'price' => 0, 'author' => 'Ms. Sara'],
            ['title' => 'Computer Fundamentals', 'is_paid' => 0, 'price' => 0, 'author' => 'Engr. Bilal'],
            ['title' => 'Islamic Studies Intro', 'is_paid' => 0, 'price' => 0, 'author' => 'Maulana Hassan'],
            ['title' => 'Advanced Physics MDCAT', 'is_paid' => 1, 'price' => 2500, 'author' => 'Dr. Khan'],
            ['title' => 'Chemistry Complete Course', 'is_paid' => 1, 'price' => 3000, 'author' => 'Dr. Fatima'],
            ['title' => 'Biology MDCAT Prep', 'is_paid' => 1, 'price' => 2800, 'author' => 'Dr. Usman'],
            ['title' => 'Mathematics Part 1', 'is_paid' => 1, 'price' => 2000, 'author' => 'Prof. Ahmed'],
            ['title' => 'Mathematics Part 2', 'is_paid' => 1, 'price' => 2200, 'author' => 'Prof. Ahmed'],
            ['title' => 'English MDCAT', 'is_paid' => 1, 'price' => 1500, 'author' => 'Ms. Sara'],
            ['title' => 'Logical Reasoning', 'is_paid' => 1, 'price' => 1800, 'author' => 'Mr. Omar'],
            ['title' => 'Past Papers Bundle 2025', 'is_paid' => 1, 'price' => 3500, 'author' => 'Lion Forces Team'],
        ];

        $courses = [];

        foreach ($coursesData as $data) {
            $courses[] = Course::updateOrCreate(
                ['title' => $data['title']],
                [
                    'description' => 'Demo course: ' . $data['title'] . '. Comprehensive preparation material for students.',
                    'author' => $data['author'],
                    'price' => $data['price'],
                    'is_paid' => $data['is_paid'],
                    'thumbnail' => 'storage/courses/demo_' . md5($data['title']) . '.jpg',
                ]
            );
        }

        return $courses;
    }

    private function seedSyllabi(array $courses): void
    {
        foreach ($courses as $course) {
            for ($i = 1; $i <= 2; $i++) {
                Syllabus::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'name' => $course->title . ' — Chapter ' . $i,
                    ],
                    [
                        'file' => 'storage/syllabus/demo_' . $course->id . '_' . $i . '.pdf',
                        'thumbnail' => 'storage/syllabus/thumb_' . $course->id . '_' . $i . '.jpg',
                    ]
                );
            }
        }
    }

    private function seedBanners(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            Banner::updateOrCreate(
                ['banner' => 'storage/banner/demo_banner_' . $i . '.jpg'],
                []
            );
        }
    }

    private function seedCourseBuys(array $users, array $courses): void
    {
        $paidCourses = collect($courses)->where('is_paid', 1)->values();
        $statuses = [
            CourseBuy::ACCEPTED,
            CourseBuy::PENDING,
            CourseBuy::REJECTED,
            CourseBuy::NEW,
        ];

        foreach ($users as $index => $user) {
            if ($index >= 15) {
                break;
            }

            $course = $paidCourses[$index % $paidCourses->count()];
            $status = $statuses[$index % count($statuses)];

            CourseBuy::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                ],
                [
                    'price' => $course->price,
                    'status' => $status,
                    'trx_id' => in_array($status, [CourseBuy::ACCEPTED, CourseBuy::PENDING])
                        ? 'TRX-DEMO-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT)
                        : null,
                    'proof' => in_array($status, [CourseBuy::ACCEPTED, CourseBuy::PENDING])
                        ? 'storage/proof/demo_proof_' . ($index + 1) . '.jpg'
                        : null,
                ]
            );
        }
    }

    private function seedAssignments(array $courses): void
    {
        $paidCourses = collect($courses)->where('is_paid', 1)->take(5);

        foreach ($paidCourses as $index => $course) {
            Assignment::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'title' => 'Assignment ' . ($index + 1) . ' — ' . $course->title,
                ],
                [
                    'description' => 'Complete all exercises from chapter ' . ($index + 1) . '. Submit before deadline.',
                    'deadline' => now()->addDays(7 + $index)->toDateTimeString(),
                ]
            );
        }
    }

    private function seedQuizzes(array $courses): array
    {
        $quizzes = [];
        $paidCourses = collect($courses)->where('is_paid', 1)->take(4);

        foreach ($paidCourses as $index => $course) {
            $quizzes[] = Quizze::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'title' => 'Quiz — ' . $course->title,
                ],
                [
                    'time_limit' => 30 + ($index * 5),
                ]
            );
        }

        return $quizzes;
    }

    private function seedQuizQuestions(array $quizzes): void
    {
        foreach ($quizzes as $quiz) {
            for ($q = 1; $q <= 4; $q++) {
                Questions::updateOrCreate(
                    [
                        'quiz_id' => $quiz->id,
                        'question' => 'Demo question ' . $q . ' for ' . $quiz->title . '?',
                    ],
                    [
                        'options' => json_encode(['Option A', 'Option B', 'Option C', 'Option D']),
                        'correct_answer' => 'Option A',
                    ]
                );
            }
        }
    }

    private function seedNotifications(array $users): void
    {
        CustomNotification::updateOrCreate(
            [
                'user_id' => null,
                'type' => CustomNotification::PUBLIC,
                'message' => json_encode(['title' => 'Welcome', 'body' => 'Welcome to Lion Forces Academy!']),
            ],
            [
                'is_read' => CustomNotification::UNREAD,
                'is_deleted' => CustomNotification::NOT_DELETED,
            ]
        );

        foreach (array_slice($users, 0, 5) as $user) {
            CustomNotification::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'message' => json_encode([
                        'title' => 'Course Update',
                        'body' => 'Hi ' . $user->name . ', your course progress has been updated.',
                    ]),
                ],
                [
                    'type' => CustomNotification::PRIVATE,
                    'is_read' => CustomNotification::UNREAD,
                    'is_deleted' => CustomNotification::NOT_DELETED,
                ]
            );
        }
    }
}
