# CRUD Simple en Laravel (Guía para Principiantes)

**Idioma:** [English](README.md) | Español

Una aplicación **CRUD** (Crear, Leer, Actualizar y Eliminar) pensada para principiantes, construida con **Laravel 13** y **HTML puro (sin CSS)** para gestionar la tabla `person` en la base de datos. Cada archivo del proyecto incluye comentarios explicando qué hace cada parte y por qué existe.

## ¿Qué es un CRUD?

Casi todas las aplicaciones web realizan cuatro operaciones básicas sobre los datos almacenados:

- **Create (Crear)**: Insertar un nuevo registro en la base de datos.
- **Read (Leer)**: Listar todos los registros o ver el detalle de un registro específico.
- **Update (Actualizar)**: Editar un registro existente y guardar los cambios.
- **Delete (Eliminar)**: Borrar un registro de la base de datos.

## Esquema de la Base de Datos

Este proyecto gestiona una sola tabla llamada `person`:

```sql
CREATE TABLE person (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT(3) NOT NULL,
  email VARCHAR(100) NOT NULL
);
```

## Cómo Procesa Laravel una Petición (Flujo MVC)

Laravel sigue el patrón **MVC (Modelo-Vista-Controlador)**. Cuando visitas una página o envías un formulario, la petición sigue este recorrido:

```text
Navegador -> Ruta (routes/web.php)
          -> Form Request (valida los datos al crear/actualizar)
          -> Controlador (app/Http/Controllers/PersonController.php)
          -> Modelo (app/Models/Person.php <-> Base de Datos)
          -> Vista Blade (resources/views/people/*.blade.php)
          -> Respuesta HTML de vuelta al Navegador
```

## Recorrido Archivo por Archivo

### 1. Migración (`database/migrations/2026_12_14_020325_create_people_table.php`)

Las migraciones funcionan como un control de versiones para tu base de datos. En lugar de crear tablas manualmente en SQL, las defines en PHP y ejecutas `php artisan migrate`.

- `$table->increments('id')` crea la clave primaria autoincremental.
- `$table->string('name', 100)` y `$table->string('email', 100)` crean columnas `VARCHAR(100) NOT NULL`.
- `$table->integer('age')` crea la columna `INT NOT NULL`.

### 2. Modelo (`app/Models/Person.php`)

Un Modelo representa una tabla de la base de datos en PHP usando **Eloquent ORM**.

- `protected $table = 'person';` le indica a Eloquent que use el nombre singular `person` (por defecto buscaría `people`).
- `public $timestamps = false;` desactiva las columnas automáticas `created_at` y `updated_at` porque nuestra tabla SQL no las incluye.
- `#[Fillable(['name', 'age', 'email'])]` define qué columnas son seguras para asignación masiva (`Person::create(...)` y `$person->update(...)`).
- `casts()` asegura que `age` siempre se maneje como `integer` en PHP.

### 3. Rutas (`routes/web.php`)

Una sola línea registra las 7 rutas CRUD estándar:

```php
Route::resource('people', PersonController::class);
```

