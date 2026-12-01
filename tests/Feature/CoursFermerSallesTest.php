<?php

use App\Enums\Weekday;
use App\Models\Course;
use App\Models\FermerSalles;
use App\Models\Group;
use App\Models\User;

test('un professeur ne peut pas programmer un cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    FermerSalles::query()->create([
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Algorithmique',
        'room' => 'Amphi A',
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseCount('courses', 0);
});

test('un professeur ne peut pas déplacer un de ses cours dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $course = Course::factory()->for($professor, 'professor')->create([
        'room' => 'Amphi B',
    ]);

    FermerSalles::query()->create([
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response = $this->actingAs($professor)->put(route('courses.update', $course), [
        'title' => $course->title,
        'room' => 'Amphi A',
        'day_of_week' => $course->day_of_week->value,
        'starts_at' => $course->formattedStartTime(),
        'ends_at' => $course->formattedEndTime(),
        'group_id' => $course->group_id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'room' => 'Amphi B',
    ]);
});
