<?php

namespace App\Http\Controllers;

use App\Enums\Perfil;
use App\Http\Requests\StoreFuncionarioRequest;
use App\Http\Requests\UpdateFuncionarioRequest;
use App\Models\Funcionario;
use App\Services\FuncionarioService;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    public function __construct(private readonly FuncionarioService $funcionarioService) {}

    public function perfil()
    {
        $funcionario = auth()->user();

        return view('funcionarios.perfil', compact('funcionario'));
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Funcionario::class);

        $perfilSelecionado = $request->query('perfil');
        $perfilSelecionado = is_string($perfilSelecionado) && in_array($perfilSelecionado, Perfil::values(), true)
            ? $perfilSelecionado
            : null;

        $funcionarios = $this->funcionarioService->listar($perfilSelecionado);
        $funcionariosDesativados = $this->funcionarioService->listarDesativados($perfilSelecionado);

        return view('Administrador.gestaoFuncionarios', [
            'funcionarios' => $funcionarios,
            'funcionariosDesativados' => $funcionariosDesativados,
            'perfis' => Perfil::cases(),
            'perfilSelecionado' => $perfilSelecionado,
        ]);
    }

    public function store(StoreFuncionarioRequest $request)
    {
        $this->authorize('create', Funcionario::class);

        $this->funcionarioService->criar($request->validated());

        return redirect('/gestaoFuncionarios')->with('sucesso', 'Funcionário cadastrado com sucesso!');
    }

    public function edit(Funcionario $funcionario)
    {
        $this->authorize('edit', $funcionario);

        $editandoProprioPerfil = auth()->user()->is($funcionario);

        if (auth()->user()->isAdministrador() && ! $editandoProprioPerfil) {
            return view('Administrador.editarFuncionario', compact('funcionario'));
        }

        return view('funcionarios.editar', compact('funcionario'));
    }

    public function update(UpdateFuncionarioRequest $request, Funcionario $funcionario)
    {
        $this->authorize('update', $funcionario);

        $editandoProprioPerfil = auth()->user()->is($funcionario);
        $administrador = auth()->user()->isAdministrador();

        $this->funcionarioService->atualizar($funcionario, $request->validated());

        if ($administrador && ! $editandoProprioPerfil) {
            return redirect()->route('admin')
                ->with('sucesso', 'Funcionário atualizado com sucesso!');
        }

        return redirect()->route('funcionarios.perfil')
            ->with('success', 'Seu perfil foi atualizado com sucesso!');
    }

    public function destroy(Funcionario $funcionario)
    {
        $this->authorize('delete', $funcionario);

        $this->funcionarioService->excluir($funcionario);

        return redirect('/gestaoFuncionarios')
            ->with('sucesso', 'Funcionário desativado com sucesso!');
    }

    public function restore(int $id)
    {
        $funcionario = Funcionario::withTrashed()->findOrFail($id);

        $this->authorize('restore', $funcionario);

        $this->funcionarioService->reativar($funcionario);

        return redirect()->route('admin')
            ->with('sucesso', 'Funcionário reativado com sucesso!');
    }
}
