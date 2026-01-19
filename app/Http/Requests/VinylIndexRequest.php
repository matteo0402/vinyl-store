<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VinylIndexRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'search' => 'nullable|string',

            'size' => 'nullable|in:7,10,12',
            'speed' => 'nullable|in:33,45,78',
            'condition' => 'nullable|string',

            'price_min' => 'nullable|numeric|min:0',
            'price_max' => 'nullable|numeric|min:0',

            'artist_id' => 'nullable|exists:artists,artist_id',
            'label_id' => 'nullable|exists:labels,label_id',
        ];
    }
}
