<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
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
        return [
            'book_name' => ['nullable', 'string', 'max:255', Rule::unique('books', 'book_name')->ignore($this->book)],
            'book_author_name' => ['nullable', 'string', 'max:255'],
            'book_price' => ['nullable', 'numeric', 'min:0'],
            'book_stock' => ['nullable', 'integer', 'min:0'],
            'book_status' => ['nullable', 'boolean']
        ];
    }
}
