# Simple CRUD in Laravel (Beginner's Guide)

**Language:** English | [Español](README.es.md)

A beginner-friendly **CRUD** (Create, Read, Update, Delete) application built with **Laravel 13** and **plain vanilla HTML (no CSS)** to manage a `person` database table. Every file in the project includes inline comments explaining what each piece does and why it exists.

## What is CRUD?

Almost every web application performs four basic operations on stored data:

- **Create**: Insert a new record into the database.
- **Read**: List all records or view the details of a single record.
- **Update**: Edit an existing record and save the changes.
- **Delete**: Remove a record from the database.

## Database Schema

This project manages a single table named `person`:

```sql
CREATE TABLE person (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT(3) NOT NULL,
  email VARCHAR(100) NOT NULL
);
```

## How Laravel Handles a Request (MVC Flow)

Laravel follows the **MVC (Model-View-Controller)** pattern. When you visit a page or submit a form, the request flows through these steps:

```text
Browser -> Route (routes/web.php)
        -> Form Request (validates input on Create/Update)
        -> Controller (app/Http/Controllers/PersonController.php)
        -> Model (app/Models/Person.php <-> Database)
        -> Blade View (resources/views/people/*.blade.php)
        -> HTML Response back to Browser
```

## File-by-File Walkthrough

### 1. Migration (`database/migrations/2026_12_14_020325_create_people_table.php`)

Migrations are like version control for your database. Instead of creating tables manually in SQL, you define them in PHP and run `php artisan migrate`.

- `$table->increments('id')` creates the auto-incrementing primary key.
- `$table->string('name', 100)` and `$table->string('email', 100)` create `VARCHAR(100) NOT NULL` columns.
- `$table->integer('age')` creates the `INT NOT NULL` column.

### 2. Model (`app/Models/Person.php`)

A Model represents a database table in PHP using Laravel's **Eloquent ORM**.

- `protected $table = 'person';` tells Eloquent to use the singular table name `person` (by default it would look for `people`).
- `public $timestamps = false;` disables automatic `created_at` and `updated_at` columns because our SQL table does not have them.
- `#[Fillable(['name', 'age', 'email'])]` defines which columns are safe for mass assignment (`Person::create(...)` and `$person->update(...)`).
- `casts()` ensures `age` is always treated as an `integer` in PHP.

### 3. Routes (`routes/web.php`)

One single line registers all 7 standard CRUD routes:

```php
Route::resource('people', PersonController::class);
```

| HTTP Method | URL | Route Name | Controller Method | Action |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/people` | `people.index` | `index()` | List all people (paginated) |
| `GET` | `/people/create` | `people.create` | `create()` | Show empty creation form |
| `POST` | `/people` | `people.store` | `store()` | Validate and save a new person |
| `GET` | `/people/{person}` | `people.show` | `show()` | Show details of one person |
| `GET` | `/people/{person}/edit` | `people.edit` | `edit()` | Show pre-filled edit form |
| `PUT` | `/people/{person}` | `people.update` | `update()` | Validate and update the person |
| `DELETE` | `/people/{person}` | `people.destroy` | `destroy()` | Delete the person |

The root URL `/` also points to `PersonController@index` so you land directly on the list.

### 4. Validation (`app/Http/Requests/`)

`StorePersonRequest.php` and `UpdatePersonRequest.php` validate incoming form data before it ever reaches the controller:

- `name`: required, string, max 100 characters.
- `age`: required, integer, between `0` and `999` (up to 3 digits).
- `email`: required, valid email format, max 100 characters.

If validation fails, Laravel automatically redirects the user back to the form with the error messages and their previously typed values.

### 5. Controller (`app/Http/Controllers/PersonController.php`)

The controller connects HTTP requests, the `Person` model, and the Blade views:

- Uses **Route Model Binding** (`public function show(Person $person)`): Laravel automatically looks up the `Person` by ID from the URL and returns a `404` page if it does not exist.
- Uses `$request->validated()` instead of `$request->all()` so only validated fields are written to the database.
- Redirects after `store`, `update`, and `destroy` with a one-time session flash message (`->with('status', '...')`).

### 6. Views (`resources/views/`)

Views are built with **Blade** (Laravel's templating engine) using **plain vanilla HTML with no CSS** (no CSS framework, no `<style>` tags, and no build step needed):

- `resources/views/layouts/app.blade.php`: Shared page layout, navigation bar, and flash message display.
- `resources/views/people/_form.blade.php`: Reusable form inputs shared by `create` and `edit`, using `old()` to preserve input and `@error` to display validation errors.
- `resources/views/people/index.blade.php`: Table listing all people with vanilla pagination links and action buttons.
- `resources/views/people/create.blade.php`: Form that sends a `POST` request to `people.store`.
- `resources/views/people/edit.blade.php`: Form that sends a `PUT` request to `people.update`.
- `resources/views/people/show.blade.php`: Detail view for a single person.

### 7. Factory, Seeder & Tests

- `database/factories/PersonFactory.php`: Generates fake `Person` data with Faker.
- `database/seeders/PersonSeeder.php`: Inserts 10 sample people into the database.
- `tests/Feature/PersonCrudTest.php`: Automated Pest feature tests verifying every CRUD action and validation rule.

## Key Laravel Concepts to Remember

- **`@csrf`**: Required inside every `POST`, `PUT`, or `DELETE` Blade form to protect against Cross-Site Request Forgery attacks.
- **`@method('PUT')` and `@method('DELETE')`**: HTML forms only support `GET` and `POST`, so these Blade directives tell Laravel to treat the request as `PUT` or `DELETE`.
- **Named routes (`route('people.index')`)**: Generate URLs by route name instead of hardcoding paths, making future changes easier.

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- A database supported by Laravel (SQLite, MySQL, PostgreSQL, etc.)

### Installation Steps

1. **Install PHP dependencies:**

```bash
composer install
```

2. **Create your environment file and generate the app key:**

```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure your database** in `.env` (for example, `DB_CONNECTION=sqlite` or your MySQL credentials).

4. **Run the database migrations** to create the `person` table:

```bash
php artisan migrate
```

5. **(Optional) Seed 10 sample people:**

```bash
php artisan db:seed --class=PersonSeeder
```

6. **Start the local development server:**

```bash
php artisan serve
```

7. Open `http://127.0.0.1:8000` (or `http://127.0.0.1:8000/people`) in your browser.

## Running the Automated Tests

This project includes Pest feature tests covering listing, creating, validation rules, viewing, editing, deleting, and 404 handling. Run them with:

```bash
php artisan test --filter=PersonCrudTest
```
