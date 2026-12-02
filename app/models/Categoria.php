<?php

class Categoria
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function listarAtivas(): array
    {
        $sql = "SELECT id, nome, descricao
                FROM categorias
                WHERE status = 1
                ORDER BY nome ASC";

        $consulta = $this->conexao->query($sql);

        return $consulta->fetchAll();
    }

    // Categorias ativas na ordem do menu do wireframe
    public function listarParaMenu(): array
    {
        $ordem = ['Sala de estar', 'Sala de jantar', 'Quarto', 'Decoração', 'Banheiro', 'Cozinha'];

        $categorias = $this->listarAtivas();

        usort($categorias, function ($a, $b) use ($ordem) {
            $posA = array_search($a['nome'], $ordem, true);
            $posB = array_search($b['nome'], $ordem, true);

            $posA = $posA === false ? 99 : $posA;
            $posB = $posB === false ? 99 : $posB;

            return $posA <=> $posB;
        });

        return $categorias;
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->conexao->prepare(
            "SELECT id, nome, descricao FROM categorias WHERE id = :id AND status = 1 LIMIT 1"
        );
        $stmt->execute([':id' => $id]);

        $categoria = $stmt->fetch();

        return $categoria ?: null;
    }
}
