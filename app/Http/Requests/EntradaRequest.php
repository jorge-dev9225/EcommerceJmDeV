<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EntradaRequest extends FormRequest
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
            'titulo' => 'required|string|min:5|max:50',
            'tag' => 'required|string|min:3|max:20',
            'contenido' => 'required|string|min:5|max:250'
        ];
    }

    public function messages(){
        return [
            'titulo.required' => 'El titulo es requerido',
            'titulo.string' => 'El titulo debe ser un texto',
            'titulo.min' => 'El titulo debe tener al menos 5 caracteres',
            'titulo.max' => 'El titulo debe tener como maximo 50 caracteres',

            'tag.required' => 'El tag es requerido',
            'tag.string' => 'El tag debe ser un texto',
            'tag.min' => 'El tag debe tener al menos 3 caracteres',
            'tag.max' => 'El tag debe tener como maximo 20 caracteres',

            'contenido.required' => 'El contenido es requerido',
            'contenido.string' => 'El contenido debe ser un texto',
            'contenido.min' => 'El contenido debe tener al menos 5 caracteres',
            'contenido.max' => 'El contenido debe tener como maximo 250 caracteres'
        ];
    }
}
