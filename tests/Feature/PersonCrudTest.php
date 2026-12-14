<?php

use App\Models\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;

// RefreshDatabase runs migrations against a clean database before each test.
uses(RefreshDatabase::class);

test('it lists registered people', function () {
    $person = Person::factory()->create([
        'name' => 'Jane Doe',
        'age' => 28,
        'email' => 'jane@example.com',
    ]);

    $this->get(route('people.index'))
        ->assertSuccessful()
        ->assertSee($person->name)
        ->assertSee((string) $person->age)
        ->assertSee($person->email);
});

test('it shows the create person form', function () {
    $this->get(route('people.create'))
        ->assertSuccessful()
        ->assertSee('Create Person');
});

test('it creates a person with valid data', function () {
    $payload = [
        'name' => 'John Smith',
        'age' => 35,
        'email' => 'john@example.com',
    ];

    $this->post(route('people.store'), $payload)
        ->assertRedirect(route('people.index'))
        ->assertSessionHas('status', 'Person created successfully.');

    // Verify that the row was inserted into the "person" table.
    $this->assertDatabaseHas('person', $payload);
});

test('it rejects invalid person data on store', function (array $payload, string $invalidField) {
    $this->from(route('people.create'))
        ->post(route('people.store'), $payload)
        ->assertRedirect(route('people.create'))
        ->assertSessionHasErrors($invalidField);

    $this->assertDatabaseCount('person', 0);
})->with([
    'empty name' => [
        ['name' => '', 'age' => 25, 'email' => 'test@example.com'],
        'name',
    ],
    'name longer than 100 characters' => [
        ['name' => str_repeat('a', 101), 'age' => 25, 'email' => 'test@example.com'],
        'name',
    ],
    'negative age' => [
        ['name' => 'Alex', 'age' => -1, 'email' => 'alex@example.com'],
        'age',
    ],
    'age greater than 3 digits' => [
        ['name' => 'Alex', 'age' => 1000, 'email' => 'alex@example.com'],
        'age',
    ],
    'invalid email format' => [
        ['name' => 'Alex', 'age' => 30, 'email' => 'not-an-email'],
        'email',
    ],
]);

test('it displays a single person', function () {
    $person = Person::factory()->create([
        'name' => 'Mary Johnson',
        'age' => 42,
        'email' => 'mary@example.com',
    ]);

    $this->get(route('people.show', $person))
        ->assertSuccessful()
        ->assertSee('Mary Johnson')
        ->assertSee('42')
        ->assertSee('mary@example.com');
});

test('it shows the edit form with current values', function () {
    $person = Person::factory()->create([
        'name' => 'George Brown',
        'age' => 50,
        'email' => 'george@example.com',
    ]);

    $this->get(route('people.edit', $person))
        ->assertSuccessful()
        ->assertSee('George Brown')
        ->assertSee('george@example.com');
});

test('it updates an existing person', function () {
    $person = Person::factory()->create([
        'name' => 'Emily Davis',
        'age' => 22,
        'email' => 'emily@example.com',
    ]);

    $updated = [
        'name' => 'Emily Davis Clark',
        'age' => 23,
        'email' => 'emily.clark@example.com',
    ];

    $this->put(route('people.update', $person), $updated)
        ->assertRedirect(route('people.index'))
        ->assertSessionHas('status', 'Person updated successfully.');

    $this->assertDatabaseHas('person', [
        'id' => $person->id,
        ...$updated,
    ]);
});

test('it deletes an existing person', function () {
    $person = Person::factory()->create();

    $this->delete(route('people.destroy', $person))
        ->assertRedirect(route('people.index'))
        ->assertSessionHas('status', 'Person deleted successfully.');

    $this->assertDatabaseMissing('person', [
        'id' => $person->id,
    ]);
});

test('it returns 404 when the person does not exist', function () {
    $this->get('/people/99999')
        ->assertNotFound();
});
