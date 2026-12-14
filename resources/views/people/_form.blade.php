{{--
    Reusable form fields partial shared by both the create and edit views.
    - old('field', default) preserves user input if validation fails,
      and falls back to the current $person value when editing.
    - @error('field') displays the validation message returned by the Form Request.
--}}
<div>
    <label for="name">Name</label><br>
    <input
        id="name"
        name="name"
        type="text"
        maxlength="100"
        required
        value="{{ old('name', $person->name ?? '') }}"
        placeholder="e.g. Jane Doe"
    >
    @error('name')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="age">Age</label><br>
    <input
        id="age"
        name="age"
        type="number"
        min="0"
        max="999"
        required
        value="{{ old('age', $person->age ?? '') }}"
        placeholder="e.g. 28"
    >
    @error('age')
        <p>{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="email">Email</label><br>
    <input
        id="email"
        name="email"
        type="email"
        maxlength="100"
        required
        value="{{ old('email', $person->email ?? '') }}"
        placeholder="e.g. jane@example.com"
    >
    @error('email')
        <p>{{ $message }}</p>
    @enderror
</div>
