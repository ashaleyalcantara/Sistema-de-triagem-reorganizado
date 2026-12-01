@extends('layouts.app')

@section('title', 'Solicitações de Conta - Tria')
@section('body-class', 'bg-[#E6F4F8] font-sans antialiased min-h-screen')
@section('main-class', 'max-w-7xl mx-auto w-full p-8')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-[#1A2E35]">Solicitações de conta</h2>
        <p class="text-sm text-[#5C727D] mt-1">Analise os pedidos de acesso aguardando liberação do administrador.</p>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <h3 class="text-xl font-bold text-[#1A2E35] mb-6">Aguardando liberação</h3>

        <div class="space-y-6">
            @forelse ($solicitacoes as $solicitacao)
                <div class="flex flex-col gap-5 pb-6 border-b border-gray-100 last:border-0 last:pb-0 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center font-bold text-lg text-gray-700 uppercase shrink-0">
                            {{ mb_substr($solicitacao->nome_completo, 0, 1) }}
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">{{ $solicitacao->nome_completo }}</h4>
                            <p class="text-xs text-gray-400">{{ $solicitacao->email }}</p>
                            <div class="mt-1 space-y-0.5">
                                <p class="text-xs text-gray-500">CPF: {{ $solicitacao->cpf }}</p>
                                <p class="text-xs text-gray-500">
                                    <i class="fa-solid fa-phone text-[10px] mr-1"></i>{{ $solicitacao->telefone }}
                                </p>
                                <p class="text-xs text-[#09738A] font-semibold">
                                    Cargo/Função: {{ $solicitacao->cargo }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <form action="{{ route('solicitacoes.aprovar', $solicitacao) }}" method="POST"
                            onsubmit="return confirm('Deseja realmente aprovar esta solicitação de conta?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#2E9E5B] hover:bg-[#237A45] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                                <i class="fa-solid fa-check"></i> Aceitar
                            </button>
                        </form>

                        <form action="{{ route('solicitacoes.recusar', $solicitacao) }}" method="POST"
                            onsubmit="return confirm('Deseja realmente recusar esta solicitação de conta?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#E05353] hover:bg-[#C94242] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
                                <i class="fa-solid fa-xmark"></i> Recusar
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-400 text-sm text-center py-8">Nenhuma solicitação aguardando liberação no momento.</p>
            @endforelse
        </div>
    </div>
@endsection

@section('footer')
    <footer class="bg-[#DCEBF0] text-[#5C727D] py-3 text-center text-xs">
        Painel Administrator - Sistema Tria &copy; {{ date('Y') }}
    </footer>
@endsection
