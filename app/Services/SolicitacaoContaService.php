<?php

namespace App\Services;

use App\Models\SolicitacaoConta;

class SolicitacaoContaService
{
    /**
     * @param  array<string, mixed>  $dados
     */
    public function criar(array $dados): SolicitacaoConta
    {
        return SolicitacaoConta::create([
            'nome_completo' => $dados['nome_completo'],
            'cpf' => $dados['cpf'],
            'telefone' => $dados['telefone'],
            'email' => mb_strtolower($dados['email']),
            'cargo' => $dados['cargo'],
            'status' => SolicitacaoConta::STATUS_PENDENTE,
        ]);
    }
}
