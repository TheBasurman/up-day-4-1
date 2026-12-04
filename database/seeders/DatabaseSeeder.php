<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $courses = [
            ['title' => 'Повышение квалификации педагогов', 'description' => 'Современные методы обучения и цифровые инструменты.', 'duration' => '72 часа'],
            ['title' => 'Охрана труда на производстве', 'description' => 'Нормативные требования и практика обеспечения безопасности.', 'duration' => '40 часов'],
            ['title' => 'Программирование веб-приложений', 'description' => 'Backend и frontend разработка современных информационных систем.', 'duration' => '144 часа'],
            ['title' => 'Профессиональная переподготовка', 'description' => 'Комплексная подготовка для смены профессиональной сферы.', 'duration' => '250 часов'],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['title' => $course['title']], $course);
        }
    }
}
