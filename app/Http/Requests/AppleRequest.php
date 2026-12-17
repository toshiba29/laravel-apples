<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AppleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'grow_up' => 'required|datetime',
            'fall'    => 'required|datetime',
            'eat_percent' => 'nullable|numeric|min:0',
            'color'   => 'required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'color' => 'Color',
            'grow_up' => 'Grow Up',
            'fall' => 'Fall',
            'eat_percent' => 'Eat Percent',
        ];
    }
}
