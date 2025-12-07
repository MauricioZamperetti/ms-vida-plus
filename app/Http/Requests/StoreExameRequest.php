<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreExameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'required|exists:pacientes,id',
            'empresa_id' => 'required|exists:empresas,id',
            'exame_tipo_id' => 'required|exists:exame_tipos,id',
            'data_hora' => 'required|date_format:Y-m-d H:i:s|after:now',
        ];
    }

    public function messages(): array
    {
        return [
            'paciente_id.required' => 'O paciente é obrigatório.',
            'paciente_id.exists' => 'Paciente não encontrado.',
            'empresa_id.required' => 'A empresa é obrigatória.',
            'empresa_id.exists' => 'Empresa não encontrada.',
            'exame_tipo_id.required' => 'O tipo de exame é obrigatório.',
            'exame_tipo_id.exists' => 'Tipo de exame não encontrado.',
            'data_hora.required' => 'A data e hora são obrigatórias.',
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
