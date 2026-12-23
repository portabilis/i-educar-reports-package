<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Garante a extensão hstore e as funções do schema relatorio que o pacote usa
 * antes de criar a view relatorio.view_historico_eja
 * (2022_11_06_192000_add_report_view_historic_eja).
 *
 * O i-Educar 2.12 deixou de criar a extensão hstore e removeu essas funções
 * (2026_03_10_181959_remove_relatorio_functions). Sem esta migration, instalar
 * o pacote num banco já migrado para a 2.12 falha ao criar a view.
 *
 * As funções são criadas com CREATE OR REPLACE: num banco que ainda as tem,
 * nada muda. A hstore é uma extensão confiável (trusted) do PostgreSQL: o dono
 * do banco pode criá-la sem ser superusuário.
 */
return new class extends Migration
{
    private const FUNCOES = [
        'get_mae_aluno',
        'get_max_sequencial_matricula',
        'get_media_geral_turma',
        'get_media_turma',
        'get_nacionalidade',
        'get_nota_exame',
        'get_pai_aluno',
        'get_qtde_alunos',
        'get_total_falta_componente',
        'get_total_geral_falta_componente',
        'prioridade_historico',
    ];

    public function up(): void
    {
        DB::unprepared('CREATE EXTENSION IF NOT EXISTS hstore WITH SCHEMA relatorio');

        foreach (self::FUNCOES as $funcao) {
            DB::unprepared(file_get_contents(__DIR__ . "/../sqls/functions/relatorio.{$funcao}.sql"));
        }
    }

    /**
     * Nada a desfazer: as funções e a extensão podem ter vindo do núcleo.
     */
    public function down(): void
    {
    }
};
