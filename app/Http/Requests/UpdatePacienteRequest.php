<?php

namespace App\Http\Requests;

use App\Enums\Genero;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePacienteRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $generos = implode(',', Genero::values());

        return [
            'nome' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:pacientes,email,' . $this->route('paciente'),
            'cpf' => 'sometimes|string|unique:pacientes,cpf,' . $this->route('paciente'),
            'telefone' => 'sometimes|string|max:20',
            'data_nascimento' => 'sometimes|date',
            'genero' => "sometimes|string|in:{$generos}",
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.max' => 'O campo nome não pode ter mais de 255 caracteres.',
            'email.email' => 'O campo email deve ser um email válido.',
            'email.unique' => 'Este email já está registrado.',
            'cpf.unique' => 'Este CPF já está registrado.',
            'telefone.max' => 'O campo telefone não pode ter mais de 20 caracteres.',
            'data_nascimento.date' => 'A data de nascimento deve ser uma data válida.',
            'genero.in' => 'O gênero deve ser M (Masculino), F (Feminino) ou O (Outro).',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Erro de validação',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
