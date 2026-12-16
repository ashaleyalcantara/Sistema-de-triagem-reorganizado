# Principais Componentes do Sistema

Visão geral de controllers, models, rotas, views e banco de dados.

[← Voltar ao README](../README.md)

---

O sistema utiliza a arquitetura MVC do Laravel. Seus principais componentes estão organizados principalmente entre os controllers e models localizados em `app`, as rotas em `routes`, as views utilizadas pela interface e os arquivos relacionados à estrutura do banco de dados em `database`.

## Controllers

Os principais controllers são:

- **AuthController:** realiza a autenticação e o encerramento da sessão dos funcionários.
- **FuncionarioController:** gerencia o perfil, o cadastro, a desativação e a reativação de funcionários.
- **PacienteController:** realiza o cadastro de pacientes e o gerenciamento da fila inicial.
- **TriagemController:** gerencia o processo de triagem, incluindo a chamada e a classificação dos pacientes.
- **MedicoController:** gerencia a fila e o atendimento médico.
- **SolicitacaoContaController:** gerencia as solicitações de criação de conta.
- **RegistroChamadaController:** exibe o histórico de auditoria das chamadas e mudanças de status.

## Models

Os principais modelos relacionados às funcionalidades do sistema são:

- **Funcionario:** representa os funcionários e é utilizado no processo de autenticação.
- **Paciente:** representa os pacientes cadastrados no sistema.
- **Triagem:** representa os registros de triagem e o fluxo de atendimento dos pacientes.
- **SolicitacaoConta:** representa os pedidos de criação de conta aguardando análise.
- **RegistroChamada:** representa os eventos de auditoria de chamadas e alterações de status.

## Routes

As rotas definem os caminhos da aplicação e direcionam as requisições para os respectivos controllers. As principais rotas do sistema estão definidas no arquivo `routes/web.php`.

## Views

As interfaces da aplicação são renderizadas por meio das views do Laravel, retornadas pelos controllers conforme as funcionalidades acessadas pelo usuário.

## Database

A estrutura relacionada ao banco de dados, incluindo as migrations utilizadas para criação das tabelas, está organizada na pasta `database`.
