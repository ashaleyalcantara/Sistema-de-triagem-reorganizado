<?php

namespace App\Http\Requests;

use App\Enums\Perfil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSolicitacaoContaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cpf' => preg_replace('/\D/', '', (string) $this->input('cpf')),
            'telefone' => preg_replace('/\D/', '', (string) $this->input('telefone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome_completo' => ['required', 'string', 'max:255'],
            'cpf' => [
                'required',
                'digits:11',
                Rule::unique('funcionarios', 'cpf'),
                Rule::unique('solicitacoes_contas', 'cpf'),
            ],
            'telefone' => ['required', 'digits_between:10,11'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('funcionarios', 'email'),
                Rule::unique('solicitacoes_contas', 'email'),
            ],
            'cargo' => ['required', Rule::in(Perfil::values())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome_completo.required' => 'O nome completo é obrigatório.',
            'nome_completo.max' => 'O nome completo deve ter no máximo 255 caracteres.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.digits' => 'O CPF deve conter exatamente 11 números.',
            'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.digits_between' => 'Informe um telefone com DDD, contendo 10 ou 11 números.',
            'email.required' => 'O e-mail de contato é obrigatório.',
            'email.email' => 'Insira um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado no sistema.',
            'cargo.required' => 'O cargo/função é obrigatório.',
            'cargo.in' => 'Selecione um cargo/função válido.',
        ];
    }
}
