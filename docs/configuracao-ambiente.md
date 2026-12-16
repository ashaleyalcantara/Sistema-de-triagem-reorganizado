# Configuração do Ambiente – Detalhes

Complemento ao guia de instalação do README: solução de problemas do PHP e execução no Laragon.

[← Voltar ao README](../README.md)

---

## Problemas comuns na configuração do PHP

- **`php` não é reconhecido no terminal**: use o terminal do Laragon ou informe o caminho completo do executável, por exemplo `C:\laragon\bin\php\php-8.3.x-Win32-vs16-x64\php.exe`.
- **`could not find driver` ao executar migrations**: o PHP em uso não tem o driver do SQLite habilitado. Confira com `php --ini` se um `php.ini` está sendo carregado e com `php -m` se `pdo_sqlite` e `sqlite3` aparecem na lista. No `php.ini`, garanta que `extension_dir` aponta para a pasta `ext` da versão correta do PHP e que as linhas abaixo estão descomentadas:

  ```ini
  extension=pdo_sqlite
  extension=sqlite3
  ```

  Depois de alterar o `php.ini`, reinicie o Laragon e confirme com `php -i` que a linha `PDO drivers` inclui `sqlite`.
- **`no such table: registros_chamadas` ao abrir a auditoria**: a migration da tabela ainda não foi aplicada. Execute `php artisan migrate`.
- **`php artisan migrate` não encontra o banco**: confirme que `database/database.sqlite` existe e que o `.env` usa `DB_CONNECTION=sqlite`.

## Execução no Laragon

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
