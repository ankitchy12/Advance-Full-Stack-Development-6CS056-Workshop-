<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student index does not load student records on the page request', function () {
    Student::create([
        'name' => 'John Student',
        'email' => 'john@example.test',
        'phone' => '123456789',
    ]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertDontSee('John Student');
});

test('student data endpoint searches and paginates students', function () {
    foreach (range(1, 12) as $number) {
        Student::create([
            'name' => "Student {$number}",
            'email' => "student{$number}@example.test",
            'phone' => "555000{$number}",
        ]);
    }

    Student::create([
        'name' => 'John Special',
        'email' => 'john.special@example.test',
        'phone' => '777777777',
    ]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['name' => 'John Special']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(3, 'students');
});
