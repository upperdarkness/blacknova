<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarketOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sector_id' => ['required', 'exists:sectors,id'],
            'commodity_id' => ['required', 'exists:commodities,id'],
            'type' => ['required', 'in:buy,sell'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'integer', 'min:1'],
        ];
    }
}

