<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Seeder;

/**
 * Seeder to insert sample records into the "person" table.
 *
 * Run it manually with: `php artisan db:seed --class=PersonSeeder`
 */
class PersonSeeder extends Seeder
{
    /**
     * Create 10 fake people using PersonFactory.
     */
    public function run(): void
    {
        Person::factory()->count(10)->create();
    }
}
