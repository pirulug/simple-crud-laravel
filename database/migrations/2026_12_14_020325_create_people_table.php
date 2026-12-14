<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration responsible for creating the "person" table in the database.
 *
 * Migrations act as version control for your database schema, allowing you
 * to create and roll back tables reproducibly via `php artisan migrate`.
 */
return new class extends Migration
{
    /**
     * Run the migration: create the "person" table matching the requested SQL schema.
     */
    public function up(): void
    {
        // Use the singular table name "person" to match the exact SQL schema.
        Schema::create('person', function (Blueprint $table) {
            // Equivalent to: id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY
            $table->increments('id');

            // Equivalent to: name VARCHAR(100) NOT NULL
            $table->string('name', 100);

            // Equivalent to: age INT(3) NOT NULL
            // The 3-digit range (0 to 999) is also enforced in the Form Requests.
            $table->integer('age');

            // Equivalent to: email VARCHAR(100) NOT NULL
            $table->string('email', 100);

            // Note: we omit $table->timestamps() so the table keeps only the 4 columns
            // defined in the original SQL schema.
        });
    }

    /**
     * Reverse the migration: drop the "person" table if it exists.
     */
    public function down(): void
    {
        Schema::dropIfExists('person');
    }
};
