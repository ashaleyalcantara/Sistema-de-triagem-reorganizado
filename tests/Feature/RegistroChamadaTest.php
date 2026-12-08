<?php

namespace Tests\Feature;

use App\Enums\Perfil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesDomainRecords;
use Tests\TestCase;

class RegistroChamadaTest extends TestCase
{
    use CreatesDomainRecords, RefreshDatabase;

    public function test_administrador_acessa_registros_de_chamadas_e_volta_para_gestao(): void
    {
        $administrador = $this->criarFuncionario(Perfil::Administrador->value);

        $this->actingAs($administrador)
            ->get(route('registros-chamadas.index'))
            ->assertOk()
            ->assertSee('Registros de Chamadas')
            ->assertSee(route('admin'));
    }

    public function test_nao_administrador_nao_acessa_registros_de_chamadas(): void
    {
        $enfermeiro = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $this->actingAs($enfermeiro)
            ->get(route('registros-chamadas.index'))
            ->assertForbidden();
    }
}
