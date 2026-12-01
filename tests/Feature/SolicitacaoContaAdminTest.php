<?php

namespace Tests\Feature;

use App\Enums\Perfil;
use App\Models\Funcionario;
use App\Models\SolicitacaoConta;
use App\Notifications\RedefinicaoSenhaNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesDomainRecords;
use Tests\TestCase;

class SolicitacaoContaAdminTest extends TestCase
{
    use CreatesDomainRecords, RefreshDatabase;

    public function test_header_do_administrador_exibe_link_para_solicitacoes(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);

        $this->actingAs($administrador)
            ->get(route('admin'))
            ->assertOk()
            ->assertSee('Solicitações')
            ->assertSee(route('solicitacoes.index'));
    }

    public function test_administrador_visualiza_solicitacoes_pendentes(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $solicitacao = $this->criarSolicitacao();

        $this->actingAs($administrador)
            ->get(route('solicitacoes.index'))
            ->assertOk()
            ->assertSee($solicitacao->nome_completo)
            ->assertSee($solicitacao->email)
            ->assertSee($solicitacao->cargo)
            ->assertSee('Aceitar')
            ->assertSee('Recusar');
    }

    public function test_nao_administrador_nao_acessa_solicitacoes(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $this->actingAs($enfermeiro)
            ->get(route('solicitacoes.index'))
            ->assertForbidden();
    }

    public function test_aprovar_solicitacao_cria_funcionario_e_remove_da_lista_pendente(): void
    {
        Notification::fake();

        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $solicitacao = $this->criarSolicitacao([
            'nome_completo' => 'Novo Enfermeiro',
            'email' => 'novo.enfermeiro@tria.com',
            'cpf' => '98765432100',
            'cargo' => 'Enfermeiro',
        ]);

        $this->actingAs($administrador)
            ->patch(route('solicitacoes.aprovar', $solicitacao))
            ->assertRedirect(route('solicitacoes.index'))
            ->assertSessionHas('sucesso');

        $funcionario = Funcionario::where('email', 'novo.enfermeiro@tria.com')->first();

        $this->assertNotNull($funcionario);
        $this->assertSame('Novo Enfermeiro', $funcionario->nome);
        $this->assertSame(Perfil::Enfermeiro->value, $funcionario->perfil);
        $this->assertSame('98765432100', $funcionario->cpf);
        $this->assertSame('11999999999', $funcionario->contato);

        $this->assertDatabaseHas('solicitacoes_contas', [
            'id' => $solicitacao->id,
            'status' => SolicitacaoConta::STATUS_APROVADA,
        ]);

        Notification::assertSentTo($funcionario, RedefinicaoSenhaNotification::class);

        $this->actingAs($administrador)
            ->get(route('solicitacoes.index'))
            ->assertSee('Nenhuma solicitação aguardando liberação');
    }

    public function test_recusar_solicitacao_marca_como_recusada_sem_criar_funcionario(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $solicitacao = $this->criarSolicitacao([
            'email' => 'recusado@tria.com',
            'cpf' => '11122233344',
        ]);

        $this->actingAs($administrador)
            ->patch(route('solicitacoes.recusar', $solicitacao))
            ->assertRedirect(route('solicitacoes.index'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('solicitacoes_contas', [
            'id' => $solicitacao->id,
            'status' => SolicitacaoConta::STATUS_RECUSADA,
        ]);
        $this->assertDatabaseMissing('funcionarios', ['email' => 'recusado@tria.com']);
    }

    public function test_aprovar_solicitacao_com_dados_ja_cadastrados_nao_cria_duplicata(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);
        $existente = $this->criarFuncionario(Perfil::Enfermeiro->value, [
            'email' => 'duplicado@tria.com',
            'cpf' => '55566677788',
        ]);
        $solicitacao = $this->criarSolicitacao([
            'email' => $existente->email,
            'cpf' => '99988877766',
        ]);

        $this->actingAs($administrador)
            ->from(route('solicitacoes.index'))
            ->patch(route('solicitacoes.aprovar', $solicitacao))
            ->assertRedirect(route('solicitacoes.index'))
            ->assertSessionHasErrors('solicitacao');

        $this->assertDatabaseHas('solicitacoes_contas', [
            'id' => $solicitacao->id,
            'status' => SolicitacaoConta::STATUS_PENDENTE,
        ]);
        $this->assertSame(1, Funcionario::where('email', 'duplicado@tria.com')->count());
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function criarSolicitacao(array $attributes = []): SolicitacaoConta
    {
        return SolicitacaoConta::create(array_merge([
            'nome_completo' => 'Solicitante de Teste',
            'cpf' => '12312312312',
            'telefone' => '11999999999',
            'email' => 'solicitante@tria.com',
            'cargo' => 'Recepcionista',
            'status' => SolicitacaoConta::STATUS_PENDENTE,
        ], $attributes));
    }
}
