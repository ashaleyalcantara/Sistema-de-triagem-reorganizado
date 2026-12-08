<?php

namespace Tests\Performance;

use App\Enums\Perfil;
use App\Models\Funcionario;
use App\Models\Triagem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Benchmark dos requisitos não funcionais RNF16 e RNF17.
 *
 * RNF16: leitura/navegação padrão em tempo médio <= 2 s.
 * RNF17: operações críticas em tempo médio < 1,5 s.
 *
 * A base é criada em um arquivo SQLite exclusivo
 * (database/performance-rf16-rf17.sqlite), portanto o banco de
 * desenvolvimento não é alterado.
 */
class Rf16Rf17PerformanceTest extends TestCase
{
    use RefreshDatabase;

    private const PATIENTS = 20000;

    private const TRIAGENS = 60000;

    private const AUDIT_LOGS = 20000;

    private const READ_RUNS = 3;

    private const WRITE_RUNS = 5;

    private Funcionario $administrador;

    private Funcionario $recepcionista;

    private Funcionario $enfermeiro;

    private Funcionario $medico;

    public function test_rnf16_e_rnf17_com_volume_de_dados(): void
    {
        $this->seedLargeDataset();

        $rf16 = $this->benchmarkReadEndpoints();
        $rf17 = $this->benchmarkCriticalOperations();

        $this->writeReport($rf16, $rf17);

        $this->assertLessThanOrEqual(
            2000.0,
            $rf16['average_ms'],
            'RNF16 não atendido: tempo médio de leitura/navegação acima de 2 s.'
        );

        $this->assertLessThan(
            1500.0,
            $rf17['average_ms'],
            'RNF17 não atendido: tempo médio das operações críticas acima de 1,5 s.'
        );
    }

    private function seedLargeDataset(): void
    {
        $senha = Hash::make('senha123');

        $this->administrador = Funcionario::create([
            'nome' => 'Administrador Benchmark',
            'cpf' => '90000000001',
            'email' => 'admin.benchmark@tria.test',
            'senha' => $senha,
            'perfil' => Perfil::Administrador->value,
        ]);

        $this->recepcionista = Funcionario::create([
            'nome' => 'Recepcionista Benchmark',
            'cpf' => '90000000002',
            'email' => 'recepcao.benchmark@tria.test',
            'senha' => $senha,
            'perfil' => Perfil::Recepcionista->value,
        ]);

        $this->enfermeiro = Funcionario::create([
            'nome' => 'Enfermeiro Benchmark',
            'cpf' => '90000000003',
            'email' => 'enfermagem.benchmark@tria.test',
            'senha' => $senha,
            'perfil' => Perfil::Enfermeiro->value,
        ]);

        $this->medico = Funcionario::create([
            'nome' => 'Médico Benchmark',
            'cpf' => '90000000004',
            'email' => 'medico.benchmark@tria.test',
            'senha' => $senha,
            'perfil' => Perfil::Medico->value,
        ]);

        $agora = now();
        $classificacoes = [
            'emergencia',
            'muito_urgente',
            'urgente',
            'pouco_urgente',
            'nao_urgente',
        ];

        DB::transaction(function () use ($agora, $classificacoes): void {
            for ($inicio = 1; $inicio <= self::PATIENTS; $inicio += 1000) {
                $pacientes = [];

                for ($i = $inicio; $i < min($inicio + 1000, self::PATIENTS + 1); $i++) {
                    $pacientes[] = [
                        'nome_completo' => 'Paciente Benchmark '.$i,
                        'cpf' => str_pad((string) $i, 11, '0', STR_PAD_LEFT),
                        'data_nascimento' => '1990-01-01',
                        'contato' => '11999999999',
                        'created_at' => $agora,
                        'updated_at' => $agora,
                    ];
                }

                DB::table('pacientes')->insert($pacientes);
            }

            for ($inicio = 1; $inicio <= self::TRIAGENS; $inicio += 1000) {
                $triagens = [];

                for ($i = $inicio; $i < min($inicio + 1000, self::TRIAGENS + 1); $i++) {
                    $pacienteId = (($i - 1) % self::PATIENTS) + 1;
                    $aguardando = $i <= 5000;
                    $aguardandoMedico = $i > 5000 && $i <= 10000;

                    $status = $aguardando
                        ? 'aguardando'
                        : ($aguardandoMedico ? 'aguardando_medico' : 'concluido');

                    $triagens[] = [
                        'paciente_id' => $pacienteId,
                        'sintomas' => $aguardando ? null : 'Sintomas de benchmark',
                        'pressao' => $aguardando ? null : '120/80',
                        'frequencia_cardiaca' => $aguardando ? null : '88',
                        'temperatura' => $aguardando ? null : '36.8',
                        'classificacao' => $aguardando
                            ? null
                            : $classificacoes[$i % count($classificacoes)],
                        'status' => $status,
                        'created_at' => $agora,
                        'updated_at' => $agora,
                    ];
                }

                DB::table('triagens')->insert($triagens);
            }

            for ($inicio = 1; $inicio <= self::AUDIT_LOGS; $inicio += 1000) {
                $registros = [];

                for ($i = $inicio; $i < min($inicio + 1000, self::AUDIT_LOGS + 1); $i++) {
                    $registros[] = [
                        'triagem_id' => (($i - 1) % self::TRIAGENS) + 1,
                        'paciente_id' => (($i - 1) % self::PATIENTS) + 1,
                        'funcionario_id' => $this->enfermeiro->id,
                        'acao' => 'Registro de benchmark',
                        'status_anterior' => null,
                        'status_novo' => 'aguardando',
                        'created_at' => $agora,
                    ];
                }

                DB::table('registros_chamadas')->insert($registros);
            }
        });
    }

