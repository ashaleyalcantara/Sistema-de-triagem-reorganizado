# Sistema de Triagem Online para Clínicas Comunitárias

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.8-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?logo=sqlite&logoColor=white)

## Arquitetura

O projeto segue a divisão entre backend e frontend dentro do Laravel:

- **Backend**
  - `app/Http/Controllers`: controllers finos, responsáveis apenas por orquestrar a requisição e a resposta.
  - `app/Http/Requests`: validação de formulários.
  - `app/Services`: regras de negócio da triagem, fila, pacientes, funcionários, solicitações de conta e auditoria de chamadas.
  - `app/Policies` e `app/Http/Middleware`: autorização por perfil.
  - `app/Enums`: perfis, status de triagem e classificações de risco.
  - `routes/web.php`: rotas web agrupadas por perfil de acesso.
- **Frontend**
  - `resources/views/layouts`: layouts base das páginas autenticadas e convidados.
  - `resources/views/components`: header, mensagens de feedback e componentes visuais reutilizáveis.
  - `resources/views`: páginas e parciais Blade.
  - `resources/css` e `resources/js`: estilos e scripts compilados pelo Vite, sem dependência de CDNs de Tailwind/Lucide/Alpine.

O fluxo esperado é: rota → controller → service → model, com as views cuidando apenas da apresentação.

## Configuração do Ambiente

### Tecnologias utilizadas

O projeto utiliza:

- PHP 8.3;
- Laravel 13.8;
- Tailwind CSS 4;
- Vite 8;
- SQLite.

### Pré-requisitos

Para executar o projeto, é necessário ter instalado:

- Laragon (Apache + PHP 8.3);
- Composer;
- Node.js;
- NPM.

O projeto foi desenvolvido e testado no Laragon, no Windows, com PHP 8.3 e SQLite.

### Instalação

Clone o repositório e acesse a pasta do projeto:

```bash
git clone https://github.com/ashaleyalcantara/Sistema-de-triagem-reorganizado.git
cd Sistema-de-triagem-reorganizado
```

Instale as dependências do PHP:

```bash
composer install
```

> No Laragon, se a instalação estiver muito lenta, habilite `extension=zip` no `php.ini`. Sem essa extensão, o Composer tende a baixar alguns pacotes via source.

Crie o arquivo de configuração do ambiente a partir do arquivo de exemplo:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

O projeto utiliza SQLite como banco de dados na configuração padrão (`DB_CONNECTION=sqlite`). Crie o arquivo do banco:

```bash
touch database/database.sqlite
```

Execute as migrations:

```bash
php artisan migrate
```

> Sempre execute `php artisan migrate` depois de atualizar o código com `git pull`. O banco SQLite não é versionado no Git, então cada ambiente precisa aplicar as novas migrations. A tabela `registros_chamadas`, por exemplo, é criada pela migration `2026_12_07_183806_create_registro_chamadas_table`; sem ela, a página de Registro de Chamadas falha com `no such table: registros_chamadas`.

Popule o banco com os dados de teste. O `DatabaseSeeder` chama o `HospitalSeeder`, que cria funcionários e pacientes de exemplo:

```bash
php artisan db:seed
```

Se preferir executar apenas o seeder do hospital:

```bash
php artisan db:seed --class=HospitalSeeder
```

Crie o link simbólico do storage, necessário para as fotos de perfil:

```bash
php artisan storage:link
```

Instale as dependências do frontend e gere os assets de produção:

```bash
npm install
npm run build
```

> `npm run dev` é opcional e serve apenas para desenvolvimento com recarregamento automático. Para o uso normal no Laragon, utilize `npm run build`.

### Problemas comuns na configuração do PHP

- **`php` não é reconhecido no terminal**: use o terminal do Laragon ou informe o caminho completo do executável, por exemplo `C:\laragon\bin\php\php-8.3.x-Win32-vs16-x64\php.exe`.
- **`could not find driver` ao executar migrations**: o PHP em uso não tem o driver do SQLite habilitado. Confira com `php --ini` se um `php.ini` está sendo carregado e com `php -m` se `pdo_sqlite` e `sqlite3` aparecem na lista. No `php.ini`, garanta que `extension_dir` aponta para a pasta `ext` da versão correta do PHP e que as linhas abaixo estão descomentadas:

  ```ini
  extension=pdo_sqlite
  extension=sqlite3
  ```

  Depois de alterar o `php.ini`, reinicie o Laragon e confirme com `php -i` que a linha `PDO drivers` inclui `sqlite`.
