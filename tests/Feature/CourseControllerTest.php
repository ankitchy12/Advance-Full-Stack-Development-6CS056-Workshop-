<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('redirects guests away from courses and students', function () {
    $this->get(route('courses.index'))->assertRedirect('/login');
    $this->get(route('students.index'))->assertRedirect('/login');
});

test('does not list or allow another user to manage a course', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $course = $owner->courses()->create([
        'name' => 'Private Course',
        'description' => 'Owned by another user.',
        'duration' => 6,
        'fee' => 125.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($otherUser);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertDontSee('Private Course');

    $this->get(route('courses.show', $course))->assertForbidden();
    $this->get(route('courses.edit', $course))->assertForbidden();
    $this->put(route('courses.update', $course), [
        'name' => 'Changed by another user',
        'description' => 'Unauthorized change.',
        'duration' => 12,
        'fee' => 200.00,
        'difficulty' => 'Hard',
        'is_active' => true,
    ])->assertForbidden();
    $this->delete(route('courses.destroy', $course))->assertForbidden();

    $this->assertModelExists($course);
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Private Course',
        'user_id' => $owner->id,
    ]);
});

test('allows admins to manage courses owned by different users', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);
    $firstOwner = User::factory()->create();
    $secondOwner = User::factory()->create();
    $firstCourse = $firstOwner->courses()->create([
        'name' => 'First Owner Course',
        'description' => null,
        'duration' => 4,
        'fee' => 100.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
    $secondCourse = $secondOwner->courses()->create([
        'name' => 'Second Owner Course',
        'description' => null,
        'duration' => 8,
        'fee' => 150.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('First Owner Course')
        ->assertSee('Second Owner Course');
    $this->get(route('courses.show', $firstCourse))->assertOk();
    $this->get(route('courses.edit', $secondCourse))->assertOk();

    $this->put(route('courses.update', $firstCourse), [
        'name' => 'Updated by Admin',
        'description' => null,
        'duration' => 5,
        'fee' => 110.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ])->assertRedirect(route('courses.show', $firstCourse));

    $this->assertDatabaseHas('courses', [
        'id' => $firstCourse->id,
        'name' => 'Updated by Admin',
        'user_id' => $firstOwner->id,
    ]);

    $this->delete(route('courses.destroy', $secondCourse))
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', [
        'id' => $secondCourse->id,
    ]);
});

test('assigns the authenticated user as the course owner', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('courses.store'), [
            'name' => 'My Course',
            'description' => 'Created by the authenticated user.',
            'duration' => 10,
            'fee' => 250.00,
            'difficulty' => 'Hard',
            'is_active' => true,
        ])
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'My Course',
        'user_id' => $user->id,
    ]);
});

test('normal users can search only their own courses', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $owner->courses()->create([
        'name' => 'Laravel Search Course',
        'description' => null,
        'duration' => 6,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
    $otherUser->courses()->create([
        'name' => 'Laravel Private Course',
        'description' => null,
        'duration' => 6,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Search Course'])
        ->assertJsonMissing(['name' => 'Laravel Private Course']);
});

test('admins can search courses owned by every user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create();

    $owner->courses()->create([
        'name' => 'Laravel Admin Course',
        'description' => null,
        'duration' => 6,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Laravel Admin Course']);
});
