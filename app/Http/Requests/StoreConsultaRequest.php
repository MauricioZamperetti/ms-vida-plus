<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreConsultaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'required|integer|exists:pacientes,id',
            'profissional_id' => 'required|integer|exists:profissionais,id',
            'empresa_id' => 'required|integer|exists:empresas,id',
            'data_hora' => 'required|date_format:Y-m-d H:i:s|after:now',
            'valor' => 'required|numeric|min:0.01',
            'telemedicina' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.required' => 'O ID do paciente é obrigatório',
            'paciente_id.integer' => 'O ID do paciente deve ser um número inteiro',
            'paciente_id.exists' => 'O paciente selecionado não existe',

            'profissional_id.required' => 'O ID do profissional é obrigatório',
            'profissional_id.integer' => 'O ID do profissional deve ser um número inteiro',
            'profissional_id.exists' => 'O profissional selecionado não existe',

            'empresa_id.required' => 'O ID da empresa é obrigatório',
            'empresa_id.integer' => 'O ID da empresa deve ser um número inteiro',
            'empresa_id.exists' => 'A empresa selecionada não existe',

            'data_hora.required' => 'A data e hora da consulta são obrigatórias',
            'data_hora.date_format' => 'A data e hora devem estar no formato: Y-m-d H:i:s (ex: 2025-12-07 14:00:00)',
            'data_hora.after' => 'A data e hora da consulta devem ser no futuro',

            'valor.required' => 'O valor da consulta é obrigatório',
            'valor.numeric' => 'O valor da consulta deve ser um número',
            'valor.min' => 'O valor da consulta deve ser maior que 0',

            'telemedicina.boolean' => 'O campo telemedicina deve ser verdadeiro ou falso'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
