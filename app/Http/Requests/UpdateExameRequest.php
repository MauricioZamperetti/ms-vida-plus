<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateExameRequest extends FormRequest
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
            'data_hora' => 'sometimes|date_format:Y-m-d H:i:s|after:now',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.exists' => 'Paciente não encontrado.',
            'empresa_id.exists' => 'Empresa não encontrada.',
            'exame_tipo_id.exists' => 'Tipo de exame não encontrado.',
            'data_hora.date_format' => 'A data e hora devem estar no formato Y-m-d H:i:s.',
            'data_hora.after' => 'A data e hora devem ser no futuro.',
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
