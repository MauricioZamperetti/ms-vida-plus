<?php

namespace App\Http\Requests;

use App\Enums\Genero;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreProfissionalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:profissionais,email',
            'cpf' => 'required|string|unique:profissionais,cpf',
            'telefone' => 'required|string|max:20',
            'data_nascimento' => 'required|date',
            'genero' => 'required|string|in:' . implode(',', Genero::values()),
            'especializacao_ids' => 'nullable|array|exists:especializacoes,id',
            'empresa_ids' => 'nullable|array|exists:empresas,id',
            'password' => 'nullable|string|min:8', // Senha opcional, se não informada será gerada automaticamente
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser um endereço válido.',
            'email.unique' => 'Este email já está registrado.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.string' => 'O CPF deve ser um texto.',
            'cpf.unique' => 'Este CPF já está registrado.',
            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.string' => 'O telefone deve ser um texto.',
            'telefone.max' => 'O telefone não pode ter mais de 20 caracteres.',
            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.date' => 'A data de nascimento deve ser uma data válida.',
            'genero.required' => 'O gênero é obrigatório.',
            'genero.string' => 'O gênero deve ser um texto.',
            'genero.in' => 'O gênero deve ser um dos valores válidos.',
            'especializacao_ids.array' => 'As especializações devem ser um array.',
            'especializacao_ids.exists' => 'Uma ou mais especializações fornecidas não existem.',
            'empresa_ids.array' => 'As empresas devem ser um array.',
            'empresa_ids.exists' => 'Uma ou mais empresas fornecidas não existem.',
        ];
    }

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
