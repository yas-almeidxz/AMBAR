-- =====================================================================
-- AMBAR | Migração final do banco
-- Funciona no MariaDB (XAMPP). Pode ser executada mais de uma vez.
--
-- ANTES DE RODAR: exporte o banco no phpMyAdmin (aba Exportar) como backup.
-- Como rodar: phpMyAdmin > clique no banco "ambar" > aba SQL > cole > Executar.
-- =====================================================================

USE ambar;

-- 1) Remove colunas antigas de produtos.
--    O código usa apenas quantidade_estoque (estoque) e status (ativo/inativo).
ALTER TABLE produtos
  DROP COLUMN IF EXISTS imagem,
  DROP COLUMN IF EXISTS estoque,
  DROP COLUMN IF EXISTS ativo;

-- 2) Valor de compra (custo) do produto, usado no lucro do Dashboard e do Relatório.
ALTER TABLE produtos
  ADD COLUMN IF NOT EXISTS preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER preco;

-- 3) Custo gravado em cada item vendido (o lucro de vendas antigas não muda
--    se o custo do produto for alterado depois).
ALTER TABLE itens_pedido
  ADD COLUMN IF NOT EXISTS custo_unitario DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER preco_unitario;

-- 4) Permite excluir um produto que está no carrinho de alguém.
ALTER TABLE itens_carrinho
  DROP FOREIGN KEY itens_carrinho_ibfk_2;

ALTER TABLE itens_carrinho
  ADD CONSTRAINT itens_carrinho_ibfk_2
  FOREIGN KEY (produto_id) REFERENCES produtos (id) ON DELETE CASCADE;
