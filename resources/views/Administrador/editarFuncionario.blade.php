
@extends('layouts.app')

@section('title', 'Editar Funcionário - Tria')
@section('body-class', 'bg-[#E6F4F8] font-sans antialiased min-h-screen')
@section('main-class', 'max-w-6xl mx-auto w-full p-8')

@section('content')
    <h2 class="text-2xl font-bold text-[#1A2E35] mb-6">Editar Funcionário</h2>

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <h3 class="text-xl font-bold text-[#1A2E35] mb-6">
            Dados cadastrais
        </h3>

        <form action="{{ route('funcionarios.update', $funcionario) }}" method="POST"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nome" class="block text-sm font-semibold text-[#1A2E35] mb-1">
                    Nome
                </label>
                <input type="text" id="nome" name="nome"
                    value="{{ old('nome', $funcionario->nome) }}" required
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">

                @error('nome')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-[#1A2E35] mb-1">
                    E-mail
                </label>
                <input type="email" id="email" name="email"
                    value="{{ old('email', $funcionario->email) }}" required
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">

                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cpf" class="block text-sm font-semibold text-[#1A2E35] mb-1">
                    CPF
                </label>
                <input type="text" id="cpf" name="cpf" maxlength="11"
                    value="{{ old('cpf', $funcionario->cpf) }}" required
                    placeholder="Apenas os 11 números"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">

                @error('cpf')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="telefone" class="block text-sm font-semibold text-[#1A2E35] mb-1">
                    Telefone
                </label>
                <input type="text" id="telefone" name="telefone"
                    value="{{ old('telefone', $funcionario->contato) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#00C1DE] text-sm">

                @error('telefone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="perfil" class="block text-sm font-semibold text-[#1A2E35] mb-1">
                    Perfil
                </label>
                <select id="perfil" name="perfil" required
                    class="w-full px-4 py-2.5 bg-[#B9EBF2]/40 border border-transparent rounded-xl focus:outline-none text-sm text-[#09738A] font-semibold cursor-pointer">

                    <option value="Recepcionista"
                        {{ old('perfil', $funcionario->perfil) == 'Recepcionista' ? 'selected' : '' }}>
                        Recepcionista
                    </option>

                    <option value="Enfermeiro"
                        {{ old('perfil', $funcionario->perfil) == 'Enfermeiro' ? 'selected' : '' }}>
                        Enfermeiro
                    </option>

                    <option value="Médico"
                        {{ old('perfil', $funcionario->perfil) == 'Médico' ? 'selected' : '' }}>
                        Médico
                    </option>
                </select>

                @error('perfil')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex flex-col sm:flex-row justify-end gap-3">
                <a href="{{ route('admin') }}"
                    class="px-8 py-2.5 border border-[#00C1DE] text-[#09738A] font-semibold rounded-full hover:bg-[#B9EBF2]/30 transition text-sm text-center">
                    Cancelar
                </a>

                <button type="submit"
                    class="px-8 py-2.5 bg-[#00C1DE] text-white font-bold rounded-full hover:bg-[#00A9C4] transition text-sm shadow-sm">
                    Salvar alterações
                </button>
            </div>
        </form>
    </div>
@endsection

@section('footer')
    <footer class="bg-[#DCEBF0] text-[#5C727D] py-3 text-center text-xs">
        Painel Administrator - Sistema Tria &copy; {{ date('Y') }}
    </footer>
@endsection