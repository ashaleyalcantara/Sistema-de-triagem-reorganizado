@extends('layouts.guest')

@section('title', 'Tria - Criar conta')
@section('body-class', 'bg-[#49c5e3] min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased font-sans')

@section('content')
    <div class="w-full max-w-2xl bg-white rounded-2xl p-6 md:p-8 shadow-xl">
        <div class="flex items-center gap-3 md:gap-4 mb-6">
            <div class="bg-[#00b4d8] text-white p-3 rounded-xl flex items-center justify-center text-lg md:text-xl shrink-0 w-12 h-12">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 leading-tight">Criar conta</h2>
                <p class="text-xs md:text-sm text-[#00b4d8] mt-0.5">Preencha seus dados para solicitar acesso ao sistema</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-100 text-red-600 text-xs px-3.5 py-3 rounded-xl flex items-start gap-2 font-medium">
                <i class="fa-solid fa-triangle-exclamation text-sm shrink-0 mt-0.5"></i>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contas.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="nome_completo" class="text-xs md:text-sm font-semibold text-gray-700">Nome completo</label>
                <input type="text" id="nome_completo" name="nome_completo" value="{{ old('nome_completo') }}" required autofocus
                    class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('nome_completo') border-red-400 @enderror">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="cpf" class="text-xs md:text-sm font-semibold text-gray-700">CPF</label>
                    <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required inputmode="numeric"
                        maxlength="14" placeholder="000.000.000-00"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('cpf') border-red-400 @enderror">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="telefone" class="text-xs md:text-sm font-semibold text-gray-700">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" required inputmode="tel"
                        maxlength="15" placeholder="(00) 00000-0000"
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('telefone') border-red-400 @enderror">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label for="email" class="text-xs md:text-sm font-semibold text-gray-700">E-mail de contato</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('email') border-red-400 @enderror">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="cargo" class="text-xs md:text-sm font-semibold text-gray-700">Cargo/Função</label>
                    <select id="cargo" name="cargo" required
                        class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm text-gray-700 outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('cargo') border-red-400 @enderror">
                        <option value="" disabled {{ old('cargo') ? '' : 'selected' }}>Selecione o cargo</option>
                        @foreach ($perfis as $perfil)
                            <option value="{{ $perfil->value }}" @selected(old('cargo') === $perfil->value)>
                                {{ $perfil->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-[#00b4d8] hover:bg-[#0096b4] text-white text-sm md:text-base font-semibold py-3 rounded-full transition-colors shadow-md shadow-cyan-100 mt-2 active:scale-[0.98]">
                Solicitar criação da conta
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#00b4d8] hover:text-[#0096b4] transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Voltar para o login
            </a>
        </div>
    </div>
@endsection
