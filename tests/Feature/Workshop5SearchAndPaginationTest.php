<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access course search or student data endpoints', function () {
    $this->get('/courses/search')->assertRedirect(route('login'));
    $this->get('/students/data')->assertRedirect(route('login'));
});

test('courses page renders search input and course results tbody', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/courses')
        ->assertOk()
        ->assertSee('id="course-search"', false)
        ->assertSee('placeholder="Search by course name..."', false)
        ->assertSee('id="course-results"', false);
});

test('regular user can search only their own courses by name', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    Course::create([
        'user_id' => $owner->id,
        'name' => 'Laravel Fundamentals',
        'duration' => 6,
        'fee' => 12000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    Course::create([
        'user_id' => $owner->id,
        'name' => 'React Frontend',
        'duration' => 8,
        'fee' => 15000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    Course::create([
        'user_id' => $otherUser->id,
        'name' => 'Laravel Advanced',
        'duration' => 10,
        'fee' => 20000,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
        ->assertJsonMissing(['name' => 'Laravel Advanced'])
        ->assertJsonMissing(['name' => 'React Frontend']);

    $this->actingAs($owner)
        ->getJson('/courses/search?search=')
        ->assertOk()
        ->assertJsonCount(2);

    $this->actingAs($owner)
        ->getJson('/courses/search?search=Nonexistent')
        ->assertOk()
        ->assertExactJson([]);
});

test('admin user can search across all courses', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $userA = User::factory()->create();
    $userB = User::factory()->create();

    Course::create([
        'user_id' => $userA->id,
        'name' => 'Laravel API Design',
        'duration' => 5,
        'fee' => 9000,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    Course::create([
        'user_id' => $userB->id,
        'name' => 'Laravel Testing',
        'duration' => 4,
        'fee' => 8000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Laravel API Design'])
        ->assertJsonFragment(['name' => 'Laravel Testing']);
});

test('course search validates search length', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson('/courses/search?search='.str_repeat('a', 256))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['search']);
});

test('students index renders required Workshop 5 ids and does not query students', function () {
    Student::create([
        'name' => 'Hidden Until Fetch',
        'email' => 'hidden@example.com',
        'phone' => '9800000099',
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/students')
        ->assertOk()
        ->assertSee('id="student-search"', false)
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-pagination"', false)
        ->assertSee('id="student-previous"', false)
        ->assertSee('id="student-next"', false)
        ->assertSee('id="student-page"', false)
        ->assertDontSee('Hidden Until Fetch');
});

test('student data endpoint paginates records using page size 10', function () {
    $this->actingAs(User::factory()->create());

    for ($i = 1; $i <= 25; $i++) {
        Student::create([
            'name' => "Student {$i}",
            'email' => "student{$i}@example.com",
            'phone' => '98000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
        ]);
    }

    $page1 = $this->getJson('/students/data?page=1')->assertOk();
    $page1->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('students.0.name', 'Student 1')
        ->assertJsonPath('students.9.name', 'Student 10');

    $page2 = $this->getJson('/students/data?page=2')->assertOk();
    $page2->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('students.0.name', 'Student 11');

    $page3 = $this->getJson('/students/data?page=3')->assertOk();
    $page3->assertJsonPath('current_page', 3)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(5, 'students')
        ->assertJsonPath('students.0.name', 'Student 21');

    // Out-of-range page clamps safely to last page
    $this->getJson('/students/data?page=99')
        ->assertOk()
        ->assertJsonPath('current_page', 3)
        ->assertJsonPath('last_page', 3);
});

test('student data endpoint searches across name, email, and phone and handles empty matches', function () {
    $this->actingAs(User::factory()->create());

    Student::create([
        'name' => 'John Carter',
        'email' => 'john.carter@example.com',
        'phone' => '9812345678',
    ]);

    Student::create([
        'name' => 'Maya Lin',
        'email' => 'maya@example.com',
        'phone' => '9899998888',
    ]);

    $this->getJson('/students/data?search=John&page=1')
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'John Carter')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);

    $this->getJson('/students/data?search=maya@example&page=1')
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Maya Lin');

    $this->getJson('/students/data?search=981234&page=1')
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'John Carter');

    $this->getJson('/students/data?search=DoesNotExist&page=1')
        ->assertOk()
        ->assertJsonCount(0, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});

test('student data endpoint validates invalid page parameter', function () {
    $this->actingAs(User::factory()->create());

    $this->getJson('/students/data?page=0')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['page']);

    $this->getJson('/students/data?page=abc')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['page']);
});
