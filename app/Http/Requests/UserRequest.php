<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserRequest extends FormRequest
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
        $id = $this->route('usuario') ?? Auth::id();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($id)//ignora el id para poder modificar el registro sin tener que volver a ingresar contraseña
            ],
        ];

        if($method === 'POST'){
            $rules['password'] = 'required|min:8|confirmed';
        } else if(in_array($method, ['PUT', 'PATCH'])){
            $rules['password'] = 'nullable|min:8|confirmed'; 
        };

        return $rules;
    }

    public function messages(){
        return [
            'name.required' => 'El Nombre es requerido',
            'name.string' => 'El Nombre debe ser una cadena de texto',
            'name.min' => 'El Nombre debe tener como minimo 4 caracteres',
            'name.max' => 'El Nombre no debe tener como maximo mas de 255 caracteres',

            'email.required' => 'El Email es requerido',
            'email.email' => 'Debe ingresar un email valido',
            'email.unique' => 'El email ya se encuentra registrado',

            'password.required' => 'El Password es requerido',
            'password.min' => 'El password debe tener al menos 8 caracteres',
        ];
    }
}
