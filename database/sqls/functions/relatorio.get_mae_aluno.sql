-- Recriada a partir de portabilis/i-educar, arquivo database/sqls/functions/relatorio.get_mae_aluno.sql
-- na versão anterior ao commit 5e5218f52, que o removeu. Licença GPL-2.0-or-later.
CREATE OR REPLACE FUNCTION relatorio.get_mae_aluno(integer) RETURNS character varying
    LANGUAGE sql
AS $_$
SELECT coalesce(
           (SELECT nome
            FROM cadastro.pessoa
            WHERE idpes = fisica.idpes_mae), (aluno.nm_mae))
FROM pmieducar.aluno
         INNER JOIN cadastro.fisica ON fisica.idpes = aluno.ref_idpes
WHERE aluno.ativo = 1
  AND aluno.cod_aluno = $1; $_$;
