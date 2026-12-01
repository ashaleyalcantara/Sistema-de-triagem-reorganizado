@php
    $desativado = $desativado ?? false;
@endphp

<div class="flex items-center justify-between pb-4 border-b border-gray-100">
    <div class="flex items-center gap-4">
        <div
            class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center font-bold text-lg text-gray-700 uppercase">
            {{ substr($funcionario->nome, 0, 1) }}
        </div>
        <div>
            <h4 class="font-bold text-gray-800 text-sm">{{ $funcionario->nome }}</h4>
            <p class="text-xs text-gray-400">{{ $funcionario->email }}</p>
            <p class="text-xs text-gray-500 mt-0.5">
                CPF: {{ $funcionario->cpf ?? 'Não informado' }}
            </p>
            <p class="text-xs text-[#09738A] mt-0.5">
                <i class="fa-solid fa-phone text-[10px]"></i>
                {{ $funcionario->contato ?? 'Sem contato' }}
            </p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <span
            class="bg-[#B9EBF2] text-[#09738A] text-xs font-semibold px-4 py-1 rounded-md capitalize mr-2">
            {{ $funcionario->perfil ?? 'Funcionário' }}
        </span>

        @if ($desativado)
            <form action="{{ route('funcionarios.restore', $funcionario->id) }}" method="POST"
                onsubmit="return confirm('Deseja realmente reativar este funcionário?')" class="inline">
                @csrf
                @method('PUT')
                <button type="submit" title="Reativar funcionário"
                    class="text-[#2E9E5B] hover:text-[#237A45] transition align-middle">
                    <i class="fa-solid fa-user-check text-lg"></i>
                </button>
            </form>
        @else
            <a href="{{ route('funcionarios.edit', $funcionario) }}"
                class="text-[#00C1DE] hover:text-[#00A9C4] transition">
                <i class="fa-regular fa-pen-to-square text-lg"></i>
            </a>

            <form action="{{ route('funcionarios.destroy', $funcionario) }}" method="POST"
                onsubmit="return confirm('Deseja realmente desativar este funcionário?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" title="Desativar funcionário"
                    class="text-[#E05353] hover:text-[#C94242] transition align-middle">
                    <i class="fa-solid fa-user-slash text-lg"></i>
                </button>
            </form>
        @endif
    </div>
</div>
