<?php

namespace App\Services;

use App\Models\Funcionario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class PasswordResetService
{
    /**
     * Gera o token, armazena apenas o hash e envia o link para o e-mail cadastrado.
     */
    public function enviarLink(string $email): string
    {
        return Password::sendResetLink([
            'email' => mb_strtolower(trim($email)),
        ]);
    }

    /**
     * Valida o token recebido, atualiza a senha e invalida o token utilizado.
     *
     * @param  array<string, mixed>  $dados
     */
    public function redefinir(array $dados): string
    {
        return Password::reset($dados, function (Funcionario $funcionario, string $senha): void {
            $funcionario->forceFill([
                'senha' => Hash::make($senha),
            ])->save();
        });
    }

    public function mensagemDeErro(string $status): string
    {
        return match ($status) {
            Password::INVALID_TOKEN => 'O link de redefinição é inválido ou expirou. Solicite um novo link.',
            Password::INVALID_USER => 'Não encontramos um usuário com este e-mail.',
            Password::RESET_THROTTLED => 'Aguarde alguns instantes antes de solicitar um novo link.',
            default => 'Não foi possível redefinir a senha. Tente novamente.',
        };
    }
}