    /**
     * @return array{average_ms: float, scenarios: array<string, array{average_ms: float, runs: int}>}
     */
    private function benchmarkReadEndpoints(): array
    {
        $cenarios = [
            'Recepção — GET /recepcionista' => [$this->recepcionista, '/recepcionista'],
            'Triagem — GET /triagem' => [$this->enfermeiro, '/triagem'],
            'Consulta — GET /medico' => [$this->medico, '/medico'],
            'Funcionários — GET /gestaoFuncionarios' => [$this->administrador, '/gestaoFuncionarios'],
            'Auditoria — GET /registros-chamadas' => [$this->administrador, '/registros-chamadas'],
            'Perfil — GET /perfil' => [$this->enfermeiro, '/perfil'],
        ];

        $resultados = [];
        $todasAsMedicoes = [];

        foreach ($cenarios as $rotulo => [$usuario, $uri]) {
            $tempos = $this->measureGet($usuario, $uri);

            $resultados[$rotulo] = [
                'average_ms' => array_sum($tempos) / count($tempos),
                'runs' => count($tempos),
            ];

            $todasAsMedicoes = array_merge($todasAsMedicoes, $tempos);
        }

        return [
            'average_ms' => array_sum($todasAsMedicoes) / count($todasAsMedicoes),
            'scenarios' => $resultados,
        ];
    }

    /**
     * @return array{average_ms: float, operations: array<string, array{average_ms: float, runs: int}>}
     */
    private function benchmarkCriticalOperations(): array
    {
        $operacoes = [
            'Chamada para triagem — POST /triagem/chamar/{id}' => [
                $this->enfermeiro,
                fn (int $i): Triagem => $this->criarTriagemBenchmark('aguardando', $i),
                fn (Triagem $triagem) => $this->post(route('triagem.chamar', $triagem)),
            ],
            'Registro/classificação de triagem — POST /triagem' => [
                $this->enfermeiro,
                fn (int $i): Triagem => $this->criarTriagemBenchmark('em_triagem', $i),
                fn (Triagem $triagem) => $this->post(route('triagem.store'), [
                    'paciente_id' => $triagem->paciente_id,
                    'sintomas' => 'Dor de cabeça intensa',
                    'pressao' => '120/80',
                    'frequencia_cardiaca' => '88',
                    'temperatura' => '36.8',
                    'classificacao' => 'urgente',
                ]),
            ],
            'Finalização de consulta — POST /medico/finalizar/{id}' => [
                $this->medico,
                fn (int $i): Triagem => $this->criarTriagemBenchmark('em_consulta', $i, 'urgente'),
                fn (Triagem $triagem) => $this->post(route('medico.finalizar', $triagem), [
                    'descricao' => 'Paciente liberado no benchmark.',
                ]),
            ],
            'Chamada para consulta — POST /medico/chamar/{id}' => [
                $this->medico,
                fn (int $i): Triagem => $this->criarTriagemBenchmark('aguardando_medico', $i, 'emergencia'),
                fn (Triagem $triagem) => $this->post(route('medico.chamar', $triagem)),
            ],
        ];

        $resultados = [];
        $todasAsMedicoes = [];

        foreach ($operacoes as $rotulo => [$usuario, $preparar, $executar]) {
            $tempos = $this->measureRequest($usuario, $preparar, $executar);

            $resultados[$rotulo] = [
                'average_ms' => array_sum($tempos) / count($tempos),
                'runs' => count($tempos),
            ];

            $todasAsMedicoes = array_merge($todasAsMedicoes, $tempos);
        }

        return [
            'average_ms' => array_sum($todasAsMedicoes) / count($todasAsMedicoes),
            'operations' => $resultados,
        ];
    }

