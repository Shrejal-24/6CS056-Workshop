<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function studentData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Alice Student',
        'email' => 'alice@example.com',
        'phone' => '0712345678',
        'address' => '12 Main Street',
        'date_of_birth' => '2000-05-15',
    ], $overrides);
}

it('shows the student page shell without rendering records', function () {
    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="student-search"', false)
        ->assertSee('<tbody id="student-table-body"></tbody>', false)
        ->assertSee('id="student-pagination"', false);
});

it('lists students through the data endpoint', function () {
    Student::create(studentData());

    $this->get(route('students.index'))
        ->assertOk()
        ->assertDontSee('Alice Student');

    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonPath('students.0.name', 'Alice Student')
        ->assertJsonPath('students.0.email', 'alice@example.com')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});

it('shows the create form', function () {
    $this->get(route('students.create'))
        ->assertOk()
        ->assertSee('Create Student');
});

it('creates a student', function () {
    $response = $this->post(route('students.store'), studentData());

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success', 'Student Alice Student created successfully.');

    $this->assertDatabaseHas('students', [
        'name' => 'Alice Student',
        'email' => 'alice@example.com',
        'phone' => '0712345678',
    ]);
});

it('shows a student', function () {
    $student = Student::create(studentData());

    $this->get(route('students.show', $student->id))
        ->assertOk()
        ->assertSee('Alice Student')
        ->assertSee('alice@example.com')
        ->assertSee('12 Main Street')
        ->assertSee('15 May 2000');
});

it('returns 404 for a missing student', function () {
    $this->get(route('students.show', 999))->assertNotFound();
    $this->get(route('students.edit', 999))->assertNotFound();
});

it('shows the edit form with existing values', function () {
    $student = Student::create(studentData());

    $this->get(route('students.edit', $student->id))
        ->assertOk()
        ->assertSee('Alice Student')
        ->assertSee('alice@example.com')
        ->assertSee('0712345678');
});

it('updates a student and allows the current email', function () {
    $student = Student::create(studentData());

    $response = $this->put(route('students.update', $student->id), studentData([
        'name' => 'Alice Updated',
        'address' => '99 New Road',
    ]));

    $response->assertRedirect(route('students.show', $student->id));
    $response->assertSessionHas('success', 'Student updated successfully.');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Alice Updated',
        'email' => 'alice@example.com',
        'address' => '99 New Road',
    ]);
});

it('deletes a student', function () {
    $student = Student::create(studentData());

    $response = $this->delete(route('students.destroy', $student->id));

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success', 'Student deleted successfully.');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

it('rejects empty required fields', function () {
    $this->post(route('students.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'phone']);
});

it('rejects an invalid email address', function () {
    $this->post(route('students.store'), studentData([
        'email' => 'not-an-email',
    ]))->assertSessionHasErrors('email');
});

it('rejects a duplicate email address', function () {
    Student::create(studentData());

    $this->post(route('students.store'), studentData([
        'name' => 'Another Student',
    ]))->assertSessionHasErrors('email');
});

it('rejects an email already used by another student on update', function () {
    $alice = Student::create(studentData());

    $bob = Student::create(studentData([
        'name' => 'Bob Student',
        'email' => 'bob@example.com',
    ]));

    $this->put(route('students.update', $bob->id), studentData([
        'email' => $alice->email,
    ]))->assertSessionHasErrors('email');
});

it('rejects a phone longer than 20 characters', function () {
    $this->post(route('students.store'), studentData([
        'phone' => str_repeat('1', 21),
    ]))->assertSessionHasErrors('phone');
});

it('rejects a name longer than 255 characters', function () {
    $this->post(route('students.store'), studentData([
        'name' => str_repeat('a', 256),
    ]))->assertSessionHasErrors('name');
});

it('rejects an address longer than 500 characters', function () {
    $this->post(route('students.store'), studentData([
        'address' => str_repeat('a', 501),
    ]))->assertSessionHasErrors('address');
});

it('allows an empty optional address and date of birth', function () {
    $response = $this->post(route('students.store'), studentData([
        'address' => '',
        'date_of_birth' => '',
    ]));

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('students', [
        'email' => 'alice@example.com',
        'address' => null,
        'date_of_birth' => null,
    ]);
});

it('rejects an invalid date of birth', function () {
    $this->post(route('students.store'), studentData([
        'date_of_birth' => 'not-a-date',
    ]))->assertSessionHasErrors('date_of_birth');
});

it('retains old input after a validation failure', function () {
    $this->from(route('students.create'))
        ->post(route('students.store'), studentData([
            'name' => '',
            'email' => 'kept@example.com',
        ]))
        ->assertRedirect(route('students.create'))
        ->assertSessionHasErrors('name');

    $this->get(route('students.create'))
        ->assertSee('kept@example.com');
});
