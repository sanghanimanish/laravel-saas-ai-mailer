<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Main action authorized by middleware/route, user creates it matching own id implicitly.
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'tone' => ['nullable', 'string', 'max:50'],
            'length' => ['nullable', 'string', 'max:50'],
        ];
    }
}