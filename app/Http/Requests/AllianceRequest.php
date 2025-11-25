<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AllianceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'motto' => ['nullable', 'string', 'max:255'],
            'doctrine' => ['array'],
        ];
    }
}

