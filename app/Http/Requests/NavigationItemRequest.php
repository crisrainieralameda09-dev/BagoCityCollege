<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NavigationItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('Super Admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'label' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'type' => 'required|in:link,dropdown,section',
            'location' => 'required|in:top,main',
            'parent_id' => 'nullable|exists:navigation_items,id',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ];
    }
}
