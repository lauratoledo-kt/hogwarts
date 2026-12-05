-- ============================================================
-- Atualização do schema para o dashboard da diretoria.
-- Não apaga dados. Execute depois de sql/hogwarts.sql (e de sql/avisos.sql / sql/admin.sql).
--
--   1. alunos: colunas geradas que separam a varinha em madeira, comprimento e núcleo.
--      Elas são calculadas a partir do texto de `varinha`, então o formulário
--      de cadastro não precisa mudar.
--   2. avisos: marca de urgente (coruja correio).
--   3. pontos_casas: pontuação das casas (Taça das Casas e Gringotes).
-- ============================================================

USE hogwarts;

-- ------------------------------------------------------------
-- 1. Varinha separada em colunas geradas (MariaDB / MySQL)
--    Formato esperado: "Madeira, 28 cm, núcleo"
-- ------------------------------------------------------------
ALTER TABLE alunos
    ADD COLUMN varinha_madeira VARCHAR(80) GENERATED ALWAYS AS (TRIM(SUBSTRING_INDEX(varinha, ',', 1))) STORED,
    ADD COLUMN varinha_comprimento INT GENERATED ALWAYS AS (CAST(REGEXP_SUBSTR(varinha, '[0-9]+') AS UNSIGNED)) STORED,
    ADD COLUMN varinha_nucleo VARCHAR(80) GENERATED ALWAYS AS (TRIM(SUBSTRING_INDEX(varinha, ',', -1))) STORED;

-- ------------------------------------------------------------
-- 2. Avisos urgentes
-- ------------------------------------------------------------
ALTER TABLE avisos
    ADD COLUMN urgente TINYINT(1) NOT NULL DEFAULT 0;

-- ------------------------------------------------------------
-- 3. Pontuação das casas
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pontos_casas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    casa_id     INT          NOT NULL,
    motivo      VARCHAR(120) NOT NULL,
    pontos      INT          NOT NULL,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pontos_casa FOREIGN KEY (casa_id) REFERENCES casas (id) ON DELETE CASCADE
) ENGINE=InnoDB;
