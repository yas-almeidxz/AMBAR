<?php

class Produto
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    // Cadastrar produto e suas imagens
    public function cadastrar(array $dados, array $imagens = []): int
    {
        try {
            $this->conexao->beginTransaction();

            $sql = "INSERT INTO produtos (
                        categoria_id,
                        nome,
                        descricao,
                        preco,
                        preco_custo,
                        condicao,
                        conservacao,
                        tipo_movel,
                        cor,
                        ano_fabricacao,
                        quantidade_estoque,
                        status
                    ) VALUES (
                        :categoria_id,
                        :nome,
                        :descricao,
                        :preco,
                        :preco_custo,
                        :condicao,
                        :conservacao,
                        :tipo_movel,
                        :cor,
                        :ano_fabricacao,
                        :quantidade_estoque,
                        1
                    )";

            $consulta = $this->conexao->prepare($sql);

            $consulta->execute([
                ':categoria_id' => $dados['categoria_id'],
                ':nome' => $dados['nome'],
                ':descricao' => $dados['descricao'] ?: null,
                ':preco' => $dados['preco'],
                ':preco_custo' => $dados['preco_custo'],
                ':condicao' => $dados['condicao'],
                ':conservacao' => $dados['conservacao'] ?: null,
                ':tipo_movel' => $dados['tipo_movel'],
                ':cor' => $dados['cor'] ?: null,
                ':ano_fabricacao' => $dados['ano_fabricacao'] ?: null,
                ':quantidade_estoque' => $dados['quantidade_estoque']
            ]);

            $produtoId = (int) $this->conexao->lastInsertId();

            // Salvar os caminhos das imagens
            if (!empty($imagens)) {

                $sqlImagem = "INSERT INTO imagens_produtos
                              (produto_id, caminho_imagem, imagem_principal)
                              VALUES (:produto_id, :caminho, :principal)";

                $consultaImagem = $this->conexao->prepare($sqlImagem);

                foreach ($imagens as $indice => $caminho) {
                    $consultaImagem->execute([
                        ':produto_id' => $produtoId,
                        ':caminho' => $caminho,
                        ':principal' => $indice === 0 ? 1 : 0
                    ]);
                   
                }
            }

            

            $this->conexao->commit();

            return $produtoId;

        } catch (Throwable $erro) {

            if ($this->conexao->inTransaction()) {
                $this->conexao->rollBack();
            }

            throw $erro;
        }
    }
    public function listarTodos(): array
{
    $sql = "
        SELECT
            p.id,
            p.nome,
            p.preco,
            p.condicao,
            p.tipo_movel,
            p.quantidade_estoque,
            p.status,
            c.nome AS categoria
        FROM produtos p
        INNER JOIN categorias c
            ON c.id = p.categoria_id
        ORDER BY p.id DESC
    ";

  $stmt = $this->conexao->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function buscarPorId(int $id): ?array
{
    $sql = "
        SELECT *
        FROM produtos
        WHERE id = :id
        LIMIT 1
    ";

    $stmt = $this->conexao->prepare($sql);
    $stmt->execute([':id' => $id]);

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    return $produto ?: null;
}

public function atualizar(int $id, array $dados): bool
{
    $sql = "
        UPDATE produtos SET
            categoria_id = :categoria_id,
            nome = :nome,
            descricao = :descricao,
            preco = :preco,
            preco_custo = :preco_custo,
            condicao = :condicao,
            conservacao = :conservacao,
            tipo_movel = :tipo_movel,
            cor = :cor,
            ano_fabricacao = :ano_fabricacao,
            quantidade_estoque = :quantidade_estoque
        WHERE id = :id
    ";

    $stmt = $this->conexao->prepare($sql);

    return $stmt->execute([
        ':categoria_id' => $dados['categoria_id'],
        ':nome' => $dados['nome'],
        ':descricao' => $dados['descricao'] ?: null,
        ':preco' => $dados['preco'],
        ':preco_custo' => $dados['preco_custo'],
        ':condicao' => $dados['condicao'],
        ':conservacao' => $dados['conservacao'] ?: null,
        ':tipo_movel' => $dados['tipo_movel'],
        ':cor' => $dados['cor'] ?: null,
        ':ano_fabricacao' => $dados['ano_fabricacao'] ?: null,
        ':quantidade_estoque' => $dados['quantidade_estoque'],
        ':id' => $id
    ]);
}

public function alterarStatus(int $id): bool
{
    $sql = "
        UPDATE produtos
        SET status = CASE
            WHEN status = 1 THEN 0
            ELSE 1
        END
        WHERE id = :id
    ";

    $stmt = $this->conexao->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}

public function excluir(int $id): bool
{
    $sql = "
        DELETE FROM produtos
        WHERE id = :id
    ";

    $stmt = $this->conexao->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}


    // =====================================================
    // VITRINE (área pública)
    // =====================================================

    // Lista produtos ativos, com estoque e de categoria ativa
    public function listarVitrine(?int $categoriaId = null, string $busca = '', ?int $limite = null): array
    {
        $sql = "
            SELECT
                p.id,
                p.nome,
                p.preco,
                p.condicao,
                p.conservacao,
                p.quantidade_estoque,
                c.nome AS categoria,
                (
                    SELECT i.caminho_imagem
                    FROM imagens_produtos i
                    WHERE i.produto_id = p.id
                    ORDER BY i.imagem_principal DESC, i.id ASC
                    LIMIT 1
                ) AS imagem
            FROM produtos p
            INNER JOIN categorias c ON c.id = p.categoria_id
            WHERE p.status = 1
              AND p.quantidade_estoque > 0
              AND c.status = 1
        ";

        $parametros = [];

        if ($categoriaId !== null) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $parametros[':categoria_id'] = $categoriaId;
        }

        $busca = trim($busca);

        if ($busca !== '') {
            $termo = '%' . addcslashes($busca, '%_\\') . '%';

            $sql .= " AND (
                p.nome LIKE :busca1
                OR p.descricao LIKE :busca2
                OR p.tipo_movel LIKE :busca3
                OR p.cor LIKE :busca4
            )";

            $parametros[':busca1'] = $termo;
            $parametros[':busca2'] = $termo;
            $parametros[':busca3'] = $termo;
            $parametros[':busca4'] = $termo;
        }

        $sql .= " ORDER BY p.data_cadastro DESC, p.id DESC";

        if ($limite !== null) {
            $sql .= " LIMIT " . (int) $limite;
        }

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Produto para a página de detalhes (precisa estar ativo)
    public function buscarParaVitrine(int $id): ?array
    {
        $stmt = $this->conexao->prepare("
            SELECT p.*, c.nome AS categoria
            FROM produtos p
            INNER JOIN categorias c ON c.id = p.categoria_id
            WHERE p.id = :id
              AND p.status = 1
              AND c.status = 1
            LIMIT 1
        ");

        $stmt->execute([':id' => $id]);

        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        return $produto ?: null;
    }

    public function listarImagens(int $produtoId): array
    {
        $stmt = $this->conexao->prepare("
            SELECT caminho_imagem, imagem_principal
            FROM imagens_produtos
            WHERE produto_id = :id
            ORDER BY imagem_principal DESC, id ASC
        ");

        $stmt->execute([':id' => $produtoId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
