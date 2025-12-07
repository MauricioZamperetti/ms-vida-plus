<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class FilterExameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'sometimes|exists:pacientes,id',
            'empresa_id' => 'sometimes|exists:empresas,id',
            'exame_tipo_id' => 'sometimes|exists:exame_tipos,id',
            'data_inicio' => 'sometimes|date_format:Y-m-d H:i:s',
            'data_fim' => 'sometimes|date_format:Y-m-d H:i:s|after_or_equal:data_inicio',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.exists' => 'Paciente não encontrado.',
            'empresa_id.exists' => 'Empresa não encontrada.',
            'exame_tipo_id.exists' => 'Tipo de exame não encontrado.',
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
