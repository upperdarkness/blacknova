<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShipAttackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'target_ship_id' => ['required', 'exists:ships,id'],
        ];
    }
}

