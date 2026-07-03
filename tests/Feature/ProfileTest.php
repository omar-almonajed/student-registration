<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_index_is_accessible_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/courses');

        $response->assertOk();
    }

    public function test_student_can_enroll_in_available_course(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $course = Course::factory()->create(['capacity' => 5]);

        $response = $this
            ->actingAs($user)
            ->post('/enrollments', [
                'course_id' => $course->id,
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);
    }
}
