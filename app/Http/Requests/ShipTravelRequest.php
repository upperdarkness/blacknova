<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipTravelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sector_id' => ['required', 'exists:sectors,id'],
        ];
    }
}

