<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Remove a view relatorio.view_historico_eja antes da migration do i-Educar
 * 2.12 2026_03_10_181959_remove_relatorio_functions.
 *
 * A view depende de relatorio.prioridade_historico. Com ela no banco, o
 * DROP FUNCTION do núcleo falha e a atualização para a 2.12 para. A view é
 * recriada logo depois, em 2026_03_10_182000_recreate_functions_used_by_reports.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS relatorio.view_historico_eja');
    }

    public function down(): void
    {
        DB::unprepared(file_get_contents(__DIR__ . '/../sqls/views/relatorio.view_historico_eja.sql'));
    }
};
