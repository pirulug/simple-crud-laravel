<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Resource Controller handling all CRUD operations for Person.
 *
 * Each method maps to a standard RESTful route registered by Route::resource():
 * - index   (GET    /people)              -> List records (Read)
 * - create  (GET    /people/create)       -> Show creation form
 * - store   (POST   /people)              -> Persist new record (Create)
 * - show    (GET    /people/{person})     -> Show a single record (Read)
 * - edit    (GET    /people/{person}/edit)-> Show edit form
 * - update  (PUT    /people/{person})     -> Update existing record (Update)
 * - destroy (DELETE /people/{person})     -> Delete record (Delete)
 */
class PersonController extends Controller
{
    /**
     * READ (list): fetch paginated people from the database ordered by newest ID
     * first and pass them to the index view.
     */
    public function index(): View
    {
        // paginate(10) splits results into pages of 10 rows instead of loading the entire table.
        $people = Person::query()
            ->orderByDesc('id')
            ->paginate(10);

        return view('people.index', [
            'people' => $people,
        ]);
    }

    /**
     * CREATE (form): render the empty form to add a new person.
     */
    public function create(): View
    {
        return view('people.create');
    }

    /**
     * CREATE (persist): validate input via StorePersonRequest, insert the new row
     * using only validated fields, and redirect back to the index page.
     */
    public function store(StorePersonRequest $request): RedirectResponse
    {
        // Use $request->validated() instead of $request->all() for security:
        // only fields that passed validation are sent to the model.
        Person::create($request->validated());

        // Redirect using the Post/Redirect/Get (PRG) pattern with a session flash message.
        return redirect()
            ->route('people.index')
            ->with('status', 'Person created successfully.');
    }

    /**
     * READ (detail): display the full details of a single person.
     *
     * With implicit Route Model Binding, Laravel automatically queries the record
     * by the {person} route parameter and returns a 404 response if not found.
     */
    public function show(Person $person): View
    {
        return view('people.show', [
            'person' => $person,
        ]);
    }

    /**
     * UPDATE (form): display the edit form pre-filled with the person's current values.
     */
    public function edit(Person $person): View
    {
        return view('people.edit', [
            'person' => $person,
        ]);
    }

    /**
     * UPDATE (persist): validate the incoming data with UpdatePersonRequest,
     * update the record in the database, and redirect back to the index page.
     */
    public function update(UpdatePersonRequest $request, Person $person): RedirectResponse
    {
        // Update only validated attributes on the model resolved by Route Model Binding.
        $person->update($request->validated());

        return redirect()
            ->route('people.index')
            ->with('status', 'Person updated successfully.');
    }

    /**
     * DELETE: remove the record from the "person" table and redirect back to the index page.
     */
    public function destroy(Person $person): RedirectResponse
    {
        $person->delete();

        return redirect()
            ->route('people.index')
            ->with('status', 'Person deleted successfully.');
    }
}
