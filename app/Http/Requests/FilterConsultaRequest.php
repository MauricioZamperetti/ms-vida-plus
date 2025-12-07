<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class FilterConsultaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'nullable|integer|exists:pacientes,id',
            'profissional_id' => 'nullable|integer|exists:profissionais,id',
            'empresa_id' => 'nullable|integer|exists:empresas,id',
            'data_inicio' => 'nullable|date|date_format:Y-m-d',
            'data_fim' => 'nullable|date|date_format:Y-m-d|after_or_equal:data_inicio',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.integer' => 'O ID do paciente deve ser um número inteiro.',
            'paciente_id.exists' => 'O paciente informado não existe.',

            'profissional_id.integer' => 'O ID do profissional deve ser um número inteiro.',
            'profissional_id.exists' => 'O profissional informado não existe.',

            'empresa_id.integer' => 'O ID da empresa deve ser um número inteiro.',
            'empresa_id.exists' => 'A empresa informada não existe.',

            'data_inicio.date' => 'A data de início deve ser uma data válida.',
            'data_inicio.date_format' => 'A data de início deve estar no formato YYYY-MM-DD.',

            'data_fim.date' => 'A data de fim deve ser uma data válida.',
            'data_fim.date_format' => 'A data de fim deve estar no formato YYYY-MM-DD.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Erro de validação nos filtros',
                'errors' => $validator->errors()
            ], 422)
        );
    }

    /**
     * Retorna apenas os filtros validados que foram preenchidos
     */
    public function filters(): array
    {
        return array_filter($this->validated(), fn($value) => !is_null($value));
    }
}
