<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TradeRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ship_id' => ['nullable', 'exists:ships,id'],
            'origin_sector_id' => ['required', 'exists:sectors,id'],
            'destination_sector_id' => ['required', 'different:origin_sector_id', 'exists:sectors,id'],
            'commodity_id' => ['required', 'exists:commodities,id'],
            'batch_size' => ['required', 'integer', 'min:1'],
            'priority' => ['nullable', 'integer', 'between:1,5'],
            'auto_sell' => ['boolean'],
        ];
    }
}

