<?php

namespace App\Services;

use App\Enums\Perfil;
use App\Models\Funcionario;
use App\Models\SolicitacaoConta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SolicitacaoContaService
{
    public function __construct(
        private readonly FuncionarioService $funcionarioService,
        private readonly PasswordResetService $passwordResetService,
    ) {}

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

    /**
     * @return Collection<int, SolicitacaoConta>
     */
    public function listarPendentes(): Collection
    {
        return SolicitacaoConta::where('status', SolicitacaoConta::STATUS_PENDENTE)
            ->orderByDesc('created_at')
            ->get();
    }

    public function aprovar(SolicitacaoConta $solicitacao): Funcionario
    {
        $this->garantirPendente($solicitacao);

        $funcionario = DB::transaction(function () use ($solicitacao): Funcionario {
            $funcionarioExistente = Funcionario::withTrashed()
                ->where(function ($consulta) use ($solicitacao): void {
                    $consulta->where('email', $solicitacao->email)
                        ->orWhere('cpf', $solicitacao->cpf);
                })
                ->exists();

            if ($funcionarioExistente) {
                throw ValidationException::withMessages([
                    'solicitacao' => 'Já existe um funcionário cadastrado com este e-mail ou CPF.',
                ]);
            }

            $funcionario = $this->funcionarioService->criar([
                'nome' => $solicitacao->nome_completo,
                'email' => $solicitacao->email,
                'cpf' => $solicitacao->cpf,
                'senha' => Str::random(32),
                'perfil' => $this->perfilParaCargo($solicitacao->cargo),
                'contato' => $solicitacao->telefone,
            ]);

            $solicitacao->update(['status' => SolicitacaoConta::STATUS_APROVADA]);

            return $funcionario;
        });

        // A conta é criada com uma senha aleatória. O link permite que o
        // funcionário defina a própria senha antes do primeiro acesso.
        try {
            $this->passwordResetService->enviarLink($funcionario->email);
        } catch (\Throwable $excecao) {
            report($excecao);
        }

        return $funcionario;
    }

    public function recusar(SolicitacaoConta $solicitacao): void
    {
        $this->garantirPendente($solicitacao);

        $solicitacao->update(['status' => SolicitacaoConta::STATUS_RECUSADA]);
    }

    private function garantirPendente(SolicitacaoConta $solicitacao): void
    {
        if ($solicitacao->status !== SolicitacaoConta::STATUS_PENDENTE) {
            throw ValidationException::withMessages([
                'solicitacao' => 'Esta solicitação já foi analisada.',
            ]);
        }
    }

    private function perfilParaCargo(string $cargo): string
    {
        $cargoNormalizado = Str::ascii(mb_strtolower($cargo));

        return match (true) {
            str_contains($cargoNormalizado, 'admin') => Perfil::Administrador->value,
            str_contains($cargoNormalizado, 'medic') => Perfil::Medico->value,
            str_contains($cargoNormalizado, 'enferm') => Perfil::Enfermeiro->value,
            default => Perfil::Recepcionista->value,
        };
    }
}
