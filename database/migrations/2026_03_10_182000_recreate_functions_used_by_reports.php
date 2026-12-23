<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Recria as 11 funções do schema relatorio que o i-Educar 2.12 removeu em
 * 2026_03_10_181959_remove_relatorio_functions e que o pacote ainda usa
 * (boletim, histórico, declarações, ficha do aluno, mapas finais e a view
 * relatorio.view_historico_eja), e recria a view.
 *
 * O SQL das funções é o do i-Educar antes da remoção
 * (database/sqls/functions/relatorio.<função>.sql).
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

        DB::unprepared('DROP VIEW IF EXISTS relatorio.view_historico_eja');
        DB::unprepared(file_get_contents(__DIR__ . '/../sqls/views/relatorio.view_historico_eja.sql'));
    }

    /**
     * Nada a desfazer: as funções continuam necessárias ao pacote.
     */
    public function down(): void
    {
    }
};
