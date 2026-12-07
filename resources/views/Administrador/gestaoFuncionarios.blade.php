
@extends('layouts.app')

@section('title', 'Gestão de Funcionários - Tria')
@section('body-class', 'bg-[#E6F4F8] font-sans antialiased min-h-screen')
@section('main-class', 'max-w-7xl mx-auto w-full p-8')
@section('body-attributes', 'x-data="{ mostrarFormulario: ' . ($errors->any() ? 'true' : 'false') . ' }"')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <h2 class="text-2xl font-bold text-[#1A2E35]">Gestão de Funcionários</h2>

        <a href="{{ route('registros-chamadas.index') }}"
            class="bg-[#00C1DE] text-white px-6 py-3 rounded-full font-bold text-sm hover:bg-[#00A9C4] transition shadow-sm">
            Registros de Chamadas
        </a>
    </div>

    <form action="{{ route('admin') }}" method="GET"
        class="bg-white rounded-2xl p-4 md:p-5 shadow-sm mb-6 flex flex-col sm:flex-row sm:items-end gap-3">
        <div class="flex flex-col gap-1 w-full sm:max-w-xs">
            <label for="filtro-perfil" class="text-xs md:text-sm font-semibold text-[#1A2E35]">Filtrar por cargo</label>
            <select id="filtro-perfil" name="perfil" onchange="this.form.submit()"
                class="w-full px-4 py-2.5 bg-[#B9EBF2]/40 border border-transparent rounded-xl focus:outline-none text-sm text-[#09738A] font-semibold cursor-pointer">
                <option value="">Todos os cargos</option>
                @foreach ($perfis as $perfil)
                    <option value="{{ $perfil->value }}" @selected($perfilSelecionado === $perfil->value)>
                        {{ $perfil->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
            class="inline-flex items-center justify-center gap-2 bg-[#00C1DE] hover:bg-[#00A9C4] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-colors">
            <i class="fa-solid fa-filter text-xs"></i> Filtrar
        </button>

        @if ($perfilSelecionado)
            <a href="{{ route('admin') }}"
                class="text-sm font-semibold text-[#09738A] hover:text-[#00A9C4] transition-colors sm:pb-2.5">
                Limpar filtro
            </a>
        @endif
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <div class="bg-white rounded-3xl p-8 shadow-sm min-h-[500px]">
            <h3 class="text-xl font-bold text-[#1A2E35] mb-6">Funcionários cadastrados</h3>

            <div class="space-y-6">
                @foreach ($funcionarios as $funcionario)
                    @include('Administrador.partials.funcionario-item', ['funcionario' => $funcionario])
                @endforeach

                @if ($funcionarios->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-8">
                        {{ $perfilSelecionado ? 'Nenhum funcionário encontrado para este cargo.' : 'Nenhum funcionário cadastrado no momento.' }}
                    </p>
                @endif
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white rounded-3xl p-8 shadow-sm min-h-[500px]">
                <h3 class="text-xl font-bold text-[#1A2E35] mb-6">Funcionários desativados</h3>

                <div class="space-y-6">
                    @foreach ($funcionariosDesativados as $funcionario)
                        @include('Administrador.partials.funcionario-item', [
                            'funcionario' => $funcionario,
                            'desativado' => true,
                        ])
                    @endforeach

                    @if ($funcionariosDesativados->isEmpty())
                        <p class="text-gray-400 text-sm text-center py-8">
                            {{ $perfilSelecionado ? 'Nenhum funcionário desativado encontrado para este cargo.' : 'Nenhum funcionário desativado no momento.' }}
                        </p>
                    @endif
                </div>
            </div>

            <div x-show="!mostrarFormulario" @click="mostrarFormulario = true"
                class="bg-white rounded-3xl p-6 shadow-sm flex items-center gap-3 cursor-pointer hover:bg-gray-50 transition border border-transparent active:scale-[0.99]">
                <span class="text-2xl text-[#00C1DE] font-bold">+</span>
                <h3 class="text-lg font-bold text-[#1A2E35]">Cadastro de funcionário</h3>
            </div>

            <div x-show="mostrarFormulario" x-transition x-cloak
                class="bg-white rounded-3xl p-8 shadow-sm border border-[#00C1DE]">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-[#1A2E35] flex items-center gap-2">
                        <span class="text-[#00C1DE] text-2xl font-light">+</span> Cadastro de funcionário
                    </h3>
                    <button type="button" @click="mostrarFormulario = false"
                        class="text-gray-400 hover:text-gray-600 text-sm">Cancelar</button>
                </div>

                <form action="{{ route('funcionarios.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">Nome</label>
                        <input type="text" name="nome" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">E-mail</label>
                        <input type="email" name="email" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">CPF</label>
                        <input type="text" name="cpf" required maxlength="11" placeholder="Apenas os 11 números"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">Senha</label>
                        <input type="password" name="senha" required minlength="6"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">Telefone</label>
                        <input type="text" name="contato"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#1A2E35] mb-1">Perfil</label>
                        <select name="perfil" required
                            class="w-full px-4 py-2.5 bg-[#B9EBF2]/40 border border-transparent rounded-xl focus:outline-none text-sm text-[#09738A] font-semibold cursor-pointer">
                            <option value="Recepcionista">Recepcionista</option>
                            <option value="Médico">Médico</option>
                            <option value="Enfermeiro">Enfermeiro</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-[#00C1DE] text-white py-2.5 rounded-full font-bold text-sm hover:bg-[#00A9C4] transition shadow-sm">
                            Cadastrar funcionário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <footer class="bg-[#DCEBF0] text-[#5C727D] py-3 text-center text-xs">
        Painel Administrator - Sistema Tria &copy; {{ date('Y') }}
    </footer>
@endsection
