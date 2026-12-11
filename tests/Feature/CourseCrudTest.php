<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

function courseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel Basics',
        'description' => 'An introduction to Laravel.',
        'duration' => 8,
        'fee' => '199.99',
        'difficulty' => 'Easy',
        'is_active' => '1',
    ], $overrides);
}

it('shows the empty course list', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('No courses found.');
});

it('shows the create form with all fields', function () {
    $this->get(route('courses.create'))
        ->assertOk()
        ->assertSee('Create Course')
        ->assertSee('Duration (weeks)')
        ->assertSee('Difficulty')
        ->assertSee('Active Status');
});

it('creates an active course', function () {
    $response = $this->post(route('courses.store'), courseData());

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success', 'Course created successfully.');

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'duration' => 8,
        'fee' => '199.99',
        'difficulty' => 'Easy',
        'is_active' => 1,
    ]);
});

it('creates an inactive course when the checkbox is unchecked', function () {
    $this->post(route('courses.store'), courseData([
        'is_active' => '0',
    ]))->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'is_active' => 0,
    ]);
});

it('creates an inactive course when is_active is absent', function () {
    $data = courseData();
    unset($data['is_active']);

    $this->post(route('courses.store'), $data)
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'is_active' => 0,
    ]);
});

it('lists courses with active status', function () {
    $this->user->courses()->create(courseData());
    $this->user->courses()->create(courseData([
        'name' => 'Advanced Laravel',
        'difficulty' => 'Hard',
        'is_active' => false,
    ]));

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Laravel Basics')
        ->assertSee('Advanced Laravel')
        ->assertSee('Active')
        ->assertSee('Inactive');
});

it('shows a course', function () {
    $course = $this->user->courses()->create(courseData());

    $this->get(route('courses.show', $course->id))
        ->assertOk()
        ->assertSee('Laravel Basics')
        ->assertSee('An introduction to Laravel.')
        ->assertSee('8 weeks')
        ->assertSee('199.99')
        ->assertSee('Easy')
        ->assertSee('Active');
});

it('returns 404 for a missing course', function () {
    $this->get(route('courses.show', 999))->assertNotFound();
    $this->get(route('courses.edit', 999))->assertNotFound();
});

it('shows the edit form with existing values', function () {
    $course = $this->user->courses()->create(courseData());

    $this->get(route('courses.edit', $course->id))
        ->assertOk()
        ->assertSee('Laravel Basics')
        ->assertSee('An introduction to Laravel.')
        ->assertSee('199.99');
});

it('updates a course', function () {
    $course = $this->user->courses()->create(courseData());

    $response = $this->put(route('courses.update', $course->id), courseData([
        'name' => 'Advanced Laravel',
        'duration' => 12,
        'fee' => '299.50',
        'difficulty' => 'Hard',
        'is_active' => '0',
    ]));

    $response->assertRedirect(route('courses.show', $course->id));
    $response->assertSessionHas('success', 'Course updated successfully.');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Laravel',
        'duration' => 12,
        'fee' => '299.50',
        'difficulty' => 'Hard',
        'is_active' => 0,
    ]);
});

it('deletes a course', function () {
    $course = $this->user->courses()->create(courseData());

    $response = $this->delete(route('courses.destroy', $course->id));

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success', 'Course deleted successfully.');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('rejects empty required fields', function () {
    $this->post(route('courses.store'), [])
        ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
});

it('rejects an invalid difficulty', function () {
    $this->post(route('courses.store'), courseData([
        'difficulty' => 'Expert',
    ]))->assertSessionHasErrors('difficulty');
});

it('accepts all three difficulty options', function () {
    foreach (['Easy', 'Medium', 'Hard'] as $index => $difficulty) {
        $this->post(route('courses.store'), courseData([
            'name' => 'Course '.$difficulty,
            'difficulty' => $difficulty,
            'is_active' => '1',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'name' => 'Course '.$difficulty,
            'difficulty' => $difficulty,
        ]);
    }
});

it('rejects a duration less than one', function () {
    $this->post(route('courses.store'), courseData([
        'duration' => 0,
    ]))->assertSessionHasErrors('duration');
});

it('rejects a non-integer duration', function () {
    $this->post(route('courses.store'), courseData([
        'duration' => 'eight',
    ]))->assertSessionHasErrors('duration');
});

it('rejects a negative fee', function () {
    $this->post(route('courses.store'), courseData([
        'fee' => '-1',
    ]))->assertSessionHasErrors('fee');
});

it('rejects a non-numeric fee', function () {
    $this->post(route('courses.store'), courseData([
        'fee' => 'free',
    ]))->assertSessionHasErrors('fee');
});

it('allows an empty description', function () {
    $this->post(route('courses.store'), courseData([
        'description' => '',
    ]))->assertSessionHasNoErrors();

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'description' => null,
    ]);
});

it('retains old input after a validation failure', function () {
    $this->from(route('courses.create'))
        ->post(route('courses.store'), courseData([
            'name' => '',
            'duration' => 10,
            'difficulty' => 'Medium',
        ]))
        ->assertRedirect(route('courses.create'))
        ->assertSessionHasErrors('name');

    $this->get(route('courses.create'))
        ->assertSee('value="10"', false)
        ->assertSee('Medium');
});
