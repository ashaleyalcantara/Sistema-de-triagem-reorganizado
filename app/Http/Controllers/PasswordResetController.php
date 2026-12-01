<?php

namespace App\Http\Controllers;

use App\Http\Requests\RedefinirSenhaRequest;
use App\Http\Requests\SolicitarRedefinicaoSenhaRequest;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(private readonly PasswordResetService $passwordResetService) {}

    public function showRequestForm(): View
    {
        return view('login.forgot-password');
    }

    public function sendResetLink(SolicitarRedefinicaoSenhaRequest $request): RedirectResponse
    {
        $status = $this->passwordResetService->enviarLink($request->validated('email'));

        // A mesma resposta é exibida para e-mails cadastrados ou não,
        // evitando expor quais endereços existem no sistema.
        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER) {
            return back()->with(
                'status',
                'Se o e-mail informado estiver cadastrado, enviaremos um link para redefinir a senha. O link expira em 10 minutos.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $this->passwordResetService->mensagemDeErro($status)]);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('login.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(RedefinirSenhaRequest $request): RedirectResponse
    {
        $status = $this->passwordResetService->redefinir(
            $request->safe()->only('email', 'password', 'password_confirmation', 'token')
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Senha redefinida com sucesso! Faça login com a nova senha.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $this->passwordResetService->mensagemDeErro($status)]);
    }
}
