<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a valid student submission is persisted through the resource route', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('students.store'), [
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
        'address' => 'Biratnagar',
        'date_of_birth' => '2000-12-22',
    ]);

    $response->assertRedirectToRoute('students.index');
    $student = Student::query()->where('email', 'asha@example.test')->firstOrFail();
    $this->assertModelExists($student);
    expect($student->date_of_birth->toDateString())->toBe('2000-12-22');
});

test('an invalid student submission returns validation errors without creating a record', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('students.store'), []);

    $response->assertSessionHasErrors(['name', 'email', 'phone']);
    $this->assertDatabaseCount('students', 0);
});

test('a student can retain their email while updating other fields', function () {
    $user = User::factory()->create();
    $student = Student::create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
    ]);

    $response = $this->actingAs($user)->put(route('students.update', $student), [
        'name' => 'Asha Karki',
        'email' => 'asha@example.test',
        'phone' => '9811111111',
    ]);

    $response->assertRedirectToRoute('students.show', $student);
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Asha Karki',
        'email' => 'asha@example.test',
    ]);
});

test("a student cannot be updated to another student's email", function () {
    $user = User::factory()->create();
    $student = Student::create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
    ]);
    Student::create([
        'name' => 'Bina Rai',
        'email' => 'bina@example.test',
        'phone' => '9822222222',
    ]);

    $response = $this->actingAs($user)->put(route('students.update', $student), [
        'name' => 'Asha Karki',
        'email' => 'bina@example.test',
        'phone' => '9811111111',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
    ]);
});

test('student details show a formatted birth date and calculated age', function () {
    $this->travelTo('2026-12-21 12:00:00');
    $user = User::factory()->create();
    $student = Student::create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
        'date_of_birth' => '2000-12-22',
    ]);

    $response = $this->actingAs($user)->get(route('students.show', $student));

    $response->assertSeeText('22 Dec 2000');
    $response->assertSeeText('Age: 25');
    $this->travelBack();
});

test('an unknown student route parameter returns not found', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('students.show', 9999));

    $response->assertNotFound();
});

test('a student can be deleted through the resource route', function () {
    $user = User::factory()->create();
    $student = Student::create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.test',
        'phone' => '9800000000',
    ]);

    $response = $this->actingAs($user)->delete(route('students.destroy', $student));

    $response->assertRedirectToRoute('students.index');
    $this->assertModelMissing($student);
});

test('a valid course submission stores values using the model casts', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('courses.store'), [
        'name' => 'Web Development',
        'description' => 'Laravel fundamentals',
        'duration' => '8',
        'fee' => '25.50',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ]);

    $response->assertRedirectToRoute('courses.index');
    $course = Course::query()->where('name', 'Web Development')->firstOrFail();
    $this->assertModelExists($course);
    expect($course->duration)->toBe(8);
    expect($course->fee)->toBe('25.50');
    expect($course->is_active)->toBeTrue();
});

test('an invalid course submission returns validation errors without creating a record', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('courses.store'), [
        'name' => 'Web Development',
        'duration' => 0,
        'fee' => -1,
        'difficulty' => 'Advanced',
        'is_active' => '1',
    ]);

    $response->assertSessionHasErrors(['duration', 'fee', 'difficulty']);
    $this->assertDatabaseCount('courses', 0);
});

test('a course can be updated through the resource route', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create([
        'name' => 'Web Development',
        'duration' => 8,
        'fee' => 25,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->put(route('courses.update', $course), [
        'name' => 'Advanced Web Development',
        'duration' => 10,
        'fee' => '35.75',
        'difficulty' => 'Hard',
        'is_active' => '1',
    ]);

    $response->assertRedirectToRoute('courses.show', $course);
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Web Development',
        'fee' => '35.75',
    ]);
});

test('a course can be deleted through the resource route', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create([
        'name' => 'Web Development',
        'duration' => 8,
        'fee' => 25,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->delete(route('courses.destroy', $course));

    $response->assertRedirectToRoute('courses.index');
    $this->assertModelMissing($course);
});

test('an unknown course route parameter returns not found', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('courses.show', 9999));

    $response->assertNotFound();
});
