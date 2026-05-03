<?php

namespace App\Http\Requests\Note;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['string', 'nullable', 'max:500'],
            'tags' => ['array'],
            'category' => ['string', 'nullable'],
            'is_pinned' => ['boolean'],
            'is_favorite' => ['boolean'],
            'is_archived' => ['boolean'],
        ];
    }
}
