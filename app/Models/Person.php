<?php

namespace App\Models;

use Database\Factories\PersonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model representing a row in the "person" table.
 *
 * The #[Fillable] attribute (introduced in Laravel 13) defines the whitelist of
 * columns that can be mass-assigned via Person::create() or $person->update(),
 * protecting the application against Mass Assignment vulnerabilities.
 */
#[Fillable(['name', 'age', 'email'])]
class Person extends Model
{
    /** @use HasFactory<PersonFactory> */
    use HasFactory;

    /**
     * By convention, Eloquent looks for a plural table name ("people").
     * We explicitly set "person" to match the requested SQL schema.
     *
     * @var string
     */
    protected $table = 'person';

    /**
     * Disable automatic timestamps (created_at and updated_at)
     * because the "person" table only has id, name, age, and email.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Define automatic attribute type casting when reading/writing values.
     * This guarantees that "age" is always handled as an integer in PHP.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age' => 'integer',
        ];
    }
}
