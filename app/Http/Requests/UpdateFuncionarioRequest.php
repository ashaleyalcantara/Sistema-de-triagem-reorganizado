<?php

namespace App\Http\Requests;

use App\Enums\Perfil;
use App\Models\Funcionario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFuncionarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        $funcionario = $this->route('funcionario');
        $funcionarioId = $funcionario instanceof Funcionario ? $funcionario->id : $funcionario;

        $rules = [
            'nome' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', 'size:11', 'unique:funcionarios,cpf,'.$funcionarioId],
            'email' => ['required', 'email', 'max:255', 'unique:funcionarios,email,'.$funcionarioId],
            'telefone' => ['nullable', 'string', 'max:20'],
            'foto_perfil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remover_foto' => ['nullable', 'boolean'],
        ];

        $usuario = auth()->user();
        $editandoProprioPerfil = $funcionario instanceof Funcionario && $usuario->is($funcionario);

        if ($usuario->isAdministrador() && ! $editandoProprioPerfil) {
            $rules['perfil'] = [
                'required',
                Rule::in([
                    Perfil::Recepcionista->value,
                    Perfil::Enfermeiro->value,
                    Perfil::Medico->value,
                ]),
            ];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.size' => 'O CPF deve conter exatamente 11 números.',
            'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Insira um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado! Tente outro.',
            'telefone.max' => 'O telefone não pode ter mais que 20 caracteres.',
            'perfil.required' => 'O perfil do funcionário é obrigatório.',
            'perfil.in' => 'Selecione um perfil válido.',
            'foto_perfil.image' => 'O arquivo enviado deve ser uma imagem.',
            'foto_perfil.mimes' => 'A foto deve ser do tipo jpeg, png, jpg ou webp.',
            'foto_perfil.max' => 'A foto não pode ter mais que 2 MB.',
        ];
    }
}
