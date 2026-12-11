<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses index displays courses and empty state', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get('/courses')
        ->assertOk()
        ->assertSee('No courses found.');

    $course = Course::create([
        'user_id' => $user->id,
        'name' => 'Full Stack Web Development',
        'description' => 'Learn Laravel and modern frontend.',
        'duration' => 12,
        'fee' => 15000.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->get('/courses')
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee('15,000.00')
        ->assertSee('Medium')
        ->assertSee('Yes');
});

test('course create page renders form', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/courses/create')
        ->assertOk()
        ->assertSee('Create Course')
        ->assertSee('name="name"', false)
        ->assertSee('name="duration"', false)
        ->assertSee('name="fee"', false)
        ->assertSee('name="difficulty"', false)
        ->assertSee('name="is_active"', false);
});

test('course can be created and validated', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post('/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Impossible',
    ])->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

    $response = $this->post('/courses', [
        'name' => 'Database Systems',
        'description' => 'Relational databases and SQL.',
        'duration' => 8,
        'fee' => 12500.50,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ]);

    $response->assertRedirect('/courses')
        ->assertSessionHas('success', 'Course Database Systems created successfully!');

    $this->assertDatabaseHas('courses', [
        'user_id' => $user->id,
        'name' => 'Database Systems',
        'duration' => 8,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ]);
});

test('course detail page shows course or 404', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $course = Course::create([
        'user_id' => $user->id,
        'name' => 'Cloud Architecture',
        'description' => 'Deploying scalable apps.',
        'duration' => 10,
        'fee' => 20000.00,
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);

    $this->get("/courses/{$course->id}")
        ->assertOk()
        ->assertSee('Cloud Architecture')
        ->assertSee('Hard')
        ->assertSee('No');

    $this->get('/courses/99999')->assertNotFound();
});

test('course can be updated including inactive toggle', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $course = Course::create([
        'user_id' => $user->id,
        'name' => 'Intro to PHP',
        'description' => 'Basics of PHP',
        'duration' => 4,
        'fee' => 5000.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->get("/courses/{$course->id}/edit")
        ->assertOk()
        ->assertSee('Edit Course')
        ->assertSee('Intro to PHP');

    $this->put("/courses/{$course->id}", [
        'name' => 'Advanced PHP',
        'description' => 'OOP and Laravel',
        'duration' => 6,
        'fee' => 8500.00,
        'difficulty' => 'Medium',
        'is_active' => '0',
    ])->assertRedirect("/courses/{$course->id}")
        ->assertSessionHas('success', 'Course updated successfully!');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced PHP',
        'duration' => 6,
        'difficulty' => 'Medium',
        'is_active' => 0,
    ]);
});

test('course can be deleted', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $course = Course::create([
        'user_id' => $user->id,
        'name' => 'Temporary Course',
        'duration' => 2,
        'fee' => 1000.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->delete("/courses/{$course->id}")
        ->assertRedirect('/courses')
        ->assertSessionHas('success', 'Course deleted successfully!');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course create renders shared validation errors partial on invalid input', function () {
    $this->actingAs(User::factory()->create());

    $this->from(route('courses.create'))
        ->followingRedirects()
        ->post(route('courses.store'), [])
        ->assertOk()
        ->assertSee('Please fix the following errors:');
});