- **`no such table: registros_chamadas` ao abrir a auditoria**: a migration da tabela ainda não foi aplicada. Execute `php artisan migrate`.
- **`php artisan migrate` não encontra o banco**: confirme que `database/database.sqlite` existe e que o `.env` usa `DB_CONNECTION=sqlite`.

### Execução no Laragon

O vhost do Laragon deve apontar o **DocumentRoot** para a pasta `public` do projeto. A configuração já criada fica em:

```text
C:\laragon\etc\apache2\sites-enabled\auto.Sistema-de-Triagem-reorganizado.test.conf
```

Com isso, a aplicação fica disponível em:

```text
http://Sistema-de-Triagem-reorganizado.test
```

Se o endereço não resolver, clique em **Menu > Reload** no Laragon para regenerar o vhost e o arquivo `hosts`. Como alternativa, adicione manualmente a entrada abaixo em `C:\Windows\System32\drivers\etc\hosts` (abrindo o editor como administrador):

```text
127.0.0.1 Sistema-de-Triagem-reorganizado.test
```

Também é possível executar a aplicação sem o vhost, usando o servidor embutido do Laravel:

```bash
php artisan serve
```

### Configuração de e-mail (SMTP)

Por padrão, o projeto usa `MAIL_MAILER=log`. Nesse modo nenhum e-mail é enviado de verdade: o conteúdo é gravado em `storage/logs/laravel.log`. Para enviar de fato o e-mail de recuperação de senha, altere as variáveis de e-mail no arquivo `.env` na raiz do projeto.

Antes de configurar o SMTP, ajuste também o endereço da aplicação:

```dotenv
APP_URL=http://sistema-de-triagem-reorganizado.test
```

#### Exemplo genérico

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.seuprovedor.com
MAIL_PORT=587
MAIL_SCHEME=null
MAIL_USERNAME=seu-usuario
MAIL_PASSWORD=sua-senha
MAIL_FROM_ADDRESS="no-reply@seudominio.com"
MAIL_FROM_NAME="${APP_NAME}"
```

No Laravel 13, `MAIL_SCHEME=null` deixa o Laravel negociar a conexão automaticamente: normalmente STARTTLS na porta `587` e SSL/TLS implícito na porta `465`. Se o provedor exigir SSL direto, use:

```dotenv
MAIL_PORT=465
MAIL_SCHEME=smtps
```

Não é necessário usar a variável antiga `MAIL_ENCRYPTION`; a configuração atual do projeto utiliza `MAIL_SCHEME`.

#### Exemplo com Gmail

O Gmail não aceita a senha normal da conta em aplicações SMTP. É necessário ativar a verificação em duas etapas e criar uma **senha de app**:

1. Acesse a conta do Google.
2. Ative a verificação em duas etapas.
3. Acesse **Segurança > Senhas de app**.
4. Crie uma senha de app para o projeto e use os 16 caracteres gerados em `MAIL_PASSWORD`.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_SCHEME=null
MAIL_USERNAME=seuemail@gmail.com
MAIL_PASSWORD=senha-de-app-de-16-digitos
MAIL_FROM_ADDRESS="seuemail@gmail.com"
MAIL_FROM_NAME="Tria"
```

Em `MAIL_FROM_ADDRESS`, use preferencialmente o mesmo endereço configurado em `MAIL_USERNAME`.

#### Exemplo com Mailtrap (testes)

O Mailtrap é indicado para desenvolvimento, pois captura os e-mails em uma caixa de testes sem enviá-los aos destinatários reais.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_SCHEME=null
MAIL_USERNAME=seu-usuario-do-mailtrap
MAIL_PASSWORD=sua-senha-do-mailtrap
MAIL_FROM_ADDRESS="no-reply@tria.test"
MAIL_FROM_NAME="Tria"
```

As credenciais de SMTP do Mailtrap ficam disponíveis no painel do projeto, na seção de integração SMTP.

#### Aplicar as alterações e testar

Depois de editar o `.env`, limpe o cache de configuração:

```bash
php artisan config:clear
```

Depois, acesse `http://sistema-de-triagem-reorganizado.test/login`, clique em **Redefinir senha**, informe o e-mail de um funcionário cadastrado e envie a solicitação. O e-mail com o link deve chegar à caixa de entrada do endereço informado.

