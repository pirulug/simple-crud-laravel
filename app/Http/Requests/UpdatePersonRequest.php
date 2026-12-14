<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request responsible for authorizing and validating data when UPDATING a person.
 *
 * Separating store and update validation into distinct classes allows each
 * operation to evolve independently without conditional logic.
 */
class UpdatePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to update this record.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a row in the "person" table.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // name VARCHAR(100) NOT NULL
            'name' => ['required', 'string', 'max:100'],

            // age INT(3) NOT NULL (integer up to 3 digits: 0 to 999)
            'age' => ['required', 'integer', 'min:0', 'max:999'],

            // email VARCHAR(100) NOT NULL
            'email' => ['required', 'email', 'max:100'],
        ];
    }
}
