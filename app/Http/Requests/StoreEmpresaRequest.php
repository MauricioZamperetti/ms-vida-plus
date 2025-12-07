<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class StoreEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255|unique:empresas,nome',
            'cnpj' => 'required|string|unique:empresas,cnpj',
            'email' => 'required|email|unique:empresas,email',
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string',
            'profissional_ids' => 'nullable|array|exists:profissionais,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.string' => 'O nome deve ser um texto.',
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'nome.unique' => 'Este nome já está registrado.',
            'cnpj.required' => 'O CNPJ é obrigatório.',
            'cnpj.string' => 'O CNPJ deve ser um texto.',
            'cnpj.unique' => 'Este CNPJ já está registrado.',
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email deve ser um endereço válido.',
            'email.unique' => 'Este email já está registrado.',
            'telefone.string' => 'O telefone deve ser um texto.',
            'telefone.max' => 'O telefone não pode ter mais de 20 caracteres.',
            'endereco.string' => 'O endereço deve ser um texto.',
            'profissional_ids.array' => 'Os profissionais devem ser um array.',
            'profissional_ids.exists' => 'Um ou mais profissionais fornecidos não existem.',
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
