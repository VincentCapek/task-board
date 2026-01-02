<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('tags', 'name')],
            'color' => ['required', 'string', 'max:20', 'regex:/^#?[0-9A-Fa-f]{6}$/'],
        ];
    }
}
