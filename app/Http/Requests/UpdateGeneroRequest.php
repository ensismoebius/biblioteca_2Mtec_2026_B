<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validação para atualização de um gênero existente.
 */
class UpdateGeneroRequest extends FormRequest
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
            'GNRNOME' => [
                'required',
                'string',
                'min:3',
                'max:30',

                Rule::unique('GENEROS', 'GNRNOME')->ignore($this->route('genero'), 'GNRCODIGO'),
            ],
        ];
    }

    /**
     * Retorna as mensagens personalizadas de erro de validação.
     */
    public function messages(): array
    {
        return [
            'GNRNOME.required' => 'O campo :attribute é obrigatório.',
            'GNRNOME.string' => 'O campo :attribute deve ser um texto válido.',
            'GNRNOME.min' => 'O campo :attribute deve ter no mínimo :min caracteres.',
            'GNRNOME.max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'GNRNOME.unique' => 'Já existe um registro cadastrado com este :attribute.',
        ];
    }

    /**
     * Retorna os nomes amigáveis dos atributos para as mensagens de erro.
     */
    public function attributes(): array
    {
        return [
            'GNRNOME' => 'nome do gênero',
        ];
    }
}
