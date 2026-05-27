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
    ADD COLUMN slug_produto VARCHAR(150) NULL AFTER nome_produto,
    ADD COLUMN custo_produto DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER valor_produto,
    ADD COLUMN servo_num TINYINT NULL AFTER custo_produto,
    ADD COLUMN automacao_ativo BOOLEAN NOT NULL DEFAULT FALSE AFTER servo_num,
    ADD COLUMN destaque_produto VARCHAR(3) NOT NULL DEFAULT 'NAO' AFTER status_produto,
    ADD COLUMN ordem_produto INT NOT NULL DEFAULT 0 AFTER destaque_produto;

ALTER TABLE tbl_categoria
    ADD COLUMN status_categoria VARCHAR(10) NOT NULL DEFAULT 'ATIVO' AFTER descricao_categoria,
    ADD COLUMN ordem_categoria INT NOT NULL DEFAULT 0 AFTER status_categoria;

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
    automacao_ativo = TRUE,
    ordem_produto = id_produto
WHERE id_produto IN (1, 2, 3);

UPDATE tbl_produto SET ordem_produto = id_produto WHERE ordem_produto = 0;
UPDATE tbl_categoria SET ordem_categoria = id_categoria WHERE ordem_categoria = 0;

-- Ajusta o dump antigo para os arquivos de imagem que existem em public/davilla/images.
UPDATE tbl_banner SET foto_banner = 'banner/home-vitrine-the-gusta.png' WHERE id_banner = 1;
UPDATE tbl_banner SET foto_banner = 'banner/home-encomendas-the-gusta.png' WHERE id_banner = 2;
UPDATE tbl_banner SET foto_banner = 'banner/home-cafe-the-gusta.png' WHERE id_banner = 3;
UPDATE tbl_banner SET foto_banner = 'banner/home-encomendas-the-gusta.png' WHERE id_banner = 4;
UPDATE tbl_banner SET foto_banner = 'banner/home-vitrine-the-gusta.png' WHERE id_banner = 5;
UPDATE tbl_banner SET foto_banner = 'banner/home-cafe-the-gusta.png' WHERE id_banner = 6;
UPDATE tbl_banner SET foto_banner = 'banner/home-vitrine-the-gusta.png' WHERE id_banner = 7;
UPDATE tbl_banner SET foto_banner = 'banner/home-encomendas-the-gusta.png' WHERE id_banner = 8;

UPDATE tbl_produto SET foto_produto = 'produto/bolo-cacau-fit.png' WHERE id_produto = 1;
UPDATE tbl_produto SET foto_produto = 'produto/bolo-banana-fit.png' WHERE id_produto = 2;
UPDATE tbl_produto SET foto_produto = 'produto/brigadeiro-fit.png' WHERE id_produto = 3;
UPDATE tbl_produto SET foto_produto = 'produto/caixa-4-doces-fit.png' WHERE id_produto = 4;
UPDATE tbl_produto SET foto_produto = 'produto/torta-limao-fit.png' WHERE id_produto = 5;
UPDATE tbl_produto SET foto_produto = 'produto/cheesecake-fit.png' WHERE id_produto = 6;
UPDATE tbl_produto SET foto_produto = 'produto/cafe-expresso.png' WHERE id_produto = 7;
UPDATE tbl_produto SET foto_produto = 'produto/cappuccino-cremoso.png' WHERE id_produto = 8;
UPDATE tbl_produto SET foto_produto = 'produto/kit-presente-fit.png' WHERE id_produto = 9;
UPDATE tbl_produto SET foto_produto = 'produto/mini-bolo-cenoura.png' WHERE id_produto = 10;
