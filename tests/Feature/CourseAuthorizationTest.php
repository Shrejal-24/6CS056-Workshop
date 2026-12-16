<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function courseFor(User $user, array $overrides = []): Course
{
    return $user->courses()->create(array_merge([
        'name' => 'Owned Course',
        'description' => 'A course owned by the user.',
        'duration' => 8,
        'fee' => '199.99',
        'difficulty' => 'Easy',
        'is_active' => true,
    ], $overrides));
}

function makeAdmin(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

it('shows regular users only their own courses', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    courseFor($userA, ['name' => 'Course A']);
    courseFor($userB, ['name' => 'Course B']);

    $this->actingAs($userA)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course A')
        ->assertDontSee('Course B');
});

it('shows administrators every course', function () {
    $owner = User::factory()->create();
    courseFor($owner, ['name' => 'Course A']);
    courseFor($owner, ['name' => 'Course B']);

    $this->actingAs(makeAdmin())
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Course A')
        ->assertSee('Course B');
});

it('assigns the authenticated user as the course owner', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('courses.store'), [
        'name' => 'Owner Test',
        'description' => 'Ownership test',
        'duration' => 6,
        'fee' => '100.00',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Owner Test',
        'user_id' => $user->id,
    ]);
});

it('ignores a user_id submitted by the browser', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();

    $this->actingAs($attacker)->post(route('courses.store'), [
        'name' => 'Spoofed Owner',
        'description' => 'Attempted ownership spoof',
        'duration' => 6,
        'fee' => '100.00',
        'difficulty' => 'Medium',
        'is_active' => '1',
        'user_id' => $owner->id,
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Spoofed Owner',
        'user_id' => $attacker->id,
    ]);
    $this->assertDatabaseMissing('courses', [
        'name' => 'Spoofed Owner',
        'user_id' => $owner->id,
    ]);
});

it('allows the owner to view, edit, update and delete their course', function () {
    $owner = User::factory()->create();
    $course = courseFor($owner);

    $this->actingAs($owner)->get(route('courses.show', $course))->assertOk();
    $this->actingAs($owner)->get(route('courses.edit', $course))->assertOk();
    $this->actingAs($owner)->put(route('courses.update', $course), [
        'name' => 'Updated By Owner',
        'description' => 'Updated',
        'duration' => 9,
        'fee' => '250.00',
        'difficulty' => 'Hard',
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated By Owner',
    ]);
});

it('denies another regular user access to a course', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = courseFor($owner);

    $this->actingAs($other)->get(route('courses.show', $course))
        ->assertForbidden()
        ->assertSee('403')
        ->assertSee('You are not allowed to access this resource.');

    $this->actingAs($other)->get(route('courses.edit', $course))->assertForbidden();

    $this->actingAs($other)->put(route('courses.update', $course), [
        'name' => 'Hijacked',
        'description' => 'Hijack',
        'duration' => 1,
        'fee' => '1.00',
        'difficulty' => 'Easy',
        'is_active' => '1',
    ])->assertForbidden();

    $this->actingAs($other)->delete(route('courses.destroy', $course))->assertForbidden();

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Owned Course',
        'user_id' => $owner->id,
    ]);
});

it('allows an administrator to manage any course', function () {
    $owner = User::factory()->create();
    $course = courseFor($owner, ['name' => 'Admin Managed']);

    $this->actingAs(makeAdmin())->get(route('courses.show', $course))->assertOk();
    $this->actingAs(makeAdmin())->get(route('courses.edit', $course))->assertOk();

    $this->actingAs(makeAdmin())->put(route('courses.update', $course), [
        'name' => 'Admin Updated',
        'description' => 'Updated by admin',
        'duration' => 4,
        'fee' => '50.00',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Admin Updated',
    ]);

    $this->actingAs(makeAdmin())->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('keeps students shared between authenticated users', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '0712345678',
        'address' => '1 Shared Street',
        'date_of_birth' => '2000-01-01',
    ]);

    $this->actingAs($userB)
        ->get(route('students.index'))
        ->assertOk();

    $this->actingAs($userB)
        ->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Shared Student']);

    $this->actingAs($userB)->get(route('students.show', $student))->assertOk();
    $this->actingAs($userB)->get(route('students.edit', $student))->assertOk();

    $this->actingAs($userB)->put(route('students.update', $student), [
        'name' => 'Shared Student Updated',
        'email' => 'shared@example.com',
        'phone' => '0712345678',
        'address' => '2 Shared Street',
        'date_of_birth' => '2000-01-01',
    ])->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Shared Student Updated',
    ]);

    $this->actingAs($userB)->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

it('prevents promotion to admin through mass assignment', function () {
    $user = User::factory()->create();

    $user->update(['role' => 'admin']);

    expect($user->fresh()->role)->toBe('user');
});
