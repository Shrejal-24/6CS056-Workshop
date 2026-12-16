<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function validRegistration(array $overrides = []): array
{
    return array_merge([
        'name' => 'New User',
        'email' => 'new.user@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
    ], $overrides);
}

it('registers a new user and logs them in', function () {
    $response = $this->post(route('register.store'), validRegistration());

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHasNoErrors();

    $user = User::where('email', 'new.user@example.com')->first();

    expect($user)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

it('assigns the default user role on registration', function () {
    $this->post(route('register.store'), validRegistration());

    $user = User::where('email', 'new.user@example.com')->first();

    expect($user->role)->toBe('user');
});

it('never allows a visitor to register as an administrator', function () {
    $this->post(route('register.store'), validRegistration([
        'role' => 'admin',
    ]));

    $user = User::where('email', 'new.user@example.com')->first();

    expect($user->role)->toBe('user');
});

it('stores the password as a secure hash', function () {
    $this->post(route('register.store'), validRegistration());

    $user = User::where('email', 'new.user@example.com')->first();

    expect($user->password)->not->toBe('Password@123');
    expect(Hash::check('Password@123', $user->password))->toBeTrue();
});

it('rejects registration with a duplicate email', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register.store'), validRegistration([
        'email' => 'taken@example.com',
    ]))->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rejects registration with an invalid email', function () {
    $this->post(route('register.store'), validRegistration([
        'email' => 'not-an-email',
    ]))->assertSessionHasErrors('email');
});

it('rejects registration with a missing name', function () {
    $this->post(route('register.store'), validRegistration([
        'name' => '',
    ]))->assertSessionHasErrors('name');
});

it('rejects registration with a missing email', function () {
    $this->post(route('register.store'), validRegistration([
        'email' => '',
    ]))->assertSessionHasErrors('email');
});

it('rejects registration with a missing password', function () {
    $this->post(route('register.store'), validRegistration([
        'password' => '',
        'password_confirmation' => '',
    ]))->assertSessionHasErrors('password');
});

it('rejects registration when the passwords do not match', function () {
    $this->post(route('register.store'), validRegistration([
        'password_confirmation' => 'Different@123',
    ]))->assertSessionHasErrors('password');
});

it('logs a user in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => Hash::make('Password@123'),
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'login@example.com',
        'password' => 'Password@123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
});

it('regenerates the session after a successful login', function () {
    User::factory()->create([
        'email' => 'session@example.com',
        'password' => Hash::make('Password@123'),
    ]);

    $this->get(route('login'));
    $before = session()->getId();

    $this->post(route('login.store'), [
        'email' => 'session@example.com',
        'password' => 'Password@123',
    ]);

    expect(session()->getId())->not->toBe($before);
});

it('rejects an incorrect password with a generic message', function () {
    User::factory()->create([
        'email' => 'wrong@example.com',
        'password' => Hash::make('Password@123'),
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'wrong@example.com',
        'password' => 'WrongPassword',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors([
        'email' => 'These credentials do not match our records.',
    ]);
    $this->assertGuest();
});

it('does not reveal whether an email exists', function () {
    $unknown = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'nobody@example.com',
        'password' => 'Password@123',
    ]);

    User::factory()->create([
        'email' => 'known@example.com',
        'password' => Hash::make('Password@123'),
    ]);

    $known = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'known@example.com',
        'password' => 'WrongPassword',
    ]);

    $generic = 'These credentials do not match our records.';

    $unknown->assertSessionHasErrors(['email' => $generic]);
    $known->assertSessionHasErrors(['email' => $generic]);
});

it('logs the user out with a POST request', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('redirects guests from protected routes to the login page', function (string $route) {
    $this->get(route($route))->assertRedirect(route('login'));
})->with([
    'courses.index',
    'courses.create',
    'students.index',
    'students.create',
]);

it('blocks guests from other protected course and student endpoints', function () {
    $this->get(route('courses.search'))->assertRedirect(route('login'));
    $this->get(route('students.data'))->assertRedirect(route('login'));
    $this->get(route('courses.show', 1))->assertRedirect(route('login'));
    $this->get(route('courses.edit', 1))->assertRedirect(route('login'));
    $this->delete(route('courses.destroy', 1))->assertRedirect(route('login'));
    $this->get(route('students.show', 1))->assertRedirect(route('login'));
    $this->get(route('students.edit', 1))->assertRedirect(route('login'));
    $this->delete(route('students.destroy', 1))->assertRedirect(route('login'));
});

it('shows guest navigation on public pages', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Register')
        ->assertSee('Login');
});

it('shows authenticated navigation with a POST logout form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('Courses')
        ->assertSee('Students')
        ->assertSee('Logout')
        ->assertSee('method="POST"', false);
});
