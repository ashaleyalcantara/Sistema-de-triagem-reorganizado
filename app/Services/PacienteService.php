<?php

namespace App\Services;

use App\Enums\StatusTriagem;
use App\Models\Paciente;
use App\Models\RegistroChamada;
use App\Models\Triagem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PacienteService
{
    /**
     * @return Collection<int, Triagem>
     */
    public function fila(?string $busca = null): Collection
    {
        $query = Triagem::with('paciente')
            ->where('status', StatusTriagem::Aguardando->value);

        if ($busca) {
            $query->whereHas('paciente', function ($q) use ($busca) {
                $q->where('nome_completo', 'like', "%{$busca}%")
                    ->orWhere('cpf', 'like', "%{$busca}%");
            });
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    /**
     * @return Collection<int, Paciente>
     */
    public function buscar(?string $termo = null): Collection
    {
        if (! $termo) {
            return collect();
        }

        return Paciente::where('nome_completo', 'like', "%{$termo}%")
            ->orWhere('cpf', 'like', "%{$termo}%")
            ->limit(5)
            ->get();
    }

    public function adicionarNaFila(int $pacienteId): bool
    {
        $jaNaFila = Triagem::where('paciente_id', $pacienteId)
            ->where('status', StatusTriagem::Aguardando->value)
            ->exists();

        if ($jaNaFila) {
            return false;
        }

        DB::transaction(function () use ($pacienteId) {
            $statusNovo = StatusTriagem::Aguardando->value;

            $triagem = Triagem::create([
                'paciente_id' => $pacienteId,
                'status' => $statusNovo,
            ]);

            RegistroChamada::create([
                'triagem_id' => $triagem->id,
                'paciente_id' => $pacienteId,
                'funcionario_id' => auth()->id(),
                'acao' => 'Adição de paciente à fila',
                'status_anterior' => null,
                'status_novo' => $statusNovo,
            ]);
        });

        return true;
    }

    /**
     * @param array<string, mixed> $dados
     */
    public function cadastrar(array $dados): Paciente
    {
        return DB::transaction(function () use ($dados) {
            $paciente = Paciente::create($dados);

            $statusNovo = StatusTriagem::Aguardando->value;

            $triagem = Triagem::create([
                'paciente_id' => $paciente->id,
                'status' => $statusNovo,
            ]);

            RegistroChamada::create([
                'triagem_id' => $triagem->id,
                'paciente_id' => $paciente->id,
                'funcionario_id' => auth()->id(),
                'acao' => 'Cadastro de paciente na fila',
                'status_anterior' => null,
                'status_novo' => $statusNovo,
            ]);

            return $paciente;
        });
    }

    public function removerDaFila(Triagem $triagem): void
    {
        DB::transaction(function () use ($triagem) {
            $statusAnterior = $triagem->status;
            $statusNovo = StatusTriagem::Removido->value;

            $triagem->update([
                'status' => $statusNovo,
                'updated_at' => now(),
            ]);

            RegistroChamada::create([
                'triagem_id' => $triagem->id,
                'paciente_id' => $triagem->paciente_id,
                'funcionario_id' => auth()->id(),
                'acao' => 'Remoção de paciente da fila',
                'status_anterior' => $statusAnterior,
                'status_novo' => $statusNovo,
            ]);
        });
    }
}
