<?php

namespace App\Http\Controllers;

use App\Enums\Perfil;
use App\Http\Requests\StoreSolicitacaoContaRequest;
use App\Models\SolicitacaoConta;
use App\Services\SolicitacaoContaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SolicitacaoContaController extends Controller
{
    public function __construct(private readonly SolicitacaoContaService $solicitacaoContaService) {}

    public function create(): View
    {
        return view('login.criar-conta', [
            'perfis' => Perfil::cases(),
        ]);
    }

    public function store(StoreSolicitacaoContaRequest $request): RedirectResponse
    {
        $this->solicitacaoContaService->criar($request->validated());

        return redirect()
            ->route('login')
            ->with('status', 'Solicitação de conta enviada com sucesso! Aguarde a aprovação do administrador.');
    }

    public function index(): View
    {
        return view('Administrador.solicitacoes', [
            'solicitacoes' => $this->solicitacaoContaService->listarPendentes(),
        ]);
    }

    public function aprovar(SolicitacaoConta $solicitacao): RedirectResponse
    {
        try {
            $funcionario = $this->solicitacaoContaService->aprovar($solicitacao);
        } catch (ValidationException $excecao) {
            return back()->withErrors($excecao->errors());
        }

        return redirect()
            ->route('solicitacoes.index')
            ->with(
                'sucesso',
                'Solicitação aprovada! A conta de '.$funcionario->nome.
                ' foi criada e um link para definir a senha foi enviado para '.$funcionario->email.'.'
            );
    }

    public function recusar(SolicitacaoConta $solicitacao): RedirectResponse
    {
        try {
            $this->solicitacaoContaService->recusar($solicitacao);
        } catch (ValidationException $excecao) {
            return back()->withErrors($excecao->errors());
        }

        return redirect()
            ->route('solicitacoes.index')
            ->with('sucesso', 'Solicitação de '.$solicitacao->nome_completo.' recusada.');
    }
}
