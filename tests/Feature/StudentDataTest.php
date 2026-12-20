<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

function createDataStudent(int $index, ?string $name = null): Student
{
    return Student::create([
        'name' => $name ?? 'Student '.$index,
        'email' => 'student'.$index.'@example.com',
        'phone' => '07000000'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
        'address' => $index.' Test Street',
        'date_of_birth' => '2000-01-01',
    ]);
}

it('does not query students while serving the students page', function () {
    createDataStudent(1);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get(route('students.index'))->assertOk();

    $studentQueries = collect(DB::getQueryLog())
        ->pluck('query')
        ->filter(fn (string $query) => preg_match('/\bfrom\s+["`]?students\b/i', $query) === 1);

    expect($studentQueries)->toBeEmpty();
});

it('returns the first page of students with pagination metadata', function () {
    foreach (range(1, 25) as $index) {
        createDataStudent($index);
    }

    $response = $this->getJson(route('students.data'))->assertOk();

    expect($response->json('students'))->toHaveCount(10);
    expect($response->json('current_page'))->toBe(1);
    expect($response->json('last_page'))->toBe(3);
    expect($response->json('students.0.email'))->toBe('student1@example.com');
});

it('returns the final partial page of students', function () {
    foreach (range(1, 25) as $index) {
        createDataStudent($index);
    }

    $response = $this->getJson(route('students.data', ['page' => 3]))->assertOk();

    expect($response->json('students'))->toHaveCount(5);
    expect($response->json('current_page'))->toBe(3);
    expect($response->json('last_page'))->toBe(3);
    expect($response->json('students.4.id'))->toBe(25);
});

it('searching uses the filtered count for the last page', function () {
    foreach (range(1, 12) as $index) {
        createDataStudent($index, 'John Doe '.$index);
    }

    foreach (range(13, 17) as $index) {
        createDataStudent($index, 'Jane Smith '.$index);
    }

    $pageOne = $this->getJson(route('students.data', ['search' => 'john', 'page' => 1]))
        ->assertOk();

    expect($pageOne->json('students'))->toHaveCount(10);
    expect($pageOne->json('current_page'))->toBe(1);
    expect($pageOne->json('last_page'))->toBe(2);

    $pageTwo = $this->getJson(route('students.data', ['search' => 'john', 'page' => 2]))
        ->assertOk();

    expect($pageTwo->json('students'))->toHaveCount(2);
    expect($pageTwo->json('current_page'))->toBe(2);
    expect($pageTwo->json('last_page'))->toBe(2);
});

it('searches students by email and phone', function () {
    createDataStudent(1, 'Alice Student');
    createDataStudent(2, 'Bob Student');

    $byEmail = $this->getJson(route('students.data', ['search' => 'student1@example.com']))
        ->assertOk();

    expect($byEmail->json('students'))->toHaveCount(1);
    expect($byEmail->json('students.0.name'))->toBe('Alice Student');

    $byPhone = $this->getJson(route('students.data', ['search' => '0700000002']))
        ->assertOk();

    expect($byPhone->json('students'))->toHaveCount(1);
    expect($byPhone->json('students.0.name'))->toBe('Bob Student');
});

it('returns an empty page when no student matches', function () {
    createDataStudent(1);

    $response = $this->getJson(route('students.data', ['search' => 'nobody-matches']))
        ->assertOk();

    expect($response->json('students'))->toBe([]);
    expect($response->json('current_page'))->toBe(1);
    expect($response->json('last_page'))->toBe(1);
});

it('clamps invalid page values to valid pages', function () {
    foreach (range(1, 25) as $index) {
        createDataStudent($index);
    }

    $tooHigh = $this->getJson(route('students.data', ['page' => 999]))->assertOk();
    expect($tooHigh->json('current_page'))->toBe(3);
    expect($tooHigh->json('students'))->toHaveCount(5);

    $tooLow = $this->getJson(route('students.data', ['page' => 0]))->assertOk();
    expect($tooLow->json('current_page'))->toBe(1);

    $notNumeric = $this->getJson(route('students.data', ['page' => 'abc']))->assertOk();
    expect($notNumeric->json('current_page'))->toBe(1);
});

it('returns only the student fields needed by the table', function () {
    createDataStudent(1);

    $response = $this->getJson(route('students.data'))->assertOk();

    expect(array_keys($response->json('students.0')))->toBe([
        'id',
        'name',
        'email',
        'phone',
    ]);
});

it('provides per-page metadata so the client can number rows sequentially', function () {
    foreach (range(1, 25) as $index) {
        createDataStudent($index);
    }

    $pageTwo = $this->getJson(route('students.data', ['page' => 2]))->assertOk();

    // S.N. on this page starts at (2 - 1) * 10 + 1 = 11 while the
    // underlying database IDs are preserved for View/Edit/Delete links.
    expect($pageTwo->json('per_page'))->toBe(10);
    expect($pageTwo->json('total'))->toBe(25);
    expect($pageTwo->json('current_page'))->toBe(2);
    expect($pageTwo->json('students.0.id'))->toBe(11);
});

it('shows the S.N. heading instead of a database ID column', function () {
    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('<th scope="col">S.N.</th>', false)
        ->assertDontSee('<th scope="col">ID</th>', false);
});

it('deletes via JSON for fetch clients and clamps an emptied last page', function () {
    foreach (range(1, 21) as $index) {
        createDataStudent($index);
    }

    $lastStudent = Student::query()->latest('id')->first();

    $this->deleteJson(route('students.destroy', $lastStudent->id))
        ->assertOk()
        ->assertJsonPath('message', 'Student deleted successfully.');

    expect(Student::query()->find($lastStudent->id))->toBeNull();

    // Asking for the now-emptied page 3 clamps to page 2 so the refreshed
    // list never shows an empty page while records remain.
    $response = $this->getJson(route('students.data', ['page' => 3]))->assertOk();

    expect($response->json('current_page'))->toBe(2);
    expect($response->json('last_page'))->toBe(2);
    expect($response->json('students'))->toHaveCount(10);
    expect($response->json('total'))->toBe(20);
});

it('blocks guests from the student data endpoint', function () {
    auth()->logout();

    $this->getJson(route('students.data'))->assertUnauthorized();
});
