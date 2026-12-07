
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registros de Chamadas</h2>

    <p>Histórico de chamadas e alterações de status dos pacientes.</p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Data e Hora</th>
                    <th>Paciente</th>
                    <th>Profissional Responsável</th>
                    <th>Ação</th>
                    <th>Status Anterior</th>
                    <th>Status Novo</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($registros as $registro)
                    <tr>
                        <td>{{ $registro->created_at?->format('d/m/Y H:i:s') ?? 'Não informado' }}</td>

                        <td>
                            {{ $registro->paciente?->nome_completo ?? 'Paciente não disponível' }}
                        </td>

                        <td>
                            {{ $registro->funcionario?->nome ?? 'Profissional não disponível' }}
                        </td>

                        <td>{{ $registro->acao }}</td>

                        <td>{{ $registro->status_anterior ?? '-' }}</td>

                        <td>{{ $registro->status_novo ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Nenhum registro de chamada encontrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $registros->links() }}
    </div>
</div>
@endsection
