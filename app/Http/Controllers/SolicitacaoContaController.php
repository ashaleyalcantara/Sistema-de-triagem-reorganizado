<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSolicitacaoContaRequest;
use App\Services\SolicitacaoContaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SolicitacaoContaController extends Controller
{
    public function __construct(private readonly SolicitacaoContaService $solicitacaoContaService) {}

    public function create(): View
    {
        return view('login.criar-conta');
    }

    public function store(StoreSolicitacaoContaRequest $request): RedirectResponse
    {
        $this->solicitacaoContaService->criar($request->validated());

        return redirect()
            ->route('login')
            ->with('status', 'Solicitação de conta enviada com sucesso! Aguarde a aprovação do administrador.');
    }
}
