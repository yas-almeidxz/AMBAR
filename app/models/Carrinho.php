<?php

class Carrinho
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    // Id do carrinho ativo do usuário (null se ele ainda não tem)
    public function buscarAtivoId(int $usuarioId): ?int
    {
        $stmt = $this->conexao->prepare("
            SELECT id
            FROM carrinhos
            WHERE usuario_id = :usuario_id AND status = 'Ativo'
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->execute([':usuario_id' => $usuarioId]);

        $id = $stmt->fetchColumn();

        return $id ? (int) $id : null;
    }

    // Retorna o carrinho ativo; se não existir, cria um
    public function obterOuCriarAtivo(int $usuarioId): int
    {
        $existente = $this->buscarAtivoId($usuarioId);

        if ($existente !== null) {
            return $existente;
        }

        $stmt = $this->conexao->prepare("
            INSERT INTO carrinhos (usuario_id, status) VALUES (:usuario_id, 'Ativo')
        ");
        $stmt->execute([':usuario_id' => $usuarioId]);

        return (int) $this->conexao->lastInsertId();
    }

    public function listarItens(int $carrinhoId): array
    {
        $stmt = $this->conexao->prepare("
            SELECT
                ic.produto_id,
                ic.quantidade,
                p.nome,
                p.preco,
                p.quantidade_estoque,
                p.status,
                c.status AS categoria_status,
                (
                    SELECT i.caminho_imagem
                    FROM imagens_produtos i
                    WHERE i.produto_id = p.id
                    ORDER BY i.imagem_principal DESC, i.id ASC
                    LIMIT 1
                ) AS imagem
            FROM itens_carrinho ic
            INNER JOIN produtos p ON p.id = ic.produto_id
            INNER JOIN categorias c ON c.id = p.categoria_id
            WHERE ic.carrinho_id = :carrinho_id
            ORDER BY ic.adicionado_em ASC, ic.id ASC
        ");
        $stmt->execute([':carrinho_id' => $carrinhoId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function quantidadeDoProduto(int $carrinhoId, int $produtoId): int
    {
        $stmt = $this->conexao->prepare("
            SELECT quantidade
            FROM itens_carrinho
            WHERE carrinho_id = :carrinho_id AND produto_id = :produto_id
        ");
        $stmt->execute([':carrinho_id' => $carrinhoId, ':produto_id' => $produtoId]);

        return (int) $stmt->fetchColumn();
    }

    // Soma a quantidade ao item (cria o item se ainda não existir)
    public function adicionar(int $carrinhoId, int $produtoId, int $quantidade): void
    {
        $stmt = $this->conexao->prepare("
            INSERT INTO itens_carrinho (carrinho_id, produto_id, quantidade)
            VALUES (:carrinho_id, :produto_id, :quantidade)
            ON DUPLICATE KEY UPDATE quantidade = quantidade + :quantidade_extra
        ");
        $stmt->execute([
            ':carrinho_id'      => $carrinhoId,
            ':produto_id'       => $produtoId,
            ':quantidade'       => $quantidade,
            ':quantidade_extra' => $quantidade,
        ]);
    }

    public function definirQuantidade(int $carrinhoId, int $produtoId, int $quantidade): void
    {
        $stmt = $this->conexao->prepare("
            UPDATE itens_carrinho
            SET quantidade = :quantidade
            WHERE carrinho_id = :carrinho_id AND produto_id = :produto_id
        ");
        $stmt->execute([
            ':quantidade'  => $quantidade,
            ':carrinho_id' => $carrinhoId,
            ':produto_id'  => $produtoId,
        ]);
    }

    public function remover(int $carrinhoId, int $produtoId): void
    {
        $stmt = $this->conexao->prepare("
            DELETE FROM itens_carrinho
            WHERE carrinho_id = :carrinho_id AND produto_id = :produto_id
        ");
        $stmt->execute([':carrinho_id' => $carrinhoId, ':produto_id' => $produtoId]);
    }

    // Total de unidades no carrinho ativo (número mostrado no cabeçalho)
    public function contarItens(int $usuarioId): int
    {
        $stmt = $this->conexao->prepare("
            SELECT COALESCE(SUM(ic.quantidade), 0)
            FROM itens_carrinho ic
            INNER JOIN carrinhos c ON c.id = ic.carrinho_id
            WHERE c.usuario_id = :usuario_id AND c.status = 'Ativo'
        ");
        $stmt->execute([':usuario_id' => $usuarioId]);

        return (int) $stmt->fetchColumn();
    }
}
