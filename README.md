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

> Problemas na configuração do PHP ou para rodar no Laragon? Veja [Configuração do Ambiente](docs/configuracao-ambiente.md).
> Para enviar e-mails de verdade (recuperação de senha), veja [Configuração de E-mail](docs/configuracao-email.md).

### Usuários de teste

O `HospitalSeeder` cria os seguintes usuários. A senha é a mesma para todos: `senha123`.

| E-mail | Perfil |
|---|---|
| `administrador@tria.com` | Administrador |
| `recepcao@tria.com` | Recepcionista |
| `enfermeiro@tria.com` | Enfermeiro |
| `medico@tria.com` | Médico |

> No formulário de login é obrigatório selecionar o perfil correspondente ao usuário. Os valores enviados pelo formulário são minúsculos: `administrador`, `recepcionista`, `enfermeiro` e `medico`.

## Documentação

Aqui está o link da documentação do nosso projeto, contendo requisitos funcionais, não funcionais, regras de negócio, histórias de usuário, diagramas e protótipos:

📄 [**Documentação SRS – Sistema de Triagem Online para Clínicas Comunitárias**](docs/Documentacao_SRS_APS.pdf)

Todos os documentos do projeto ficam na pasta [`docs/`](docs/). Além do SRS, ela contém a documentação técnica detalhada:

| Documento | Conteúdo |
|---|---|
| [Documentação SRS](docs/Documentacao_SRS_APS.pdf) | Requisitos funcionais e não funcionais, regras de negócio, histórias de usuário, diagramas e protótipos. |
| [Configuração do Ambiente](docs/configuracao-ambiente.md) | Problemas comuns do PHP e execução no Laragon. |
| [Configuração de E-mail](docs/configuracao-email.md) | SMTP, Gmail, Mailtrap e testes de envio. |
| [Testes de Desempenho](docs/testes-de-desempenho.md) | Testes de RNF16 e RNF17, volume de dados e resultados. |
| [Banco de Dados](docs/banco-de-dados.md) | Tabelas, campos e relacionamentos. |
| [Rotas da Aplicação](docs/rotas.md) | Rotas públicas e protegidas por perfil. |
| [Principais Componentes](docs/componentes.md) | Controllers, models, views e organização do código. |
