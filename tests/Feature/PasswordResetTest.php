<?php

namespace Tests\Feature;

use App\Enums\Perfil;
use App\Notifications\RedefinicaoSenhaNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesDomainRecords;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use CreatesDomainRecords, RefreshDatabase;

    public function test_pagina_de_login_exibe_link_para_redefinir_senha(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Redefinir senha');
    }

    public function test_pagina_de_solicitacao_de_redefinicao_e_exibida(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Enviar link de redefinição');
    }

    public function test_solicitacao_envia_email_com_token_hashado(): void
    {
        Notification::fake();

        $funcionario = $this->criarFuncionario(Perfil::Enfermeiro->value, [
            'email' => 'redefinir.senha@tria.com',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $funcionario->email,
        ]);

        $response->assertSessionHas('status');

        $tokenRecebido = null;

        Notification::assertSentTo(
            $funcionario,
            RedefinicaoSenhaNotification::class,
            function (RedefinicaoSenhaNotification $notification, array $channels) use (&$tokenRecebido): bool {
                $tokenRecebido = $notification->token;

                return in_array('mail', $channels, true);
            }
        );

        $this->assertNotNull($tokenRecebido);

        $registro = DB::table('password_reset_tokens')
            ->where('email', $funcionario->email)
            ->first();

        $this->assertNotNull($registro);
        $this->assertNotSame($tokenRecebido, $registro->token);
        $this->assertTrue(Hash::check($tokenRecebido, $registro->token));
    }

    public function test_token_valido_permite_definir_nova_senha_e_e_invalidado(): void
    {
        $funcionario = $this->criarFuncionario(Perfil::Enfermeiro->value, [
            'email' => 'nova.senha@tria.com',
        ]);

        $token = 'token-unico-de-teste';

        DB::table('password_reset_tokens')->insert([
            'email' => $funcionario->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $funcionario->email,
            'password' => 'novaSenha123',
            'password_confirmation' => 'novaSenha123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $this->assertTrue(Hash::check('novaSenha123', $funcionario->fresh()->senha));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $funcionario->email,
        ]);
    }

    public function test_token_expirado_nao_permite_redefinir_senha(): void
    {
        $funcionario = $this->criarFuncionario(Perfil::Enfermeiro->value, [
            'email' => 'token.expirado@tria.com',
        ]);

        $token = 'token-expirado';

        DB::table('password_reset_tokens')->insert([
            'email' => $funcionario->email,
            'token' => Hash::make($token),
            'created_at' => now()->subMinutes(11),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $funcionario->email,
            'password' => 'novaSenha123',
            'password_confirmation' => 'novaSenha123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('novaSenha123', $funcionario->fresh()->senha));
    }

    public function test_confirmacao_de_senha_divergente_nao_redefine(): void
    {
        $funcionario = $this->criarFuncionario(Perfil::Enfermeiro->value);

        $response = $this->post(route('password.update'), [
            'token' => 'qualquer-token',
            'email' => $funcionario->email,
            'password' => 'novaSenha123',
            'password_confirmation' => 'senhaDiferente',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertFalse(Hash::check('novaSenha123', $funcionario->fresh()->senha));
    }

    public function test_email_inexistente_recebe_a_mesma_resposta_generica(): void
    {
        Notification::fake();

        $response = $this->post(route('password.email'), [
            'email' => 'nao.cadastrado@tria.com',
        ]);

        $response->assertSessionHas('status');
        Notification::assertNothingSent();
    }
}
