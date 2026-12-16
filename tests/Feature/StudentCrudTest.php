<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('students index renders shell without embedding student rows directly', function () {
    $student = Student::create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
        'phone' => '9800000001',
        'address' => 'Kathmandu',
        'date_of_birth' => '2003-05-14',
    ]);

    $this->get('/students')
        ->assertOk()
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-search"', false)
        ->assertSee('id="student-pagination"', false)
        ->assertDontSee($student->email);

    $this->getJson('/students/data')
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonFragment([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'phone' => '9800000001',
        ]);
});

test('student create page renders form', function () {
    $this->get('/students/create')
        ->assertOk()
        ->assertSee('Create Student')
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="phone"', false);
});

test('student can be created and validated', function () {
    $this->post('/students', [])
        ->assertSessionHasErrors(['name', 'email', 'phone']);

    $response = $this->post('/students', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '9800000002',
        'address' => 'Lalitpur',
        'date_of_birth' => '2002-11-20',
    ]);

    $response->assertRedirect('/students')
        ->assertSessionHas('success', 'Student Bob Smith created successfully!');

    $this->assertDatabaseHas('students', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '9800000002',
    ]);

    // Duplicate email should fail validation rather than throwing a SQL error
    $this->post('/students', [
        'name' => 'Bob Clone',
        'email' => 'bob@example.com',
        'phone' => '9800000003',
    ])->assertSessionHasErrors(['email']);
});

test('student detail page shows student or 404', function () {
    $student = Student::create([
        'name' => 'Carol Lee',
        'email' => 'carol@example.com',
        'phone' => '9800000004',
        'address' => 'Pokhara',
        'date_of_birth' => '2004-01-10',
    ]);

    $this->get("/students/{$student->id}")
        ->assertOk()
        ->assertSee('Carol Lee')
        ->assertSee('carol@example.com')
        ->assertSee('Pokhara');

    $this->get('/students/99999')->assertNotFound();
});

test('student can be updated ignoring own unique email', function () {
    $student = Student::create([
        'name' => 'David Kim',
        'email' => 'david@example.com',
        'phone' => '9800000005',
        'address' => 'Biratnagar',
        'date_of_birth' => '2001-08-03',
    ]);

    $other = Student::create([
        'name' => 'Eve Ray',
        'email' => 'eve@example.com',
        'phone' => '9800000006',
    ]);

    $this->get("/students/{$student->id}/edit")
        ->assertOk()
        ->assertSee('Edit Student')
        ->assertSee('david@example.com')
        ->assertSee('value="2001-08-03"', false);

    // Updating with another student's email fails
    $this->put("/students/{$student->id}", [
        'name' => 'David Kim',
        'email' => $other->email,
        'phone' => '9800000005',
    ])->assertSessionHasErrors(['email']);

    // Updating keeping own email succeeds
    $this->put("/students/{$student->id}", [
        'name' => 'David Updated',
        'email' => 'david@example.com',
        'phone' => '9811111111',
        'address' => 'Bhaktapur',
        'date_of_birth' => '2001-08-03',
    ])->assertRedirect("/students/{$student->id}")
        ->assertSessionHas('success', 'Student updated successfully!');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'David Updated',
        'phone' => '9811111111',
        'address' => 'Bhaktapur',
    ]);
});

test('student can be deleted', function () {
    $student = Student::create([
        'name' => 'Frank Wu',
        'email' => 'frank@example.com',
        'phone' => '9800000007',
    ]);

    $this->delete("/students/{$student->id}")
        ->assertRedirect('/students')
        ->assertSessionHas('success', 'Student deleted successfully!');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('student detail formats date of birth and calculates age', function () {
    $this->travelTo('2026-12-11');

    $withDob = Student::create([
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'phone' => '9800000008',
        'date_of_birth' => '2000-01-15',
    ]);

    $withoutDob = Student::create([
        'name' => 'Alan Turing',
        'email' => 'alan@example.com',
        'phone' => '9800000009',
        'date_of_birth' => null,
    ]);

    expect($withDob->age)->toBe(26)
        ->and($withoutDob->age)->toBeNull();

    $this->get(route('students.show', $withDob))
        ->assertOk()
        ->assertSee('15 Jan 2000')
        ->assertSee('26');

    $this->get(route('students.show', $withoutDob))
        ->assertOk()
        ->assertSee('Not available');
});

test('student create renders shared validation errors partial on invalid input', function () {
    $this->from(route('students.create'))
        ->followingRedirects()
        ->post(route('students.store'), [])
        ->assertOk()
        ->assertSee('Please fix the following errors:');
});
