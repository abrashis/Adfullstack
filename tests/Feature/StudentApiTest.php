<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students api index returns empty list then formatted students', function () {
    $this->travelTo('2026-12-11');

    $this->getJson('/api/students')
        ->assertOk()
        ->assertExactJson(['data' => []]);

    $student = Student::create([
        'name' => 'Alice Johnson',
        'email' => 'alice@example.com',
        'phone' => '9800000001',
        'address' => 'Kathmandu',
        'date_of_birth' => '2003-05-14',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertExactJson([
            'data' => [
                [
                    'id' => $student->id,
                    'name' => 'Alice Johnson',
                    'email' => 'alice@example.com',
                    'phone' => '9800000001',
                    'address' => 'Kathmandu',
                    'date_of_birth' => '2003-05-14',
                    'age' => 23,
                ],
            ],
        ]);
});

test('students api store creates student and returns 201', function () {
    $this->travelTo('2026-12-11');

    $response = $this->postJson('/api/students', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '9800000002',
        'address' => 'Lalitpur',
        'date_of_birth' => '2002-11-20',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Bob Smith')
        ->assertJsonPath('data.email', 'bob@example.com')
        ->assertJsonPath('data.phone', '9800000002')
        ->assertJsonPath('data.address', 'Lalitpur')
        ->assertJsonPath('data.date_of_birth', '2002-11-20')
        ->assertJsonPath('data.age', 24);

    $this->assertDatabaseHas('students', [
        'name' => 'Bob Smith',
        'email' => 'bob@example.com',
        'phone' => '9800000002',
    ]);
});

test('students api store returns 422 on missing required fields', function () {
    $this->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);

    $this->assertDatabaseCount('students', 0);
});

test('students api store returns 422 on duplicate email', function () {
    Student::create([
        'name' => 'Existing Student',
        'email' => 'duplicate@example.com',
        'phone' => '9800000001',
    ]);

    $this->postJson('/api/students', [
        'name' => 'New Student',
        'email' => 'duplicate@example.com',
        'phone' => '9800000002',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->assertDatabaseCount('students', 1);
});

test('students api show returns student resource or 404', function () {
    $student = Student::create([
        'name' => 'Alan Turing',
        'email' => 'alan@example.com',
        'phone' => '9800000009',
        'address' => null,
        'date_of_birth' => null,
    ]);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'id' => $student->id,
                'name' => 'Alan Turing',
                'email' => 'alan@example.com',
                'phone' => '9800000009',
                'address' => null,
                'date_of_birth' => null,
                'age' => null,
            ],
        ]);

    $this->getJson('/api/students/99999')->assertNotFound();
});

test('students api update updates student while ignoring own email', function () {
    $this->travelTo('2026-12-11');

    $student = Student::create([
        'name' => 'David Kim',
        'email' => 'david@example.com',
        'phone' => '9800000005',
        'address' => 'Biratnagar',
        'date_of_birth' => '2001-08-03',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'David Updated',
        'email' => 'david@example.com',
        'phone' => '9811111111',
        'address' => 'Bhaktapur',
        'date_of_birth' => '2001-08-03',
    ])
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'id' => $student->id,
                'name' => 'David Updated',
                'email' => 'david@example.com',
                'phone' => '9811111111',
                'address' => 'Bhaktapur',
                'date_of_birth' => '2001-08-03',
                'age' => 25,
            ],
        ]);

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'David Updated',
        'phone' => '9811111111',
        'address' => 'Bhaktapur',
    ]);
});

test('students api update returns 422 when email belongs to another student', function () {
    $student = Student::create([
        'name' => 'David Kim',
        'email' => 'david@example.com',
        'phone' => '9800000005',
    ]);

    $other = Student::create([
        'name' => 'Eve Ray',
        'email' => 'eve@example.com',
        'phone' => '9800000006',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'David Kim',
        'email' => $other->email,
        'phone' => '9800000005',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'email' => 'david@example.com',
    ]);
});

test('students api destroy deletes student and returns 204', function () {
    $student = Student::create([
        'name' => 'Frank Wu',
        'email' => 'frank@example.com',
        'phone' => '9800000007',
    ]);

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertModelMissing($student);
});
