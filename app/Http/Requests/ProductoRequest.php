<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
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
        $method = $this->method();
        $id = $this->route('producto');

        $rules = [
            'codigo' => ['required', 'string', 'max:16', 'unique:productos,codigo,' . $id],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'imagen' => [$method === 'POST' ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'codigo.required' => 'El codigo del producto es requerido',
            'codigo.unique' => 'Este codigo ya se encuentra registrado',
            'codigo.max' => 'El codigo no debe tener mas de 50 caracteres',

            'nombre.required' => 'El nombre del producto es requerido',
            'nombre.max' => 'El nombre del producto no debe tener mas de 255 caracteres',

            'precio.required' => 'El precio del producto es requerido',
            'precio.numeric' => 'El precio del producto deber ser un valor numerico',
            'precio.min' => 'El precio del producto no puede ser negativo',

            'descripcion.max' => 'La descripcion no debe tener mas de 1000 caracteres',

            'imagen.required' => 'El imagen del producto es requerido',
            'imagen.image' => 'El archivo debe ser una imagen',
            'imagen.mimes' => 'La imagen debe ser del tipo JPG, JPEG o PNG',
            'imagen.max' => 'La imagen no debe pesar las de 2MB',
        ];
    }
}
