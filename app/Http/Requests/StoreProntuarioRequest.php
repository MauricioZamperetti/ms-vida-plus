<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProntuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'required|exists:pacientes,id',
            'consulta_id' => 'nullable|exists:consultas,id',
            'profissional_id' => 'nullable|exists:profissionais,id', // Preenchido automaticamente para profissionais
            'queixa_principal' => 'nullable|string|max:5000',
            'historia_doenca_atual' => 'nullable|string|max:10000',
            'exame_fisico' => 'nullable|string|max:10000',
            'hipotese_diagnostica' => 'nullable|string|max:5000',
            'conduta' => 'nullable|string|max:10000',
            'observacoes' => 'nullable|string|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.required' => 'O paciente é obrigatório.',
            'paciente_id.exists' => 'Paciente não encontrado.',
            'consulta_id.exists' => 'Consulta não encontrada.',
            'profissional_id.exists' => 'Profissional não encontrado.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Erro de validação',
            'errors' => $validator->errors()
        ], 422));
    }
}
