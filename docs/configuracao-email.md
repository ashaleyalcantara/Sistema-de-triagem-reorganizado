# Configuração de E-mail (SMTP)

Como configurar o envio de e-mails (recuperação de senha) no projeto.

[← Voltar ao README](../README.md)

---

Por padrão, o projeto usa `MAIL_MAILER=log`. Nesse modo nenhum e-mail é enviado de verdade: o conteúdo é gravado em `storage/logs/laravel.log`. Para enviar de fato o e-mail de recuperação de senha, altere as variáveis de e-mail no arquivo `.env` na raiz do projeto.

Antes de configurar o SMTP, ajuste também o endereço da aplicação:

```dotenv
APP_URL=http://sistema-de-triagem-reorganizado.test
```

## Exemplo genérico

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

## Exemplo com Gmail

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

## Exemplo com Mailtrap (testes)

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

## Aplicar as alterações e testar

Depois de editar o `.env`, limpe o cache de configuração:

```bash
php artisan config:clear
```

Depois, acesse `http://sistema-de-triagem-reorganizado.test/login`, clique em **Redefinir senha**, informe o e-mail de um funcionário cadastrado e envie a solicitação. O e-mail com o link deve chegar à caixa de entrada do endereço informado.

Se estiver usando `MAIL_MAILER=log`, o link não será enviado: procure o conteúdo do e-mail em `storage/logs/laravel.log`.

## Problemas comuns

- **Erro de autenticação (`535`, `Username and Password not accepted`)**: no Gmail, use uma senha de app; a senha normal da conta não funciona.
- **Timeout ou conexão recusada**: verifique o host, a porta e se o firewall/antivírus permite a conexão SMTP.
- **E-mail não chega**: confira a pasta de spam e se `MAIL_FROM_ADDRESS` é um endereço permitido pelo provedor.
- **Configuração antiga em uso**: execute `php artisan config:clear` após alterar o `.env`.
- **Link com endereço errado**: confira se `APP_URL` corresponde ao endereço usado para acessar o sistema.
