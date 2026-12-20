<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAdminUser(): User
{
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    return $admin;
}

function createSearchCourse(User $user, array $overrides = [])
{
    return $user->courses()->create(array_merge([
        'name' => 'Laravel Basics',
        'description' => 'An introduction to Laravel.',
        'duration' => 8,
        'fee' => '199.99',
        'difficulty' => 'Easy',
        'is_active' => true,
    ], $overrides));
}

it('searches only the authenticated user\'s courses', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    createSearchCourse($user, ['name' => 'Laravel Basics']);
    createSearchCourse($user, ['name' => 'PHP Fundamentals']);
    createSearchCourse($other, ['name' => 'Laravel Secrets']);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Basics')
        ->assertJsonMissing(['name' => 'Laravel Secrets']);
});

it('does not allow a regular user to search another user\'s courses', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    createSearchCourse($other, ['name' => 'Private Laravel Course']);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Private']))
        ->assertOk()
        ->assertExactJson([]);
});

it('lets an administrator search every course', function () {
    $owner = User::factory()->create();

    createSearchCourse($owner, ['name' => 'Laravel Basics']);
    createSearchCourse($owner, ['name' => 'Advanced Laravel']);
    createSearchCourse($owner, ['name' => 'JavaScript Essentials']);

    $this->actingAs(makeAdminUser())
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Laravel Basics'])
        ->assertJsonFragment(['name' => 'Advanced Laravel'])
        ->assertJsonMissing(['name' => 'JavaScript Essentials']);
});

it('returns all visible courses when the search term is empty', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    createSearchCourse($user, ['name' => 'Course A']);
    createSearchCourse($user, ['name' => 'Course B']);
    createSearchCourse($other, ['name' => 'Course C']);

    $this->actingAs($user)
        ->getJson(route('courses.search'))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Course A'])
        ->assertJsonFragment(['name' => 'Course B'])
        ->assertJsonMissing(['name' => 'Course C']);
});

it('returns an empty array when no course matches', function () {
    $user = User::factory()->create();

    createSearchCourse($user, ['name' => 'Laravel Basics']);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'does-not-exist']))
        ->assertOk()
        ->assertExactJson([]);
});

it('returns only the fields needed by the course table', function () {
    $user = User::factory()->create();

    createSearchCourse($user);

    $response = $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonStructure([
            '*' => ['id', 'name', 'duration', 'fee', 'difficulty', 'is_active'],
        ]);

    expect(array_keys($response->json('0')))->toBe([
        'id',
        'name',
        'duration',
        'fee',
        'difficulty',
        'is_active',
    ]);
});

it('blocks guests from the course search endpoint', function () {
    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertUnauthorized();
});
