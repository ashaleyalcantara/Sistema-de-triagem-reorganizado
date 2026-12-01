@extends('layouts.guest')

@section('title', 'Tria - Redefinir senha')
@section('body-class', 'bg-[#49c5e3] min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased font-sans')

@section('content')
    <div class="w-full max-w-md bg-white rounded-2xl p-6 md:p-8 shadow-xl">
        <div class="flex items-center gap-3 md:gap-4 mb-6">
            <div class="bg-[#00b4d8] text-white p-3 rounded-xl flex items-center justify-center text-lg md:text-xl shrink-0 w-12 h-12">
                <i class="fa-solid fa-key"></i>
            </div>
            <div>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 leading-tight">Redefinir senha</h2>
                <p class="text-xs md:text-sm text-[#00b4d8] mt-0.5">Informe o e-mail cadastrado na sua conta</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-5 bg-green-50 border border-green-100 text-green-700 text-xs px-3.5 py-3 rounded-xl flex items-start gap-2 font-medium">
                <i class="fa-solid fa-circle-check text-sm shrink-0 mt-0.5"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-100 text-red-600 text-xs px-3.5 py-3 rounded-xl flex items-start gap-2 font-medium">
                <i class="fa-solid fa-triangle-exclamation text-sm shrink-0 mt-0.5"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="email" class="text-xs md:text-sm font-semibold text-gray-700">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 md:py-3 text-sm outline-none focus:border-[#00b4d8] focus:ring-1 focus:ring-[#00b4d8] transition-all @error('email') border-red-400 @enderror">
            </div>

            <button type="submit"
                class="w-full bg-[#00b4d8] hover:bg-[#0096b4] text-white text-sm md:text-base font-semibold py-3 rounded-full transition-colors shadow-md shadow-cyan-100 active:scale-[0.98]">
                Enviar link de redefinição
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#00b4d8] hover:text-[#0096b4] transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Voltar para o login
            </a>
        </div>
    </div>
@endsection
