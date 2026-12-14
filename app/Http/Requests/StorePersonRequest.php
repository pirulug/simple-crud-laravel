<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request responsible for authorizing and validating data when CREATING a person.
 *
 * Extracting validation into a Form Request keeps the controller clean:
 * if any rule fails, Laravel automatically redirects back to the form
 * with the validation errors and the user's previous input.
 */
class StorePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Since this CRUD is public (no authentication), we return true.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules aligned with the "person" table constraints.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // name VARCHAR(100) NOT NULL -> required, string, max 100 characters.
            'name' => ['required', 'string', 'max:100'],

            // age INT(3) NOT NULL -> required, integer between 0 and 999 (up to 3 digits).
            'age' => ['required', 'integer', 'min:0', 'max:999'],

            // email VARCHAR(100) NOT NULL -> required, valid email format, max 100 characters.
            'email' => ['required', 'email', 'max:100'],
        ];
    }
}
