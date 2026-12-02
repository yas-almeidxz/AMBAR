<?php

class Pedido
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    /**
     * Transforma o carrinho em pedido, tudo ou nada (transação):
     * confere estoque, grava pedido e itens, baixa o estoque e fecha o carrinho.
     */
    public function criarDoCarrinho(int $usuarioId, int $carrinhoId, array $entrega): array
    {
        try {
            $this->conexao->beginTransaction();

            // FOR UPDATE trava as linhas até o fim da transação (evita vender o mesmo estoque 2x)
            $stmt = $this->conexao->prepare("
                SELECT
                    ic.produto_id,
                    ic.quantidade,
                    p.nome,
                    p.preco,
                    p.preco_custo,
                    p.quantidade_estoque,
                    p.status,
                    c.status AS categoria_status
                FROM itens_carrinho ic
                INNER JOIN produtos p ON p.id = ic.produto_id
                INNER JOIN categorias c ON c.id = p.categoria_id
                WHERE ic.carrinho_id = :carrinho_id
                FOR UPDATE
            ");
            $stmt->execute([':carrinho_id' => $carrinhoId]);
            $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($itens)) {
                $this->conexao->rollBack();
                return ['sucesso' => false, 'mensagem' => 'Seu carrinho está vazio.'];
            }

            $total = 0.0;

            foreach ($itens as $indice => $item) {
                $disponivel = (int) $item['status'] === 1
                    && (int) $item['categoria_status'] === 1
                    && (int) $item['quantidade_estoque'] >= (int) $item['quantidade'];

                if (!$disponivel) {
                    $this->conexao->rollBack();
                    return [
                        'sucesso'  => false,
                        'mensagem' => 'O produto "' . $item['nome'] . '" não está mais disponível na quantidade escolhida. Ajuste o carrinho.',
                    ];
                }

                $itens[$indice]['subtotal'] = round((float) $item['preco'] * (int) $item['quantidade'], 2);
                $total += $itens[$indice]['subtotal'];
            }

            $total = round($total, 2);

            $stmtPedido = $this->conexao->prepare("
                INSERT INTO pedidos
                    (usuario_id, total, status, nome_destinatario, cep, endereco, numero, complemento, bairro, cidade, estado)
                VALUES
                    (:usuario_id, :total, 'Em preparação', :nome, :cep, :endereco, :numero, :complemento, :bairro, :cidade, :estado)
            ");
            $stmtPedido->execute([
                ':usuario_id'  => $usuarioId,
                ':total'       => $total,
                ':nome'        => $entrega['nome_destinatario'],
                ':cep'         => $entrega['cep'],
                ':endereco'    => $entrega['endereco'],
                ':numero'      => $entrega['numero'],
                ':complemento' => $entrega['complemento'] !== '' ? $entrega['complemento'] : null,
                ':bairro'      => $entrega['bairro'],
                ':cidade'      => $entrega['cidade'],
                ':estado'      => $entrega['estado'],
            ]);

            $pedidoId = (int) $this->conexao->lastInsertId();

            $stmtItem = $this->conexao->prepare("
                INSERT INTO itens_pedido
                    (pedido_id, produto_id, nome_produto, quantidade, preco_unitario, custo_unitario, subtotal)
                VALUES
                    (:pedido_id, :produto_id, :nome_produto, :quantidade, :preco_unitario, :custo_unitario, :subtotal)
            ");

            $stmtEstoque = $this->conexao->prepare("
                UPDATE produtos
                SET quantidade_estoque = quantidade_estoque - :quantidade
                WHERE id = :produto_id AND quantidade_estoque >= :quantidade_minima
            ");

            foreach ($itens as $item) {
                $stmtItem->execute([
                    ':pedido_id'      => $pedidoId,
                    ':produto_id'     => (int) $item['produto_id'],
                    ':nome_produto'   => $item['nome'],
                    ':quantidade'     => (int) $item['quantidade'],
                    ':preco_unitario' => $item['preco'],
                    ':custo_unitario' => $item['preco_custo'],
                    ':subtotal'       => $item['subtotal'],
                ]);

                $stmtEstoque->execute([
                    ':quantidade'        => (int) $item['quantidade'],
                    ':produto_id'        => (int) $item['produto_id'],
                    ':quantidade_minima' => (int) $item['quantidade'],
                ]);

                if ($stmtEstoque->rowCount() !== 1) {
                    $this->conexao->rollBack();
                    return ['sucesso' => false, 'mensagem' => 'Estoque insuficiente. Ajuste o carrinho e tente novamente.'];
                }
            }

            $stmtCarrinho = $this->conexao->prepare("
                UPDATE carrinhos SET status = 'Finalizado'
                WHERE id = :carrinho_id AND usuario_id = :usuario_id
            ");
            $stmtCarrinho->execute([':carrinho_id' => $carrinhoId, ':usuario_id' => $usuarioId]);

            $this->conexao->commit();

            return ['sucesso' => true, 'mensagem' => 'Pedido realizado!', 'pedido_id' => $pedidoId];

        } catch (Throwable $erro) {
            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }

            error_log('Erro ao finalizar pedido: ' . $erro->getMessage());

            return ['sucesso' => false, 'mensagem' => 'Não foi possível finalizar o pedido agora. Tente novamente.'];
        }
    }

    // Pedido do usuário (null se não existir ou for de outra pessoa)
    public function buscarDoUsuario(int $pedidoId, int $usuarioId): ?array
    {
        $stmt = $this->conexao->prepare("
            SELECT * FROM pedidos
            WHERE id = :id AND usuario_id = :usuario_id
            LIMIT 1
        ");
        $stmt->execute([':id' => $pedidoId, ':usuario_id' => $usuarioId]);

        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        return $pedido ?: null;
    }

    public function listarItens(int $pedidoId): array
    {
        $stmt = $this->conexao->prepare("
            SELECT nome_produto, quantidade, preco_unitario, subtotal
            FROM itens_pedido
            WHERE pedido_id = :pedido_id
            ORDER BY id ASC
        ");
        $stmt->execute([':pedido_id' => $pedidoId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