    /**
     * @return array<int, float> tempos em milissegundos
     */
    private function measureGet(Funcionario $usuario, string $uri): array
    {
        $this->actingAs($usuario);

        // Aquecimento: evita contabilizar o primeiro carregamento de classes/views.
        $this->get($uri)->assertOk();

        $tempos = [];

        for ($i = 0; $i < self::READ_RUNS; $i++) {
            $inicio = hrtime(true);
            $resposta = $this->get($uri);
            $duracao = (hrtime(true) - $inicio) / 1_000_000;

            $resposta->assertOk();
            unset($resposta);

            $tempos[] = $duracao;
        }

        return $tempos;
    }

    /**
     * @param  callable(int): Triagem  $preparar
     * @param  callable(Triagem): mixed  $executar
     * @return array<int, float> tempos em milissegundos
     */
    private function measureRequest(Funcionario $usuario, callable $preparar, callable $executar): array
    {
        $this->actingAs($usuario);

        $tempos = [];

        for ($i = 0; $i <= self::WRITE_RUNS; $i++) {
            $triagem = $preparar($i);

            $inicio = hrtime(true);
            $resposta = $executar($triagem);
            $duracao = (hrtime(true) - $inicio) / 1_000_000;

            $this->assertTrue(
                $resposta->isRedirect() || $resposta->isOk(),
                'A operação crítica não retornou resposta de sucesso/redirecionamento.'
            );
            unset($resposta);

            // A primeira execução é aquecimento.
            if ($i > 0) {
                $tempos[] = $duracao;
            }
        }

        return $tempos;
    }

    private function criarTriagemBenchmark(
        string $status,
        int $indice,
        ?string $classificacao = null,
    ): Triagem {
        // Usa o conjunto de pacientes já carregado, sem criar novos registros
        // dentro da janela de medição.
        $pacienteId = (($indice % 200) + 1);

        return Triagem::create([
            'paciente_id' => $pacienteId,
            'sintomas' => $classificacao ? 'Sintomas de benchmark' : null,
            'pressao' => $classificacao ? '120/80' : null,
            'frequencia_cardiaca' => $classificacao ? '88' : null,
            'temperatura' => $classificacao ? '36.8' : null,
            'classificacao' => $classificacao,
            'status' => $status,
        ]);
    }

    /**
     * @param  array{average_ms: float, scenarios: array<string, array{average_ms: float, runs: int}>}  $rf16
     * @param  array{average_ms: float, operations: array<string, array{average_ms: float, runs: int}>}  $rf17
     */
    private function writeReport(array $rf16, array $rf17): void
    {
        $linhas = [
            '',
            '===== BENCHMARK RNF16 / RNF17 =====',
            sprintf(
                'Base: %s pacientes, %s triagens, %s registros de auditoria.',
                number_format(self::PATIENTS, 0, ',', '.'),
                number_format(self::TRIAGENS, 0, ',', '.'),
                number_format(self::AUDIT_LOGS, 0, ',', '.')
            ),
            '',
            'RNF16 — leitura/navegação (limite: 2.000 ms)',
        ];

        foreach ($rf16['scenarios'] as $rotulo => $dados) {
            $linhas[] = sprintf(
                '  %-55s %8.2f ms (%d execuções)',
                $rotulo,
                $dados['average_ms'],
                $dados['runs']
            );
        }

        $linhas[] = sprintf('  %-55s %8.2f ms', 'MÉDIA GERAL', $rf16['average_ms']);
        $linhas[] = '';
        $linhas[] = 'RNF17 — operações críticas (limite: 1.500 ms)';

        foreach ($rf17['operations'] as $rotulo => $dados) {
            $linhas[] = sprintf(
                '  %-55s %8.2f ms (%d execuções)',
                $rotulo,
                $dados['average_ms'],
                $dados['runs']
            );
        }

        $linhas[] = sprintf('  %-55s %8.2f ms', 'MÉDIA GERAL', $rf17['average_ms']);
        $linhas[] = sprintf(
            'Resultado: RNF16 %s | RNF17 %s',
            $rf16['average_ms'] <= 2000.0 ? 'ATENDIDO' : 'NÃO ATENDIDO',
            $rf17['average_ms'] < 1500.0 ? 'ATENDIDO' : 'NÃO ATENDIDO'
        );
        $linhas[] = '====================================';
        $linhas[] = '';

        fwrite(STDOUT, implode(PHP_EOL, $linhas).PHP_EOL);
    }
}
