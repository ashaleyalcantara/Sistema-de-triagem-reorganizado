<?php

namespace Tests\Feature;

use App\Enums\Perfil;
use App\Models\SolicitacaoConta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDomainRecords;
use Tests\TestCase;

class SolicitacaoContaTest extends TestCase
{
    use CreatesDomainRecords, RefreshDatabase;

    public function test_pagina_de_login_exibe_botao_criar_conta(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Criar conta')
            ->assertSee(route('contas.create'));
    }

    public function test_pagina_de_criacao_de_conta_exibe_os_campos_obrigatorios(): void
    {
        $this->get(route('contas.create'))
            ->assertOk()
            ->assertSee('Nome completo')
            ->assertSee('CPF')
            ->assertSee('Telefone')
            ->assertSee('E-mail de contato')
            ->assertSee('Cargo/Função')
            ->assertSee('<select id="cargo" name="cargo"', false);

        foreach (Perfil::values() as $perfil) {
            $this->get(route('contas.create'))->assertSee($perfil);
        }
    }

    public function test_solicitacao_de_conta_e_salva_no_banco(): void
    {
        $response = $this->post(route('contas.store'), [
            'nome_completo' => 'Maria da Silva',
            'cpf' => '123.456.789-01',
            'telefone' => '(11) 98888-7777',
            'email' => 'Maria.Silva@Tria.com',
            'cargo' => Perfil::Enfermeiro->value,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('solicitacoes_contas', [
            'nome_completo' => 'Maria da Silva',
            'cpf' => '12345678901',
            'telefone' => '11988887777',
            'email' => 'maria.silva@tria.com',
            'cargo' => Perfil::Enfermeiro->value,
            'status' => SolicitacaoConta::STATUS_PENDENTE,
        ]);
    }

    public function test_campos_obrigatorios_sao_validados(): void
    {
        $this->from(route('contas.create'))
            ->post(route('contas.store'), [])
            ->assertRedirect(route('contas.create'))
            ->assertSessionHasErrors(['nome_completo', 'cpf', 'telefone', 'email', 'cargo']);
    }

    public function test_nao_permite_email_ou_cpf_ja_cadastrado_como_funcionario(): void
    {
        $funcionario = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $this->from(route('contas.create'))
            ->post(route('contas.store'), [
                'nome_completo' => 'Outra Pessoa',
                'cpf' => $funcionario->cpf,
                'telefone' => '11977776666',
                'email' => $funcionario->email,
                'cargo' => 'Recepcionista',
            ])
            ->assertRedirect(route('contas.create'))
            ->assertSessionHasErrors(['cpf', 'email']);

        $this->assertDatabaseCount('solicitacoes_contas', 0);
    }

    public function test_nao_permite_cargo_fora_dos_permitidos(): void
    {
        $this->from(route('contas.create'))
            ->post(route('contas.store'), [
                'nome_completo' => 'Pessoa Teste',
                'cpf' => '123.456.789-01',
                'telefone' => '(11) 98888-7777',
                'email' => 'pessoa@tria.com',
                'cargo' => 'Cargo Inventado',
            ])
            ->assertRedirect(route('contas.create'))
            ->assertSessionHasErrors('cargo');

        $this->assertDatabaseCount('solicitacoes_contas', 0);
    }
}
