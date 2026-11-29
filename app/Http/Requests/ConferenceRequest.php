<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
{
    /**
     * Access is already restricted by the auth middleware in routes.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating and updating a conference.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }
}