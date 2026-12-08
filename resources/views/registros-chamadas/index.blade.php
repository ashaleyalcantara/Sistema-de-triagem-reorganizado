@extends('layouts.app')

@section('title', 'Registros de Chamadas - Tria')
@section('body-class', 'bg-[#E6F4F8] font-sans antialiased min-h-screen')
@section('main-class', 'max-w-7xl mx-auto w-full p-8')

@section('content')
    <div class="mb-8">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-2">
            <div>
                <h2 class="text-2xl font-bold text-[#1A2E35]">
                    Registros de Chamadas
                </h2>

                <p class="text-sm text-[#5C727D] mt-1">
                    Histórico de chamadas e alterações de status dos pacientes.
                </p>
            </div>

            <a href="{{ route('funcionarios.index') }}"
                class="bg-[#00C1DE] text-white px-6 py-3 rounded-full font-bold text-sm hover:bg-[#00A9C4] transition shadow-sm">
                Voltar
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <h3 class="text-xl font-bold text-[#1A2E35]">
                Histórico de atendimentos
            </h3>

            <span class="text-sm text-[#5C727D]">
                {{ $registros->total() }} registro(s)
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-[#E6F4F8] text-[#1A2E35] text-xs uppercase tracking-wider">
                        <th class="px-5 py-4 rounded-l-xl font-bold">Data e Hora</th>
                        <th class="px-5 py-4 font-bold">Paciente</th>
                        <th class="px-5 py-4 font-bold">Profissional</th>
                        <th class="px-5 py-4 font-bold">Ação</th>
                        <th class="px-5 py-4 font-bold">Status Anterior</th>
                        <th class="px-5 py-4 rounded-r-xl font-bold">Status Novo</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($registros as $registro)
                        <tr class="hover:bg-[#F5FBFC] transition-colors">
                            <td class="px-5 py-5 text-sm text-[#5C727D] whitespace-nowrap">
                                {{ $registro->created_at?->format('d/m/Y') ?? 'Não informado' }}

                                <span class="block text-xs text-gray-400 mt-1">
                                    {{ $registro->created_at?->format('H:i:s') ?? '' }}
                                </span>
                            </td>

                            <td class="px-5 py-5 text-sm font-semibold text-[#1A2E35]">
                                {{ $registro->paciente?->nome_completo ?? 'Paciente não disponível' }}
                            </td>

                            <td class="px-5 py-5 text-sm text-[#5C727D]">
                                {{ $registro->funcionario?->nome ?? 'Profissional não disponível' }}
                            </td>

                            <td class="px-5 py-5">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-[#B9EBF2]/50 text-[#09738A]">
                                    {{ $registro->acao }}
                                </span>
                            </td>

                            <td class="px-5 py-5 text-sm text-[#5C727D]">
                                {{ $registro->status_anterior ?? '-' }}
                            </td>

                            <td class="px-5 py-5 text-sm font-semibold text-[#09738A]">
                                {{ $registro->status_novo ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="text-4xl text-[#B9EBF2]">📋</span>

                                    <p class="text-[#1A2E35] font-semibold">
                                        Nenhum registro encontrado
                                    </p>

                                    <p class="text-sm text-gray-400">
                                        Ainda não existem registros de chamadas no sistema.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registros->hasPages())
            <div class="mt-6 pt-5 border-t border-gray-100">
                {{ $registros->links() }}
            </div>
        @endif
    </div>
@endsection

@section('footer')
    <footer class="bg-[#DCEBF0] text-[#5C727D] py-3 text-center text-xs">
        Painel Administrator - Sistema Tria &copy; {{ date('Y') }}
    </footer>
@endsection