Se estiver usando `MAIL_MAILER=log`, o link não será enviado: procure o conteúdo do e-mail em `storage/logs/laravel.log`.

#### Problemas comuns

- **Erro de autenticação (`535`, `Username and Password not accepted`)**: no Gmail, use uma senha de app; a senha normal da conta não funciona.
- **Timeout ou conexão recusada**: verifique o host, a porta e se o firewall/antivírus permite a conexão SMTP.
- **E-mail não chega**: confira a pasta de spam e se `MAIL_FROM_ADDRESS` é um endereço permitido pelo provedor.
- **Configuração antiga em uso**: execute `php artisan config:clear` após alterar o `.env`.
- **Link com endereço errado**: confira se `APP_URL` corresponde ao endereço usado para acessar o sistema.

### Usuários de teste

O `HospitalSeeder` cria os seguintes usuários. A senha é a mesma para todos: `senha123`.

| E-mail | Perfil |
|---|---|
| `administrador@tria.com` | Administrador |
| `recepcao@tria.com` | Recepcionista |
| `enfermeiro@tria.com` | Enfermeiro |
| `medico@tria.com` | Médico |

> No formulário de login é obrigatório selecionar o perfil correspondente ao usuário. Os valores enviados pelo formulário são minúsculos: `administrador`, `recepcionista`, `enfermeiro` e `medico`.

---

## Testes de Desempenho

O projeto possui um teste de desempenho separado da suíte funcional para verificar:

- **RNF16:** leitura e navegação padrão com tempo médio igual ou inferior a **2 segundos**;
- **RNF17:** operações críticas com tempo médio inferior a **1,5 segundos**.

O teste utiliza um banco SQLite exclusivo (`database/performance-rf16-rf17.sqlite`) e recria os dados a cada execução. O banco de desenvolvimento (`database/database.sqlite`) não é alterado. O arquivo do banco de desempenho é ignorado pelo Git.

### Volume de dados utilizado

| Tabela | Registros |
|---|---:|
| Pacientes | 20.000 |
| Triagens | 60.000 |
| Registros de auditoria (`registros_chamadas`) | 20.000 |

A distribuição das triagens é:

- 5.000 aguardando triagem;
- 5.000 aguardando atendimento médico;
- 50.000 concluídas.

O teste executa uma requisição de aquecimento e mede a média de 3 execuções para cada rota de leitura e de 5 execuções para cada operação crítica. As medições são feitas no kernel HTTP do Laravel, incluindo middleware, controller, service, acesso ao banco e renderização da view. Não incluem latência de rede externa nem teste de carga com usuários simultâneos.

### Como executar

Crie o arquivo do banco de desempenho, caso ele ainda não exista:

```bash
touch database/performance-rf16-rf17.sqlite
```

No Windows, o comando equivalente é:

```powershell
New-Item -ItemType File database/performance-rf16-rf17.sqlite -ErrorAction SilentlyContinue
```

Execute o teste:

```bash
php vendor/bin/phpunit -c phpunit.performance.xml
```

Os resultados detalhados são exibidos no terminal, incluindo o tempo médio de cada endpoint e a média geral.

### Resultados obtidos

Ambiente de execução: Windows, PHP 8.3.36, Laravel 13.8 e SQLite.

**RNF16 — leitura e navegação (limite: 2.000 ms):**

| Operação | Tempo médio |
|---|---:|
| Recepção — `GET /recepcionista` | 1.181,78 ms |
| Triagem — `GET /triagem` | 332,97 ms |
| Consulta — `GET /medico` | 363,44 ms |
| Funcionários — `GET /gestaoFuncionarios` | 3,97 ms |
| Auditoria — `GET /registros-chamadas` | 6,20 ms |
| Perfil — `GET /perfil` | 2,25 ms |
| **Média geral** | **315,10 ms** |

**RNF17 — operações críticas (limite: 1.500 ms):**

