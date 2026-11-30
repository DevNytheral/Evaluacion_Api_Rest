<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $productoId = $this->route('producto') ?? $this->route('id');

        return [
            'codigo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('productos', 'codigo')->ignore($productoId, 'id'),
            ],
            'nombre' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150',
            ],
            'descripcion' => [
                'nullable',
                'string',
            ],
            'precio' => [
                $isUpdate ? 'sometimes' : 'required',
                'numeric',
                'min:0',
            ],
            'stock' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'min:0',
            ],
            'estado' => [
                $isUpdate ? 'sometimes' : 'boolean',
                'boolean',
            ],
            'user_id' => [
                'nullable',
                'integer',
                'exists:usuarios,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El código del producto es obligatorio.',
            'codigo.string' => 'El código del producto debe ser texto.',
            'codigo.max' => 'El código del producto no puede exceder los 50 caracteres.',
            'codigo.unique' => 'El código del producto ya existe.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser texto.',
            'nombre.max' => 'El nombre del producto no puede exceder los 150 caracteres.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'precio.min' => 'El precio no puede ser negativo.',
            'stock.required' => 'El stock del producto es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'estado.boolean' => 'El estado debe ser verdadero o falso.',
            'user_id.exists' => 'El usuario asignado no existe.',
        ];
    }
}
