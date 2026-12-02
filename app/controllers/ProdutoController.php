<?php

require_once __DIR__ . '/../models/Produto.php';
require_once __DIR__ . '/../models/Categoria.php';
require_once __DIR__ . '/../helpers/UploadImagem.php';

class ProdutoController
{
    private Produto $produtoModel;
    private Categoria $categoriaModel;
    private UploadImagem $uploadImagem;

    public function __construct(PDO $conexao)
    {
        $this->produtoModel = new Produto($conexao);
        $this->categoriaModel = new Categoria($conexao);
        $this->uploadImagem = new UploadImagem();
    }

    public function formulario(): array
    {
        return $this->categoriaModel->listarAtivas();
    }

    public function cadastrar(array $dados, array $arquivos = []): array
    {
        $nome = trim($dados['nome'] ?? '');

        $categoriaId = filter_var(
            $dados['categoria_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $preco = str_replace(',', '.', trim($dados['preco'] ?? ''));
        $custo = str_replace(',', '.', trim((string) ($dados['preco_custo'] ?? '')));

        $condicao = $dados['condicao'] ?? '';
        $conservacao = $dados['conservacao'] ?? '';
        $tipoMovel = trim($dados['tipo_movel'] ?? '');

        $quantidade = filter_var(
            $dados['quantidade_estoque'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $nome === '' ||
            !$categoriaId ||
            !is_numeric($preco) ||
            (float) $preco <= 0 ||
            !is_numeric($custo) ||
            (float) $custo < 0 ||
            !in_array($condicao, ['Novo', 'Seminovo'], true) ||
            $tipoMovel === '' ||
            $quantidade === false ||
            $quantidade < 0
        ) {
            return [
                'sucesso' => false,
                'mensagem' => 'Confira os campos obrigatórios.'
            ];
        }

        if (
            $conservacao !== '' &&
            !in_array($conservacao, ['Excelente', 'Bom', 'Regular'], true)
        ) {
            return [
                'sucesso' => false,
                'mensagem' => 'Estado de conservação inválido.'
            ];
        }

        if ($condicao === 'Novo') {
            $conservacao = '';
        }

        $ano = trim($dados['ano_fabricacao'] ?? '');

        if ($ano !== '' && (
            !ctype_digit($ano) ||
            (int) $ano < 1901 ||
            (int) $ano > (int) date('Y')
        )) {
            return [
                'sucesso' => false,
                'mensagem' => 'Ano de fabricação inválido.'
            ];
        }

        // Verifica se a categoria existe e está ativa
$categoriasAtivas = $this->categoriaModel->listarAtivas();

$idsCategorias = array_map(
    'intval',
    array_column($categoriasAtivas, 'id')
);

if (!in_array((int) $categoriaId, $idsCategorias, true)) {
    return [
        'sucesso' => false,
        'mensagem' => 'Selecione uma categoria válida.'
    ];
}

        $produto = [
            'categoria_id' => $categoriaId,
            'nome' => $nome,
            'descricao' => trim($dados['descricao'] ?? ''),
            'preco' => (float) $preco,
            'preco_custo' => (float) $custo,
            'condicao' => $condicao,
            'conservacao' => $conservacao,
            'tipo_movel' => $tipoMovel,
            'cor' => trim($dados['cor'] ?? ''),
            'ano_fabricacao' => $ano,
            'quantidade_estoque' => $quantidade
        ];

        $imagensSalvas = [];

        try {
            // Salva e valida as imagens
            if (!empty($arquivos)) {
                $imagensSalvas = $this->uploadImagem->salvar($arquivos);
            }

            // Cadastra produto e caminhos das imagens
            $id = $this->produtoModel->cadastrar(
                $produto,
                $imagensSalvas
            );

            return [
                'sucesso' => true,
                'mensagem' => 'Produto cadastrado com sucesso!',
                'produto_id' => $id
            ];

        } catch (Throwable $erro) {

            // Remove imagens se o cadastro falhar
            $this->uploadImagem->excluir($imagensSalvas);

            error_log($erro->getMessage());

            return [
                'sucesso' => false,
                'mensagem' => 'Não foi possível cadastrar o produto. Confira os dados e as imagens.'
            ];
        }
    }

    public function listar(): array
{
    return $this->produtoModel->listarTodos();
}

public function buscarPorId(int $id): ?array
{
    return $this->produtoModel->buscarPorId($id);
}


public function atualizar(int $id, array $dados): array
{
    // Verifica se o produto existe
    $produtoAtual = $this->produtoModel->buscarPorId($id);

    if (!$produtoAtual) {
        return [
            'sucesso' => false,
            'mensagem' => 'Produto não encontrado.'
        ];
    }

    $nome = trim($dados['nome'] ?? '');
    $categoriaId = filter_var(
        $dados['categoria_id'] ?? null,
        FILTER_VALIDATE_INT
    );
    $preco = $dados['preco'] ?? '';
    $custo = str_replace(',', '.', trim((string) ($dados['preco_custo'] ?? '')));
    $tipoMovel = trim($dados['tipo_movel'] ?? '');
    $condicao = $dados['condicao'] ?? '';
    $estoque = filter_var(
        $dados['quantidade_estoque'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $nome === '' ||
        !$categoriaId ||
        !is_numeric($preco) ||
        (float) $preco <= 0 ||
            !is_numeric($custo) ||
            (float) $custo < 0 ||
        $tipoMovel === '' ||
        !in_array($condicao, ['Novo', 'Seminovo'], true) ||
        $estoque === false ||
        $estoque < 0
    ) {
        return [
            'sucesso' => false,
            'mensagem' => 'Confira os campos obrigatórios.'
        ];
    }

    $categoriasAtivas = $this->categoriaModel->listarAtivas();
    $idsCategorias = array_map(
        'intval',
        array_column($categoriasAtivas, 'id')
    );

    if (!in_array((int) $categoriaId, $idsCategorias, true)) {
        return [
            'sucesso' => false,
            'mensagem' => 'Selecione uma categoria válida.'
        ];
    }

    $conservacao = $dados['conservacao'] ?? '';

    if ($condicao === 'Novo') {
        $conservacao = null;
    } elseif (
        !in_array($conservacao, ['Excelente', 'Bom', 'Regular'], true)
        && $conservacao !== ''
    ) {
        return [
            'sucesso' => false,
            'mensagem' => 'Conservação inválida.'
        ];
    }

    $ano = $dados['ano_fabricacao'] ?? '';

    if (
        $ano !== '' &&
        (!ctype_digit((string) $ano) ||
        (int) $ano < 1901 ||
        (int) $ano > (int) date('Y'))
    ) {
        return [
            'sucesso' => false,
            'mensagem' => 'Ano de fabricação inválido.'
        ];
    }

    $dadosAtualizados = [
        'nome' => $nome,
        'categoria_id' => (int) $categoriaId,
        'preco' => (float) $preco,
            'preco_custo' => (float) $custo,
        'tipo_movel' => $tipoMovel,
        'condicao' => $condicao,
        'conservacao' => $conservacao ?: null,
        'descricao' => trim($dados['descricao'] ?? ''),
        'cor' => trim($dados['cor'] ?? ''),
        'ano_fabricacao' => $ano !== '' ? (int) $ano : null,
        'quantidade_estoque' => $estoque
    ];

    try {
        $this->produtoModel->atualizar($id, $dadosAtualizados);

        return [
            'sucesso' => true,
            'mensagem' => 'Produto atualizado com sucesso!'
        ];
    } catch (Throwable $erro) {
        error_log($erro->getMessage());

        return [
            'sucesso' => false,
            'mensagem' => 'Não foi possível atualizar o produto.'
        ];
    }
}
public function alterarStatus(int $id): array
{
    $produto = $this->produtoModel->buscarPorId($id);

    if (!$produto) {
        return [
            'sucesso' => false,
            'mensagem' => 'Produto não encontrado.'
        ];
    }

    try {
        $this->produtoModel->alterarStatus($id);

        return [
            'sucesso' => true,
            'mensagem' => 'Status do produto alterado com sucesso!'
        ];

    } catch (Throwable $erro) {
        error_log($erro->getMessage());

        return [
            'sucesso' => false,
            'mensagem' => 'Não foi possível alterar o status.'
        ];
    }
}

public function excluir(int $id): array
{
    $produto = $this->produtoModel->buscarPorId($id);

    if (!$produto) {
        return [
            'sucesso' => false,
            'mensagem' => 'Produto não encontrado.'
        ];
    }

    try {
        $caminhos = array_column($this->produtoModel->listarImagens($id), 'caminho_imagem');

        $this->produtoModel->excluir($id);

        // Remove as fotos do disco (as linhas do banco saem por CASCADE)
        $this->uploadImagem->excluir($caminhos);

        return [
            'sucesso' => true,
            'mensagem' => 'Produto excluído com sucesso!'
        ];

    } catch (Throwable $erro) {
        error_log($erro->getMessage());

        return [
            'sucesso' => false,
            'mensagem' => 'Não foi possível excluir o produto.'
        ];
    }
}

}