| Operação | Tempo médio |
|---|---:|
| Chamada para triagem — `POST /triagem/chamar/{id}` | 1,79 ms |
| Registro/classificação de triagem — `POST /triagem` | 7,21 ms |
| Finalização de consulta — `POST /medico/finalizar/{id}` | 1,67 ms |
| Chamada para consulta — `POST /medico/chamar/{id}` | 8,27 ms |
| **Média geral** | **4,74 ms** |

**Conclusão:** na execução realizada, os dois requisitos foram atendidos. O RNF16 apresentou média geral de **315,10 ms** e o RNF17 apresentou média geral de **4,74 ms**. O endpoint mais lento foi `GET /recepcionista`, com **1.181,78 ms**, ainda abaixo do limite de 2 segundos.

> Os tempos podem variar conforme hardware, sistema operacional, configuração do PHP e volume de acessos. Para avaliar concorrência (RNF18/RNF19), é necessário um teste de carga com múltiplos usuários simultâneos, que não é o objetivo deste teste.

---

## Estrutura do Banco de Dados

O sistema possui quatro tabelas principais relacionadas às funcionalidades de triagem: `funcionarios`, `pacientes`, `triagens` e `registros_chamadas`.

### Funcionários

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

### Pacientes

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

### Triagens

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

### Registros de chamadas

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

---

## Especificação das Rotas da Aplicação

O projeto utiliza rotas web do Laravel, definidas principalmente no arquivo `routes/web.php`.

### Rotas públicas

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

### Rotas protegidas

As demais rotas estão protegidas pelo middleware `auth`.

#### Perfil e funcionários

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| POST | `/logout` | `AuthController` | Encerra a sessão do funcionário. |
| GET | `/perfil` | `FuncionarioController@perfil` | Exibe o perfil do funcionário autenticado. |
| GET | `/funcionarios/{funcionario}/editar` | `FuncionarioController@edit` | Exibe o formulário de edição do funcionário. |
| PUT | `/funcionarios/{funcionario}` | `FuncionarioController@update` | Atualiza os dados do funcionário. |

#### Gestão de funcionários (administrador)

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

#### Pacientes e triagem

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

#### Atendimento médico

| Método | Rota | Responsável | Descrição |
|---|---|---|---|
| GET | `/medico` | `MedicoController` | Exibe a fila de atendimento médico. |
| POST | `/medico/chamar/{id}` | `MedicoController` | Chama um paciente para atendimento. |
| POST | `/medico/finalizar/{id}` | `MedicoController` | Finaliza o atendimento do paciente. |

---

## Principais Componentes do Sistema

O sistema utiliza a arquitetura MVC do Laravel. Seus principais componentes estão organizados principalmente entre os controllers e models localizados em `app`, as rotas em `routes`, as views utilizadas pela interface e os arquivos relacionados à estrutura do banco de dados em `database`.

### Controllers

Os principais controllers são:

- **AuthController:** realiza a autenticação e o encerramento da sessão dos funcionários.
- **FuncionarioController:** gerencia o perfil, o cadastro, a desativação e a reativação de funcionários.
- **PacienteController:** realiza o cadastro de pacientes e o gerenciamento da fila inicial.
- **TriagemController:** gerencia o processo de triagem, incluindo a chamada e a classificação dos pacientes.
- **MedicoController:** gerencia a fila e o atendimento médico.
- **SolicitacaoContaController:** gerencia as solicitações de criação de conta.
- **RegistroChamadaController:** exibe o histórico de auditoria das chamadas e mudanças de status.

### Models

Os principais modelos relacionados às funcionalidades do sistema são:

- **Funcionario:** representa os funcionários e é utilizado no processo de autenticação.
- **Paciente:** representa os pacientes cadastrados no sistema.
- **Triagem:** representa os registros de triagem e o fluxo de atendimento dos pacientes.
- **SolicitacaoConta:** representa os pedidos de criação de conta aguardando análise.
- **RegistroChamada:** representa os eventos de auditoria de chamadas e alterações de status.

### Routes

As rotas definem os caminhos da aplicação e direcionam as requisições para os respectivos controllers. As principais rotas do sistema estão definidas no arquivo `routes/web.php`.

### Views

As interfaces da aplicação são renderizadas por meio das views do Laravel, retornadas pelos controllers conforme as funcionalidades acessadas pelo usuário.

### Database

A estrutura relacionada ao banco de dados, incluindo as migrations utilizadas para criação das tabelas, está organizada na pasta `database`.
