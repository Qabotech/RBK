<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBewertungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'sterne' => ['required', 'integer', 'between:1,5'],
            'halal_sterne' => ['required', 'integer', 'between:1,5'],
            'kommentar' => ['nullable', 'string', 'max:2000'],
            // Honeypot: real users leave this empty
            'website' => ['prohibited'],
        ];
    }
}
