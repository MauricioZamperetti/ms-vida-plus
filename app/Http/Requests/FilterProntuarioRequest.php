<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class FilterProntuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'sometimes|exists:pacientes,id',
            'profissional_id' => 'sometimes|exists:profissionais,id',
            'consulta_id' => 'sometimes|exists:consultas,id',
            'data_inicio' => 'sometimes|date_format:Y-m-d H:i:s',
            'data_fim' => 'sometimes|date_format:Y-m-d H:i:s|after_or_equal:data_inicio',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.exists' => 'Paciente não encontrado.',
            'profissional_id.exists' => 'Profissional não encontrado.',
            'consulta_id.exists' => 'Consulta não encontrada.',
            'data_inicio.date_format' => 'A data de início deve estar no formato Y-m-d H:i:s.',
            'data_fim.date_format' => 'A data de fim deve estar no formato Y-m-d H:i:s.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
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
