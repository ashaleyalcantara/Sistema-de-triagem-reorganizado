# Testes de Desempenho

Teste de desempenho dos requisitos RNF16 e RNF17.

[← Voltar ao README](../README.md)

---

O projeto possui um teste de desempenho separado da suíte funcional para verificar:

- **RNF16:** leitura e navegação padrão com tempo médio igual ou inferior a **2 segundos**;
- **RNF17:** operações críticas com tempo médio inferior a **1,5 segundos**.

O teste utiliza um banco SQLite exclusivo (`database/performance-rf16-rf17.sqlite`) e recria os dados a cada execução. O banco de desenvolvimento (`database/database.sqlite`) não é alterado. O arquivo do banco de desempenho é ignorado pelo Git.

## Volume de dados utilizado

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

## Como executar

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

## Resultados obtidos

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
