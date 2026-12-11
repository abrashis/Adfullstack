<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guest routes render login and register pages and navbar links', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Login')
        ->assertSee('Register')
        ->assertDontSee('Log Out');

    $this->get('/register')
        ->assertOk()
        ->assertSee('Register')
        ->assertSee('Login')
        ->assertDontSee('Log Out');
});

test('user can register with default user role, hashed password, and regenerated session', function () {
    $this->get('/register')->assertOk();
    $initialSessionId = session()->getId();

    $response = $this->post('/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'Secret123!',
        'password_confirmation' => 'Secret123!',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();
    expect(session()->getId())->not->toBe($initialSessionId);

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('Secret123!')
        ->and(Hash::check('Secret123!', $user->password))->toBeTrue();
});

test('registration validates required fields, unique email, and confirmed password', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post('/register', [
        'name' => '',
        'email' => 'taken@example.com',
        'password' => 'short',
        'password_confirmation' => 'mismatch',
    ])->assertSessionHasErrors(['name', 'email', 'password']);

    $this->assertGuest();
});

test('user can login with valid credentials and session is regenerated', function () {
    $user = User::factory()->create([
        'email' => 'student@example.com',
        'password' => 'Password123!',
    ]);

    $this->get('/login')->assertOk();
    $initialSessionId = session()->getId();

    $this->post('/login', [
        'email' => 'student@example.com',
        'password' => 'Password123!',
    ])->assertRedirect(route('courses.index'));

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($initialSessionId);
});

test('invalid login returns generic error without revealing email existence', function () {
    User::factory()->create([
        'email' => 'real@example.com',
        'password' => 'Password123!',
    ]);

    $wrongPassword = $this->post('/login', [
        'email' => 'real@example.com',
        'password' => 'WrongPassword!',
    ]);
    $wrongPassword->assertSessionHasErrors('email');
    $this->assertGuest();

    $missingEmail = $this->post('/login', [
        'email' => 'missing@example.com',
        'password' => 'WrongPassword!',
    ]);
    $missingEmail->assertSessionHasErrors('email');
    $this->assertGuest();

    expect(session('errors')->first('email'))->toBe('The provided credentials do not match our records.');
});

test('protected routes redirect guests to login and guest routes redirect authenticated users', function () {
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/courses/create')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
    $this->get('/students/create')->assertRedirect(route('login'));
    $this->post('/logout')->assertRedirect(route('login'));

    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get('/login')->assertRedirect('/');
    $this->get('/register')->assertRedirect('/');
});

test('authenticated user can logout and session and csrf token are regenerated', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Courses')
        ->assertSee('Students')
        ->assertSee('Log Out');

    $oldToken = session()->token();
    $oldSessionId = session()->getId();

    $this->post('/logout')->assertRedirect(route('login'));

    $this->assertGuest();
    expect(session()->getId())->not->toBe($oldSessionId)
        ->and(session()->token())->not->toBe($oldToken);
});

test('course store assigns authenticated user id and ignores tampered user id', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($owner)
        ->post('/courses', [
            'user_id' => $other->id,
            'name' => 'Laravel Security',
            'description' => 'Auth and Gates',
            'duration' => 6,
            'fee' => 9500.00,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])
        ->assertRedirect(route('courses.index'));

    $course = Course::where('name', 'Laravel Security')->firstOrFail();
    expect($course->user_id)->toBe($owner->id)
        ->and($course->user->is($owner))->toBeTrue()
        ->and($owner->courses)->toHaveCount(1);
});

test('regular users only see and manage their own courses', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $courseA = Course::create([
        'user_id' => $userA->id,
        'name' => 'Course Alpha',
        'duration' => 4,
        'fee' => 4000,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $courseB = Course::create([
        'user_id' => $userB->id,
        'name' => 'Course Beta',
        'duration' => 8,
        'fee' => 8000,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->actingAs($userA);

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Course Alpha')
        ->assertDontSee('Course Beta');

    $this->get("/courses/{$courseA->id}")->assertOk();
    $this->get("/courses/{$courseB->id}")->assertForbidden();
    $this->get("/courses/{$courseB->id}/edit")->assertForbidden();
    $this->put("/courses/{$courseB->id}", [
        'name' => 'Hacked',
        'duration' => 1,
        'fee' => 100,
        'difficulty' => 'Easy',
    ])->assertForbidden();
    $this->delete("/courses/{$courseB->id}")->assertForbidden();

    $this->assertDatabaseHas('courses', ['id' => $courseB->id, 'name' => 'Course Beta']);
});

test('admin seeder creates admin account with full access to all courses', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    expect($admin->role)->toBe('admin')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();

    $owner = User::factory()->create();
    $course = Course::create([
        'user_id' => $owner->id,
        'name' => 'Owner Course',
        'duration' => 5,
        'fee' => 5500,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Owner Course');

    $this->get("/courses/{$course->id}")->assertOk();
    $this->get("/courses/{$course->id}/edit")->assertOk();
    $this->put("/courses/{$course->id}", [
        'name' => 'Admin Updated Course',
        'duration' => 7,
        'fee' => 7000,
        'difficulty' => 'Hard',
        'is_active' => '1',
    ])->assertRedirect("/courses/{$course->id}");

    $this->delete("/courses/{$course->id}")->assertRedirect('/courses');
    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('all authenticated users can access students without per-user ownership restriction', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '9800000010',
    ]);

    $this->actingAs($userA)
        ->get("/students/{$student->id}")
        ->assertOk()
        ->assertSee('Shared Student');

    $this->actingAs($userB)
        ->get("/students/{$student->id}/edit")
        ->assertOk()
        ->assertSee('Shared Student');
});
