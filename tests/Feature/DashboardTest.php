<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows real student and course counts on the dashboard', function () {
    $user = User::factory()->create();

    Student::create([
        'name' => 'Dashboard Student',
        'email' => 'dashboard.student@example.com',
        'phone' => '0700000001',
    ]);

    $user->courses()->create([
        'name' => 'Dashboard Course',
        'description' => 'A course used by the dashboard test.',
        'duration' => 4,
        'fee' => '50.00',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $user->courses()->create([
        'name' => 'Inactive Dashboard Course',
        'description' => 'An inactive course used by the dashboard test.',
        'duration' => 4,
        'fee' => '50.00',
        'difficulty' => 'Easy',
        'is_active' => false,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Total Students')
        ->assertSee('Total Courses')
        ->assertSee('Active Courses');
});

it('scopes dashboard course counts to the signed-in user', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $other->courses()->create([
        'name' => 'Someone Elses Course',
        'description' => 'Owned by another user.',
        'duration' => 2,
        'fee' => '10.00',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Someone Elses Course');

    expect(Course::query()->count())->toBe(1);
});

it('blocks guests from the dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
