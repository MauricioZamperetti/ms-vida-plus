<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReceitaRequest extends FormRequest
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
            'consulta_id' => 'required|exists:consultas,id',
            'texto' => 'required|string|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'consulta_id.required' => 'O ID da consulta é obrigatório.',
            'consulta_id.exists' => 'A consulta não existe.',
            'texto.required' => 'O texto da receita é obrigatório.',
            'texto.string' => 'O texto deve ser uma string.',
            'texto.min' => 'O texto deve ter pelo menos 10 caracteres.',
        ];
    }
}