| Método HTTP | URL | Nombre de Ruta | Método del Controlador | Acción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/people` | `people.index` | `index()` | Listar todas las personas (paginado) |
| `GET` | `/people/create` | `people.create` | `create()` | Mostrar formulario vacío de creación |
| `POST` | `/people` | `people.store` | `store()` | Validar y guardar una nueva persona |
| `GET` | `/people/{person}` | `people.show` | `show()` | Mostrar el detalle de una persona |
| `GET` | `/people/{person}/edit` | `people.edit` | `edit()` | Mostrar formulario precargado para editar |
| `PUT` | `/people/{person}` | `people.update` | `update()` | Validar y actualizar la persona |
| `DELETE` | `/people/{person}` | `people.destroy` | `destroy()` | Eliminar la persona |

La URL raíz `/` también apunta a `PersonController@index` para que entres directamente al listado.

### 4. Validación (`app/Http/Requests/`)

`StorePersonRequest.php` y `UpdatePersonRequest.php` validan los datos enviados por el formulario antes de llegar al controlador:

- `name`: obligatorio, texto, máximo 100 caracteres.
- `age`: obligatorio, entero entre `0` y `999` (hasta 3 dígitos).
- `email`: obligatorio, formato de correo válido, máximo 100 caracteres.

Si falla alguna validación, Laravel redirige automáticamente al usuario de vuelta al formulario con los mensajes de error y los valores que escribió previamente.

### 5. Controlador (`app/Http/Controllers/PersonController.php`)

El controlador conecta las peticiones HTTP, el modelo `Person` y las vistas Blade:

- Usa **Route Model Binding** (`public function show(Person $person)`): Laravel busca automáticamente la persona por el ID de la URL y devuelve un error `404` si no existe.
- Usa `$request->validated()` en lugar de `$request->all()` para guardar únicamente los campos que pasaron la validación.
- Redirige tras `store`, `update` y `destroy` con un mensaje flash de un solo uso (`->with('status', '...')`).

### 6. Vistas (`resources/views/`)

Las vistas están hechas con **Blade** (el motor de plantillas de Laravel) usando **HTML puro sin CSS** (sin frameworks CSS, sin etiquetas `<style>` y sin paso de compilación):

- `resources/views/layouts/app.blade.php`: Plantilla base compartida, barra de navegación y mensajes flash.
- `resources/views/people/_form.blade.php`: Campos reutilizables compartidos por `create` y `edit`, usando `old()` para conservar lo escrito y `@error` para mostrar errores de validación.
- `resources/views/people/index.blade.php`: Tabla que lista las personas con paginación en HTML simple y botones de acción.
- `resources/views/people/create.blade.php`: Formulario que envía una petición `POST` a `people.store`.
- `resources/views/people/edit.blade.php`: Formulario que envía una petición `PUT` a `people.update`.
- `resources/views/people/show.blade.php`: Vista de detalle para una persona.

### 7. Factory, Seeder y Pruebas

- `database/factories/PersonFactory.php`: Genera datos ficticios de `Person` con Faker.
- `database/seeders/PersonSeeder.php`: Inserta 10 personas de ejemplo en la base de datos.
- `tests/Feature/PersonCrudTest.php`: Pruebas automatizadas con Pest que verifican cada operación del CRUD y las reglas de validación.

## Conceptos Clave de Laravel para Recordar

- **`@csrf`**: Obligatorio dentro de cada formulario Blade `POST`, `PUT` o `DELETE` para proteger contra ataques Cross-Site Request Forgery.
- **`@method('PUT')` y `@method('DELETE')`**: Los formularios HTML solo soportan `GET` y `POST`, por lo que estas directivas le indican a Laravel que trate la petición como `PUT` o `DELETE`.
- **Rutas nombradas (`route('people.index')`)**: Generan URLs a partir del nombre de la ruta en lugar de escribir rutas fijas, facilitando cambios futuros.

## Primeros Pasos

### Requisitos Previos

- PHP 8.2+
- Composer
- Una base de datos soportada por Laravel (SQLite, MySQL, PostgreSQL, etc.)

### Pasos de Instalación

1. **Instala las dependencias de PHP:**

```bash
composer install
```

2. **Crea tu archivo de entorno y genera la clave de la aplicación:**

```bash
cp .env.example .env
php artisan key:generate
```

3. **Configura tu base de datos** en `.env` (por ejemplo, `DB_CONNECTION=sqlite` o tus credenciales de MySQL).

4. **Ejecuta las migraciones** para crear la tabla `person`:

```bash
php artisan migrate
```

5. **(Opcional) Inserta 10 personas de ejemplo:**

```bash
php artisan db:seed --class=PersonSeeder
```

6. **Inicia el servidor local de desarrollo:**

```bash
php artisan serve
```

7. Abre `http://127.0.0.1:8000` (o `http://127.0.0.1:8000/people`) en tu navegador.

## Ejecutar las Pruebas Automatizadas

Este proyecto incluye pruebas de funcionalidad con Pest que cubren listado, creación, reglas de validación, detalle, edición, eliminación y manejo de 404. Ejecútalas con:

```bash
php artisan test --filter=PersonCrudTest
```
