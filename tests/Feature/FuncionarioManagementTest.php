<?php

namespace Tests\Feature;

use App\Enums\Perfil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDomainRecords;
use Tests\TestCase;

class FuncionarioManagementTest extends TestCase
{
    use CreatesDomainRecords, RefreshDatabase;

    public function test_administrador_cadastra_funcionario(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);

        $response = $this->actingAs($administrador)->post(route('funcionarios.store'), [
            'nome' => 'Novo Medico',
            'email' => 'novo.medico@tria.com',
            'cpf' => '12345678901',
            'senha' => 'senha123',
            'perfil' => Perfil::Medico->value,
            'contato' => '11988887777',
        ]);

        $response->assertRedirect('/gestaoFuncionarios');

        $this->assertDatabaseHas('funcionarios', [
            'email' => 'novo.medico@tria.com',
            'perfil' => Perfil::Medico->value,
        ]);
    }

    public function test_cadastro_de_funcionario_valida_campos_obrigatorios(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);

        $this->actingAs($administrador)
            ->from('/gestaoFuncionarios')
            ->post(route('funcionarios.store'), [])
            ->assertRedirect('/gestaoFuncionarios')
            ->assertSessionHasErrors(['nome', 'email', 'cpf', 'senha', 'perfil']);
    }

    public function test_nao_administrador_nao_cadastra_funcionario(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $this->actingAs($enfermeiro)
            ->post(route('funcionarios.store'), [
                'nome' => 'Intruso',
                'email' => 'intruso@tria.com',
                'cpf' => '99988877766',
                'senha' => 'senha123',
                'perfil' => Perfil::Enfermeiro->value,
            ])
            ->assertForbidden();
    }

    public function test_funcionario_edita_o_proprio_perfil(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $this->actingAs($enfermeiro)
            ->get(route('funcionarios.edit', $enfermeiro))
            ->assertOk();

        $response = $this->actingAs($enfermeiro)->put(route('funcionarios.update', $enfermeiro), [
            'nome' => 'Nome Atualizado',
            'cpf' => $enfermeiro->cpf,
            'email' => $enfermeiro->email,
            'telefone' => '11977776666',
        ]);

        $response->assertRedirect(route('funcionarios.perfil'));

        $enfermeiro = $enfermeiro->fresh();
        $this->assertSame('Nome Atualizado', $enfermeiro->nome);
        $this->assertSame('11977776666', $enfermeiro->contato);
    }

    public function test_administrador_edita_o_proprio_perfil_sem_alterar_o_cargo(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);

        $this->actingAs($administrador)
            ->get(route('funcionarios.edit', $administrador))
            ->assertOk()
            ->assertViewIs('funcionarios.editar')
            ->assertSee('Administrador');

        $response = $this->actingAs($administrador)->put(route('funcionarios.update', $administrador), [
            'nome' => 'Administrador Atualizado',
            'cpf' => $administrador->cpf,
            'email' => $administrador->email,
            'telefone' => '11977776666',
            'perfil' => Perfil::Recepcionista->value,
        ]);

        $response->assertRedirect(route('funcionarios.perfil'));

        $administrador = $administrador->fresh();
        $this->assertSame('Administrador Atualizado', $administrador->nome);
        $this->assertSame('11977776666', $administrador->contato);
        $this->assertSame(Perfil::Administrador->value, $administrador->perfil);
    }

    public function test_funcionario_nao_edita_outro_funcionario(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);
        $outro = $this->criarFuncionario(Perfil::Recepcionista->value);

        $this->actingAs($enfermeiro)
            ->get(route('funcionarios.edit', $outro))
            ->assertForbidden();

        $this->actingAs($enfermeiro)
            ->put(route('funcionarios.update', $outro), [
                'nome' => 'Invasao',
                'cpf' => $outro->cpf,
                'email' => $outro->email,
            ])
            ->assertForbidden();

        $this->assertNotSame('Invasao', $outro->fresh()->nome);
    }

    public function test_administrador_edita_qualquer_funcionario(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $medico = $this->criarFuncionario(Perfil::Medico->value);

        $this->actingAs($administrador)
            ->get(route('funcionarios.edit', $medico))
            ->assertOk();

        $this->actingAs($administrador)
            ->put(route('funcionarios.update', $medico), [
                'nome' => 'Medico Editado',
                'cpf' => $medico->cpf,
                'email' => $medico->email,
                'perfil' => Perfil::Medico->value,
            ])
            ->assertRedirect(route('admin'));

        $this->assertSame('Medico Editado', $medico->fresh()->nome);
    }

    public function test_administrador_exclui_funcionario_com_soft_delete(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $alvo = $this->criarFuncionario(Perfil::Recepcionista->value);

        $this->actingAs($administrador)
            ->delete(route('funcionarios.destroy', $alvo))
            ->assertRedirect('/gestaoFuncionarios');

        $this->assertSoftDeleted('funcionarios', ['id' => $alvo->id]);
    }

    public function test_nao_administrador_nao_exclui_funcionario(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);
        $alvo = $this->criarFuncionario(Perfil::Recepcionista->value);

        $this->actingAs($enfermeiro)
            ->delete(route('funcionarios.destroy', $alvo))
            ->assertForbidden();

        $this->assertDatabaseHas('funcionarios', ['id' => $alvo->id, 'deleted_at' => null]);
    }

    public function test_pagina_de_gestao_exibe_funcionarios_desativados(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $desativado = $this->criarFuncionario(Perfil::Recepcionista->value, [
            'nome' => 'Funcionario Desativado',
        ]);
        $desativado->delete();

        $this->actingAs($administrador)
            ->get(route('admin'))
            ->assertOk()
            ->assertSee('Funcionários desativados')
            ->assertSee('Funcionario Desativado')
            ->assertSee('Reativar funcionário', false);
    }

    public function test_administrador_filtra_funcionarios_por_cargo(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $this->criarFuncionario(Perfil::Medico->value, ['nome' => 'Medico Filtrado']);
        $this->criarFuncionario(Perfil::Enfermeiro->value, ['nome' => 'Enfermeiro Oculto']);

        $this->actingAs($administrador)
            ->get(route('admin', ['perfil' => Perfil::Medico->value]))
            ->assertOk()
            ->assertSee('Medico Filtrado')
            ->assertDontSee('Enfermeiro Oculto')
            ->assertSee('Limpar filtro');
    }

    public function test_filtro_de_cargo_tambem_considera_funcionarios_desativados(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $desativado = $this->criarFuncionario(Perfil::Medico->value, ['nome' => 'Medico Desativado']);
        $desativado->delete();
        $this->criarFuncionario(Perfil::Recepcionista->value, ['nome' => 'Recepcionista Ativo']);

        $this->actingAs($administrador)
            ->get(route('admin', ['perfil' => Perfil::Medico->value]))
            ->assertOk()
            ->assertSee('Medico Desativado')
            ->assertDontSee('Recepcionista Ativo');
    }

    public function test_filtro_com_cargo_invalido_exibe_todos_os_funcionarios(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $this->criarFuncionario(Perfil::Medico->value, ['nome' => 'Medico Visivel']);
        $this->criarFuncionario(Perfil::Enfermeiro->value, ['nome' => 'Enfermeiro Visivel']);

        $this->actingAs($administrador)
            ->get(route('admin', ['perfil' => 'Cargo Inexistente']))
            ->assertOk()
            ->assertSee('Medico Visivel')
            ->assertSee('Enfermeiro Visivel')
            ->assertDontSee('Limpar filtro');
    }

    public function test_administrador_reativa_funcionario_desativado(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $desativado = $this->criarFuncionario(Perfil::Recepcionista->value);
        $desativado->delete();

        $this->actingAs($administrador)
            ->put(route('funcionarios.restore', $desativado->id))
            ->assertRedirect(route('admin'))
            ->assertSessionHas('sucesso');

        $this->assertNotSoftDeleted('funcionarios', ['id' => $desativado->id]);
    }

    public function test_nao_administrador_nao_reativa_funcionario(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);
        $desativado = $this->criarFuncionario(Perfil::Recepcionista->value);
        $desativado->delete();

        $this->actingAs($enfermeiro)
            ->put(route('funcionarios.restore', $desativado->id))
            ->assertForbidden();

        $this->assertSoftDeleted('funcionarios', ['id' => $desativado->id]);
    }
}
