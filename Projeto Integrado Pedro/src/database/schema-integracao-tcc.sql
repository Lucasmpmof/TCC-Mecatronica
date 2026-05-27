-- ============================================================
-- schema-integracao-tcc.sql
-- Integra Laravel existente + MySQL + Firebase + ESP32
--
-- Este schema foi adaptado ao projeto do Pedro, que usa:
--   tbl_produto.id_produto
--   tbl_produto.slug_produto
--   tbl_produto.nome_produto
--   tbl_produto.valor_produto
-- ============================================================

ALTER TABLE tbl_produto
    ADD COLUMN IF NOT EXISTS slug_produto VARCHAR(150) NULL AFTER nome_produto,
    ADD COLUMN IF NOT EXISTS custo_produto DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER valor_produto,
    ADD COLUMN IF NOT EXISTS servo_num TINYINT NULL AFTER custo_produto,
    ADD COLUMN IF NOT EXISTS automacao_ativo BOOLEAN NOT NULL DEFAULT FALSE AFTER servo_num;

UPDATE tbl_produto SET slug_produto = 'bolo-de-chocolate-fatia' WHERE id_produto = 1 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'bolo-red-velvet-fatia' WHERE id_produto = 2 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'beijinho-gourmet' WHERE id_produto = 3 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'caixa-com-6-doces-finos' WHERE id_produto = 4 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'torta-de-limao-fatia' WHERE id_produto = 5 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'cheesecake-de-frutas-vermelhas' WHERE id_produto = 6 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'cafe-expresso-80ml' WHERE id_produto = 7 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'cappuccino-600ml' WHERE id_produto = 8 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'kit-presente-doce' WHERE id_produto = 9 AND (slug_produto IS NULL OR slug_produto = '');
UPDATE tbl_produto SET slug_produto = 'bolo-de-cenoura-mini' WHERE id_produto = 10 AND (slug_produto IS NULL OR slug_produto = '');

CREATE TABLE IF NOT EXISTS tbl_pedido_automacao (
    id_pedido INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_produto INT NOT NULL,
    quantidade TINYINT NOT NULL DEFAULT 1,
    preco_unit DECIMAL(10,2) NOT NULL,
    custo_unit DECIMAL(10,2) NOT NULL,
    receita DECIMAL(10,2) NOT NULL,
    lucro DECIMAL(10,2) NOT NULL,
    status ENUM('novo','enviado_firebase','executando','concluido','erro') NOT NULL DEFAULT 'novo',
    firebase_key VARCHAR(100) NULL,
    erro_msg TEXT NULL,
    criado_em_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_automacao_produto
        FOREIGN KEY (id_produto) REFERENCES tbl_produto(id_produto)
);

CREATE INDEX idx_pedido_automacao_status ON tbl_pedido_automacao(status);
CREATE INDEX idx_pedido_automacao_criado ON tbl_pedido_automacao(criado_em_pedido);
CREATE INDEX idx_pedido_automacao_produto ON tbl_pedido_automacao(id_produto);

-- Ajuste inicial para estudo: habilita ate 3 produtos ativos para os servos.
-- O valor de custo aqui e exemplo; depois voces podem preencher custos reais.
UPDATE tbl_produto
SET custo_produto = ROUND(valor_produto * 0.45, 2),
    servo_num = id_produto,
    automacao_ativo = TRUE
WHERE id_produto IN (1, 2, 3);
