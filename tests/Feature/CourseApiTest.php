<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses api index returns empty list then formatted courses', function () {
    $this->getJson('/api/courses')
        ->assertOk()
        ->assertExactJson(['data' => []]);

    $course = Course::create([
        'name' => 'Full Stack Web Development',
        'description' => 'Learn Laravel and modern frontend.',
        'duration' => 12,
        'fee' => 15000.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertExactJson([
            'data' => [
                [
                    'id' => $course->id,
                    'name' => 'Full Stack Web Development',
                    'description' => 'Learn Laravel and modern frontend.',
                    'duration' => 12,
                    'fee' => '15000.00',
                    'difficulty' => 'Medium',
                    'is_active' => true,
                ],
            ],
        ]);
});

test('courses api store creates course and returns 201', function () {
    $response = $this->postJson('/api/courses', [
        'name' => 'Database Systems',
        'description' => 'Relational databases and SQL.',
        'duration' => 8,
        'fee' => 12500.50,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Database Systems')
        ->assertJsonPath('data.description', 'Relational databases and SQL.')
        ->assertJsonPath('data.duration', 8)
        ->assertJsonPath('data.fee', '12500.50')
        ->assertJsonPath('data.difficulty', 'Easy')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'Database Systems',
        'duration' => 8,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ]);
});

test('courses api store defaults is_active to true when omitted', function () {
    $this->postJson('/api/courses', [
        'name' => 'API Design',
        'duration' => 6,
        'fee' => 9000,
        'difficulty' => 'Medium',
    ])
        ->assertCreated()
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'API Design',
        'is_active' => 1,
    ]);
});

test('courses api store returns 422 on invalid input', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Impossible',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

    $this->assertDatabaseCount('courses', 0);
});

test('courses api show returns course resource or 404', function () {
    $course = Course::create([
        'name' => 'Cloud Architecture',
        'description' => 'Deploying scalable apps.',
        'duration' => 10,
        'fee' => 20000.00,
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'id' => $course->id,
                'name' => 'Cloud Architecture',
                'description' => 'Deploying scalable apps.',
                'duration' => 10,
                'fee' => '20000.00',
                'difficulty' => 'Hard',
                'is_active' => false,
            ],
        ]);

    $this->getJson('/api/courses/99999')->assertNotFound();
});

test('courses api update modifies course and returns 200', function () {
    $course = Course::create([
        'name' => 'Intro to PHP',
        'description' => 'Basics of PHP',
        'duration' => 4,
        'fee' => 5000.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Advanced PHP',
        'description' => 'OOP and Laravel',
        'duration' => 6,
        'fee' => 8500.00,
        'difficulty' => 'Medium',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'id' => $course->id,
                'name' => 'Advanced PHP',
                'description' => 'OOP and Laravel',
                'duration' => 6,
                'fee' => '8500.00',
                'difficulty' => 'Medium',
                'is_active' => false,
            ],
        ]);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced PHP',
        'duration' => 6,
        'difficulty' => 'Medium',
        'is_active' => 0,
    ]);
});

test('courses api update returns 422 on invalid input', function () {
    $course = Course::create([
        'name' => 'Intro to PHP',
        'duration' => 4,
        'fee' => 5000.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => '',
        'duration' => 0,
        'fee' => -1,
        'difficulty' => 'Invalid',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Intro to PHP',
    ]);
});

test('courses api destroy deletes course and returns 204', function () {
    $course = Course::create([
        'name' => 'Temporary Course',
        'duration' => 2,
        'fee' => 1000.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertModelMissing($course);
});
