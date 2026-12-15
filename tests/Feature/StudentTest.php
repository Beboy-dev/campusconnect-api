<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($this->user);
    }

    public function test_can_list_paginated_students(): void
    {
        Student::factory()->count(15)->create();

        $response = $this->getJson('/api/students?page=1&per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'course',
                        'year_level',
                        'student_number',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ]);

        $this->assertCount(10, $response->json('data'));
    }

    public function test_can_search_students(): void
    {
        Student::factory()->create([
            'name' => 'Juan dela Cruz',
            'email' => 'juan@nemsu.edu.ph',
            'course' => 'BSCS',
        ]);

        Student::factory()->create([
            'name' => 'Maria Santos',
            'email' => 'maria@nemsu.edu.ph',
            'course' => 'BSIT',
        ]);

        $response = $this->getJson('/api/students?search=Juan');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Juan dela Cruz', $response->json('data.0.name'));
    }

    public function test_can_create_student(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john.doe@nemsu.edu.ph',
            'course' => 'BSCS',
            'year_level' => 2,
            'student_number' => '2024-0099',
        ];

        $response = $this->postJson('/api/students', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'John Doe')
            ->assertJsonPath('data.email', 'john.doe@nemsu.edu.ph');

        $this->assertDatabaseHas('students', [
            'email' => 'john.doe@nemsu.edu.ph',
        ]);
    }

    public function test_create_student_validates_required_fields(): void
    {
        $response = $this->postJson('/api/students', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'course', 'year_level']);
    }

    public function test_can_show_single_student(): void
    {
        $student = Student::factory()->create([
            'name' => 'Pedro Penduko',
        ]);

        $response = $this->getJson("/api/students/{$student->id}");

        $response->assertStatus(200)
            ->assertJsonPath('id', $student->id)
            ->assertJsonPath('name', 'Pedro Penduko');
    }

    public function test_can_update_student_ignoring_own_unique_fields(): void
    {
        $student = Student::factory()->create([
            'name' => 'Old Name',
            'email' => 'keep.email@nemsu.edu.ph',
            'course' => 'BSCS',
            'year_level' => 1,
            'student_number' => '2025-0001',
        ]);

        $payload = [
            'name' => 'Updated Name',
            'email' => 'keep.email@nemsu.edu.ph', // same email should pass unique check
            'course' => 'BSIT',
            'year_level' => 2,
            'student_number' => '2025-0001', // same student_number should pass unique check
        ];

        $response = $this->putJson("/api/students/{$student->id}", $payload);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.course', 'BSIT')
            ->assertJsonPath('data.year_level', 2);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Name',
            'course' => 'BSIT',
        ]);
    }

    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_user_cannot_create_student(): void
    {
        $studentUser = User::factory()->create(['role' => 'student']);
        Sanctum::actingAs($studentUser);

        $response = $this->postJson('/api/students', [
            'name' => 'Test Student',
            'email' => 'test.student@nemsu.edu.ph',
            'course' => 'BSCS',
            'year_level' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_student_user_can_update_own_record(): void
    {
        $student = Student::factory()->create([
            'email' => 'me@nemsu.edu.ph',
            'course' => 'BSCS',
        ]);

        $studentUser = User::factory()->create([
            'email' => 'me@nemsu.edu.ph',
            'role' => 'student',
        ]);
        Sanctum::actingAs($studentUser);

        $response = $this->putJson("/api/students/{$student->id}", [
            'name' => 'My Updated Name',
            'email' => 'me@nemsu.edu.ph',
            'course' => 'BSIT',
            'year_level' => 3,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'My Updated Name')
            ->assertJsonPath('data.course', 'BSIT');
    }

    public function test_student_user_cannot_update_other_student(): void
    {
        $otherStudent = Student::factory()->create([
            'email' => 'other@nemsu.edu.ph',
        ]);

        $studentUser = User::factory()->create([
            'email' => 'me@nemsu.edu.ph',
            'role' => 'student',
        ]);
        Sanctum::actingAs($studentUser);

        $response = $this->putJson("/api/students/{$otherStudent->id}", [
            'name' => 'Hacked Name',
            'email' => 'other@nemsu.edu.ph',
            'course' => 'BSIT',
            'year_level' => 3,
        ]);

        $response->assertStatus(403);
    }

    public function test_student_user_cannot_delete_student(): void
    {
        $student = Student::factory()->create();

        $studentUser = User::factory()->create(['role' => 'student']);
        Sanctum::actingAs($studentUser);

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }
}
