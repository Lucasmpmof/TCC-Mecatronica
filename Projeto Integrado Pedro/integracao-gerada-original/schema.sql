-- ============================================================
-- schema.sql — Banco de dados principal (MySQL)
-- Execute no MySQL após subir o Docker
-- ============================================================

-- Tabela de produtos
CREATE TABLE produtos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug       VARCHAR(50)    NOT NULL UNIQUE,  -- ex: "banana", "abajur"
    nome       VARCHAR(100)   NOT NULL,
    preco      DECIMAL(10,2)  NOT NULL,
    custo      DECIMAL(10,2)  NOT NULL,
    servo_num  TINYINT        NOT NULL,          -- qual servo (1, 2 ou 3)
    ativo      BOOLEAN        NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de pedidos
CREATE TABLE pedidos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produto_id INT UNSIGNED   NOT NULL,
    quantidade TINYINT        NOT NULL DEFAULT 1,
    preco_unit DECIMAL(10,2)  NOT NULL,  -- snapshot do preço no momento da venda
    custo_unit DECIMAL(10,2)  NOT NULL,  -- snapshot do custo
    receita    DECIMAL(10,2)  NOT NULL,  -- quantidade × preco_unit
    lucro      DECIMAL(10,2)  NOT NULL,  -- receita - (quantidade × custo_unit)
    -- Status do pedido no fluxo completo
    status     ENUM('novo','enviado_firebase','executando','concluido','erro')
               NOT NULL DEFAULT 'novo',
    firebase_key VARCHAR(100) NULL,      -- chave gerada pelo Firebase (/fila/<key>)
    erro_msg     TEXT         NULL,      -- descrição do erro, se houver
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

-- Índices para o dashboard
CREATE INDEX idx_pedidos_status     ON pedidos(status);
CREATE INDEX idx_pedidos_created_at ON pedidos(created_at);
CREATE INDEX idx_pedidos_produto_id ON pedidos(produto_id);

-- Dados iniciais de produtos
INSERT INTO produtos (slug, nome, preco, custo, servo_num) VALUES
    ('banana',  'Banana',  2.50,    1.20,   1),
    ('abajur',  'Abajur',  89.90,   45.00,  2),
    ('celular', 'Celular', 1299.00, 850.00, 3);
