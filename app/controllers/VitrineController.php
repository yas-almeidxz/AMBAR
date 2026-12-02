<?php

require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Categoria.php';

class VitrineController
{
    private Produto $produtoModel;
    private Categoria $categoriaModel;

    public function __construct(PDO $conexao)
    {
        $this->produtoModel = new Produto($conexao);
        $this->categoriaModel = new Categoria($conexao);
    }

    // Produtos de uma categoria (null se a categoria não existir ou estiver inativa)
    public function categoria(int $id, string $busca = ''): ?array
    {
        $categoria = $this->categoriaModel->buscarPorId($id);

        if (!$categoria) {
            return null;
        }

        return [
            'categoria' => $categoria,
            'produtos'  => $this->produtoModel->listarVitrine($id, $busca),
        ];
    }

    public function busca(string $busca): array
    {
        return $this->produtoModel->listarVitrine(null, $busca);
    }

    // Últimos produtos cadastrados
    public function novidades(string $busca = ''): array
    {
        return $this->produtoModel->listarVitrine(null, $busca, 12);
    }

    // Produto com todas as imagens (null se não existir ou estiver inativo)
    public function detalhe(int $id): ?array
    {
        $produto = $this->produtoModel->buscarParaVitrine($id);

        if (!$produto) {
            return null;
        }

        $produto['imagens'] = $this->produtoModel->listarImagens($id);

        return $produto;
    }
}
