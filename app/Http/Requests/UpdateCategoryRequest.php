<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
    // app/Http/Requests/UpdateCategoryRequest.php

public function rules(): array
{
    // OBTENER EL MODELO Y EL ID DE FORMA SEGURA
    $category = $this->route('category');
    $categoryId = $category ? $category->id : null;

    return [
        'categoria_nombre' => [
            'nullable', 
            'max:255', 
            // Esto le dice a Laravel: "valida que 'categoria_nombre' sea único, pero ignora 
            // el registro que tiene este ID ($categoryId)".
            Rule::unique('categories', 'categoria_nombre')->ignore($categoryId)
        ],
        'categoria_descripcion' => ['nullable', 'string'],
        'categoria_calificacion' => ['nullable', 'numeric', 'min:0', 'max:5'],
        'categoria_estado' => ['nullable', 'boolean'],
    ];
}
}
