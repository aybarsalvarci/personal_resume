<?php

namespace App\Http\Requests\ProjectCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('project_category');
        return [
            'name' => [
                'required',
                'string',
                'max:30',
                Rule::unique('project_categories', 'name')->ignore($id)
            ],
            'slug' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('project_categories', 'slug')->ignore($id)
            ],
            'icon' => 'required|string|max:70',
            'order' => 'nullable|integer'
        ];
    }
}
