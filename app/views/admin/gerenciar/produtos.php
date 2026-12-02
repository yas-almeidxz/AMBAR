<?php require __DIR__ . '/../_barra.php'; ?>
<?php

$formatarPreco = function ($preco) {
    return 'R$ ' . number_format((float) $preco, 2, ',', '.');
};

?>

<link rel="stylesheet" href="assets/css/admin.css">

<main class="gerenciar-produtos">

    <h1>Gerenciar produtos</h1>

    <p>Confira os produtos cadastrados na AMBAR.</p>

    <a href="index.php?pagina=cadastro-produto">
        + Cadastrar novo produto
    </a>

    <?php if (empty($produtos)): ?>

        <p>Nenhum produto cadastrado ainda.</p>

    <?php else: ?>

        <div class="tabela-responsiva">

            <table>

                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Condição</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($produtos as $produto): ?>

                        <tr>

                            <!-- Nome do produto -->
                            <td>
                                <?= htmlspecialchars($produto['nome']) ?>
                            </td>

                            <!-- Categoria -->
                            <td>
                                <?= htmlspecialchars($produto['categoria']) ?>
                            </td>

                            <!-- Preço -->
                            <td>
                                <?= $formatarPreco($produto['preco']) ?>
                            </td>

                            <!-- Condição -->
                            <td>
                                <?= htmlspecialchars($produto['condicao']) ?>
                            </td>

                            <!-- Estoque -->
                            <td>
                                <?= (int) $produto['quantidade_estoque'] ?>
                            </td>

                            <!-- Status -->
                            <td>
                                <?= (int) $produto['status'] === 1
                                    ? 'Ativo'
                                    : 'Inativo' ?>
                            </td>

                            <!-- Ações -->
                            <td class="acoes-produto">

                                <!-- Editar -->
                                <a
                                    href="index.php?pagina=editar-produto&id=<?= (int) $produto['id'] ?>"
                                    class="btn-editar"
                                >
                                    Editar
                                </a>

                                <!-- Ativar ou desativar -->
                                <form
                                    method="POST"
                                    action="index.php?pagina=alterar-status"
                                    style="display: inline;"
                                >
<?= Csrf::campo() ?>

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $produto['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn-status"
                                    >
                                        <?= (int) $produto['status'] === 1
                                            ? 'Desativar'
                                            : 'Ativar' ?>
                                    </button>

                                </form>

                                <!-- Excluir -->
                                <form
                                    method="POST"
                                    action="index.php?pagina=excluir-produto"
                                    style="display: inline;"
                                    onsubmit="return confirm('Tem certeza que deseja excluir este produto?');"
                                >
<?= Csrf::campo() ?>

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $produto['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn-excluir"
                                    >
                                        Excluir
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</main>
