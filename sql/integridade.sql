-- ============================================================
-- Integridade referencial: registros ligados por chave estrangeira não podem ser excluídos.
-- Execute depois de sql/dashboard.sql. Não apaga dados.
--
--   avisos.professor_id   -> professores.id   (antes: ON DELETE SET NULL; agora: RESTRICT)
--   pontos_casas.casa_id  -> casas.id         (antes: ON DELETE CASCADE; agora: RESTRICT)
--
-- alunos.casa_id, professores.disciplina_id e avisos/alunos sem dependentes já são RESTRICT
-- por padrão (sem cláusula ON DELETE).
-- ============================================================

USE hogwarts;

ALTER TABLE avisos DROP FOREIGN KEY fk_avisos_professor;
ALTER TABLE avisos
    ADD CONSTRAINT fk_avisos_professor FOREIGN KEY (professor_id) REFERENCES professores (id) ON DELETE RESTRICT;

ALTER TABLE pontos_casas DROP FOREIGN KEY fk_pontos_casa;
ALTER TABLE pontos_casas
    ADD CONSTRAINT fk_pontos_casa FOREIGN KEY (casa_id) REFERENCES casas (id) ON DELETE RESTRICT;
