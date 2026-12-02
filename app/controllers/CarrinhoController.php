<?php

require_once __DIR__ . '/../models/Carrinho.php';
require_once __DIR__ . '/../models/Produto.php';

class CarrinhoController
{
    private Carrinho $carrinhoModel;
    private Produto $produtoModel;

    public function __construct(PDO $conexao)
    {
        $this->carrinhoModel = new Carrinho($conexao);
        $this->produtoModel = new Produto($conexao);
    }

    // Dados para a tela do carrinho
    public function ver(int $usuarioId): array
    {
        $carrinhoId = $this->carrinhoModel->buscarAtivoId($usuarioId);
        $linhas = $carrinhoId ? $this->carrinhoModel->listarItens($carrinhoId) : [];

        $itens = [];
        $total = 0.0;
        $quantidadeTotal = 0;
        $podeFinalizar = !empty($linhas);

        foreach ($linhas as $linha) {
            $quantidade = (int) $linha['quantidade'];
            $estoque = (int) $linha['quantidade_estoque'];
            $ativo = (int) $linha['status'] === 1 && (int) $linha['categoria_status'] === 1;

            $aviso = '';

            if (!$ativo || $estoque < 1) {
                $aviso = 'Produto indisponível. Remova do carrinho para continuar.';
            } elseif ($quantidade > $estoque) {
                $aviso = 'Só restam ' . $estoque . ' unidade(s). Ajuste a quantidade.';
            }

            if ($aviso !== '') {
                $podeFinalizar = false;
            }

            $linha['subtotal'] = round((float) $linha['preco'] * $quantidade, 2);
            $linha['aviso'] = $aviso;

            $total += $linha['subtotal'];
            $quantidadeTotal += $quantidade;

            $itens[] = $linha;
        }

        return [
            'itens'           => $itens,
            'total'           => round($total, 2),
            'quantidadeTotal' => $quantidadeTotal,
            'podeFinalizar'   => $podeFinalizar,
        ];
    }

    public function adicionar(int $usuarioId, int $produtoId, int $quantidade): array
    {
        if ($produtoId < 1 || $quantidade < 1 || $quantidade > 99) {
            return ['sucesso' => false, 'mensagem' => 'Quantidade inválida.'];
        }

        $produto = $this->produtoModel->buscarParaVitrine($produtoId);

        if (!$produto) {
            return ['sucesso' => false, 'mensagem' => 'Esse produto não está disponível.'];
        }

        $estoque = (int) $produto['quantidade_estoque'];

        if ($estoque < 1) {
            return ['sucesso' => false, 'mensagem' => 'Esse produto está esgotado.'];
        }

        $carrinhoId = $this->carrinhoModel->obterOuCriarAtivo($usuarioId);
        $jaNoCarrinho = $this->carrinhoModel->quantidadeDoProduto($carrinhoId, $produtoId);

        if ($jaNoCarrinho + $quantidade > $estoque) {
            $restante = max(0, $estoque - $jaNoCarrinho);

            $mensagem = $restante > 0
                ? 'Você já tem ' . $jaNoCarrinho . ' no carrinho. Só é possível adicionar mais ' . $restante . '.'
                : 'Você já tem todas as unidades disponíveis no carrinho.';

            return ['sucesso' => false, 'mensagem' => $mensagem];
        }

        $this->carrinhoModel->adicionar($carrinhoId, $produtoId, $quantidade);

        return ['sucesso' => true, 'mensagem' => 'Produto adicionado ao carrinho.'];
    }

    public function atualizar(int $usuarioId, int $produtoId, int $quantidade): array
    {
        $carrinhoId = $this->carrinhoModel->buscarAtivoId($usuarioId);

        if ($carrinhoId === null || $produtoId < 1) {
            return ['sucesso' => false, 'mensagem' => 'Item não encontrado no carrinho.'];
        }

        if ($quantidade < 1) {
            $this->carrinhoModel->remover($carrinhoId, $produtoId);
            return ['sucesso' => true, 'mensagem' => 'Item removido do carrinho.'];
        }

        $produto = $this->produtoModel->buscarParaVitrine($produtoId);

        if (!$produto) {
            return ['sucesso' => false, 'mensagem' => 'Produto indisponível. Remova-o do carrinho.'];
        }

        $estoque = (int) $produto['quantidade_estoque'];

        if ($quantidade > $estoque) {
            return ['sucesso' => false, 'mensagem' => 'Só há ' . $estoque . ' unidade(s) disponível(is) desse produto.'];
        }

        $this->carrinhoModel->definirQuantidade($carrinhoId, $produtoId, $quantidade);

        return ['sucesso' => true, 'mensagem' => 'Carrinho atualizado.'];
    }

    public function remover(int $usuarioId, int $produtoId): array
    {
        $carrinhoId = $this->carrinhoModel->buscarAtivoId($usuarioId);

        if ($carrinhoId === null || $produtoId < 1) {
            return ['sucesso' => false, 'mensagem' => 'Item não encontrado no carrinho.'];
        }

        $this->carrinhoModel->remover($carrinhoId, $produtoId);

        return ['sucesso' => true, 'mensagem' => 'Item removido do carrinho.'];
    }
}
