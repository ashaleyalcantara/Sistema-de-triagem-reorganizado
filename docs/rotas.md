# Especificação das Rotas da Aplicação

Rotas web definidas em `routes/web.php`, agrupadas por perfil de acesso.

[← Voltar ao README](../README.md)

---

O projeto utiliza rotas web do Laravel, definidas principalmente no arquivo `routes/web.php`.

## Rotas públicas

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| GET | `/` | `TriagemController` | Exibe o painel de chamadas. |
| GET | `/login` | `AuthController` | Exibe a tela de login. |
| POST | `/login` | `AuthController` | Realiza a autenticação do funcionário. |
| GET | `/redefinir-senha` | `PasswordResetController` | Exibe o formulário de solicitação de redefinição de senha. |
| POST | `/redefinir-senha` | `PasswordResetController` | Envia o link de redefinição de senha. |
| GET | `/redefinir-senha/{token}` | `PasswordResetController` | Exibe o formulário para definir a nova senha. |
| POST | `/redefinir-senha/salvar` | `PasswordResetController` | Salva a nova senha. |
| GET | `/criar-conta` | `SolicitacaoContaController` | Exibe o formulário de solicitação de conta. |
| POST | `/criar-conta` | `SolicitacaoContaController` | Registra a solicitação de conta. |

## Rotas protegidas

As demais rotas estão protegidas pelo middleware `auth`.

### Perfil e funcionários

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| POST | `/logout` | `AuthController` | Encerra a sessão do funcionário. |
| GET | `/perfil` | `FuncionarioController@perfil` | Exibe o perfil do funcionário autenticado. |
| GET | `/funcionarios/{funcionario}/editar` | `FuncionarioController@edit` | Exibe o formulário de edição do funcionário. |
| PUT | `/funcionarios/{funcionario}` | `FuncionarioController@update` | Atualiza os dados do funcionário. |

### Gestão de funcionários (administrador)

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| GET | `/gestaoFuncionarios` | `FuncionarioController@index` | Exibe os funcionários cadastrados e desativados, com filtro por cargo (rota nomeada `admin`). |
| POST | `/gestaoFuncionarios` | `FuncionarioController@store` | Cadastra um novo funcionário. |
| DELETE | `/funcionarios/{funcionario}` | `FuncionarioController@destroy` | Desativa um funcionário (soft delete). |
| PUT | `/funcionarios/{id}/reativar` | `FuncionarioController@restore` | Reativa um funcionário desativado. |
| GET | `/solicitacoes` | `SolicitacaoContaController@index` | Lista as solicitações de conta pendentes. |
| PATCH | `/solicitacoes/{solicitacao}/aprovar` | `SolicitacaoContaController@aprovar` | Aprova a solicitação e cria a conta. |
| PATCH | `/solicitacoes/{solicitacao}/recusar` | `SolicitacaoContaController@recusar` | Recusa a solicitação de conta. |
| GET | `/registros-chamadas` | `RegistroChamadaController@index` | Exibe o histórico de chamadas e alterações de status para auditoria. |

### Pacientes e triagem

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| GET | `/triagem` | `TriagemController@index` | Exibe a fila de pacientes para a triagem. |
| POST | `/pacientes` | `PacienteController` | Cadastra um paciente. |
| DELETE | `/triagem/{id}` | `PacienteController@destroy` | Remove um paciente da fila. |
| POST | `/triagem/adicionar` | `PacienteController` | Adiciona um paciente cadastrado à fila. |
| POST | `/triagem/chamar/{id}` | `TriagemController` | Chama um paciente para triagem. |
| GET | `/recepcionista` | `PacienteController` | Exibe a área da recepção. |

A rota de recurso de `triagem` possui apenas o `store`:

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| POST | `/triagem` | `TriagemController@store` | Registra a triagem de um paciente. |

As rotas `create`, `show`, `edit`, `update` e `destroy` do recurso `triagem` não existem. A remoção de um paciente da fila é feita por `DELETE /triagem/{id}`, tratada por `PacienteController@destroy`.

### Atendimento médico

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| GET | `/medico` | `MedicoController` | Exibe a fila de atendimento médico. |
| POST | `/medico/chamar/{id}` | `MedicoController` | Chama um paciente para atendimento. |
| POST | `/medico/finalizar/{id}` | `MedicoController` | Finaliza o atendimento do paciente. |
