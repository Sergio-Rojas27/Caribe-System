<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre'          => ['required', 'string', 'max:100'],
            'apellido'        => ['required', 'string', 'max:100'],
            'cedula'          => ['required', 'string', 'max:30', Rule::unique('users', 'cedula')->ignore($this->user()->id)],
            'telefono'        => ['required', 'string', 'max:50'],
            'modelo_vehiculo' => ['required', 'string', 'max:150'],
            'matricula'       => ['required', 'string', 'max:30'],
            'email'           => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }
}
