<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(CategorySeeder::class);

        // Create 100 instructors with images and assign role 'instructor'
        User::factory()
            ->count(100)
            ->create()
            ->each(function ($user) {
                // Assign role using Spatie method (preferred)
                $user->assignRole('instructor');

                // Download random image for instructor
                $imageContents = Http::get('https://picsum.photos/200')->body();
                $tempPath = sys_get_temp_dir() . '/' . uniqid() . '.jpg';
                file_put_contents($tempPath, $imageContents);

                $user->addMedia($tempPath)
                    ->preservingOriginal()
                    ->toMediaCollection('instructor-image');

                unlink($tempPath);
            });

        // Create 100 courses with images
        Course::factory()
            ->count(100)
            ->create()
            ->each(function ($course) {
                $imageContents = Http::get('https://picsum.photos/400/300')->body();
                $tempPath = sys_get_temp_dir() . '/' . uniqid() . '.jpg';
                file_put_contents($tempPath, $imageContents);

                $course->addMedia($tempPath)
                    ->preservingOriginal()
                    ->toMediaCollection('course-image');

                unlink($tempPath);
            });
    }
}
