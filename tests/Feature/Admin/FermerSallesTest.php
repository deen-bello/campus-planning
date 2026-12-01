<?php

use App\Models\FermerSalles;
use App\Models\User;

test('un administrateur peut fermer une salle', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->post(route('admin.fermer-salles.store'), [
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response->assertRedirect(route('admin.fermer-salles'));
    $this->assertDatabaseHas('fermer_salles', [
        'room' => 'Amphi A',
        'reason' => 'Travaux',
        'created_by' => $admin->id,
    ]);
});

test('un professeur ou un étudiant ne peut pas fermer une salle', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $response = $this->actingAs($user)->post(route('admin.fermer-salles.store'), [
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseCount('fermer_salles', 0);
})->with(['professor', 'student']);

test('un administrateur peut rouvrir une salle', function () {
    $admin = User::factory()->admin()->create();
    $closure = FermerSalles::query()->create([
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response = $this->actingAs($admin)->delete(route('admin.fermer-salles.destroy', $closure));

    $response->assertRedirect(route('admin.fermer-salles'));
    $this->assertDatabaseMissing('fermer_salles', ['id' => $closure->id]);
});

test('un professeur ou un étudiant ne peut pas rouvrir une salle', function (string $role) {
    $user = User::factory()->create(['role' => $role]);
    $closure = FermerSalles::query()->create([
        'room' => 'Amphi A',
        'reason' => 'Travaux',
    ]);

    $response = $this->actingAs($user)->delete(route('admin.fermer-salles.destroy', $closure));

    $response->assertForbidden();
    $this->assertDatabaseHas('fermer_salles', ['id' => $closure->id]);
})->with(['professor', 'student']);
