# Estrutura do Banco de Dados

Tabelas, campos e relacionamentos do sistema.

[← Voltar ao README](../README.md)

---

O sistema possui quatro tabelas principais relacionadas às funcionalidades de triagem: `funcionarios`, `pacientes`, `triagens` e `registros_chamadas`.

## Funcionários

A tabela `funcionarios` armazena os dados dos funcionários do sistema.

| Campo | Descrição |
|---|---|
| `id` | Identificador do funcionário. |
| `nome` | Nome do funcionário. |
| `cpf` | CPF do funcionário. |
| `email` | E-mail do funcionário. |
| `contato` | Informação de contato. |
| `senha` | Senha utilizada para autenticação. |
| `perfil` | Perfil do funcionário no sistema. |
| `foto_perfil` | Caminho da foto de perfil. |
| `created_at` | Data de criação do registro. |
| `updated_at` | Data da última atualização. |
| `deleted_at` | Data de exclusão lógica do registro. |

Os perfis disponíveis são:

- Administrador;
- Recepcionista;
- Enfermeiro;
- Médico.

## Pacientes

A tabela `pacientes` armazena os dados cadastrais dos pacientes.

| Campo | Descrição |
|---|---|
| `id` | Identificador do paciente. |
| `nome_completo` | Nome completo do paciente. |
| `cpf` | CPF do paciente. |
| `data_nascimento` | Data de nascimento. |
| `contato` | Informação de contato. |
| `nome_responsavel` | Nome do responsável, quando informado. |
| `cpf_responsavel` | CPF do responsável, quando informado. |
| `created_at` | Data de criação do registro. |
| `updated_at` | Data da última atualização. |

## Triagens

A tabela `triagens` armazena as informações relacionadas ao processo de triagem e ao atendimento dos pacientes.

| Campo | Descrição |
|---|---|
| `id` | Identificador da triagem. |
| `paciente_id` | Identificador do paciente relacionado. |
| `sintomas` | Sintomas informados durante a triagem. |
| `pressao` | Informação sobre pressão arterial. |
| `frequencia_cardiaca` | Informação sobre frequência cardíaca. |
| `temperatura` | Informação sobre temperatura. |
| `classificacao` | Nível de urgência do paciente. |
| `status` | Status do paciente no fluxo de atendimento. |
| `created_at` | Data de criação do registro. |
| `updated_at` | Data da última atualização. |

A tabela `triagens` possui um relacionamento com a tabela `pacientes`: cada registro de triagem pertence a um paciente, enquanto um paciente pode possuir vários registros de triagem.

A classificação de urgência utiliza os seguintes valores:

- `emergencia`;
- `muito_urgente`;
- `urgente`;
- `pouco_urgente`;
- `nao_urgente`.

## Registros de chamadas

A tabela `registros_chamadas` armazena o histórico de auditoria das chamadas e mudanças de status dos pacientes. Os registros são criados automaticamente pelos services de paciente, triagem e atendimento médico.

| Campo | Descrição |
|---|---|
| `id` | Identificador do registro. |
| `triagem_id` | Triagem relacionada (opcional). |
| `paciente_id` | Paciente relacionado (opcional). |
| `funcionario_id` | Funcionário responsável pela ação (opcional). |
| `acao` | Descrição da ação registrada. |
| `status_anterior` | Status do paciente antes da ação. |
| `status_novo` | Status do paciente após a ação. |
| `created_at` | Data e hora do registro. |

As chaves estrangeiras usam `nullOnDelete`: se a triagem, o paciente ou o funcionário for removido, o registro de auditoria é preservado. A página `/registros-chamadas` é restrita ao administrador e exibe o histórico com paginação.
