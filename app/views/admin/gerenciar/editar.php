<?php require __DIR__ . '/../_barra.php'; ?>

<main class="gerenciar-produtos">
    <h1>Editar produto</h1>

    <?php if (!empty($mensagem)): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST">
<?= Csrf::campo() ?>

        <label>Nome do produto</label>
        <input
            type="text"
            name="nome"
            value="<?= htmlspecialchars($produto['nome']) ?>"
            required
        >

        <label>Descrição</label>
        <textarea name="descricao"><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>

        <label>Preço</label>
        <input
            type="number"
            name="preco"
            step="0.01"
            min="0.01"
            value="<?= htmlspecialchars($produto['preco']) ?>"
            required
        >

        <label>Valor de compra (custo)</label>
        <input
            type="number"
            name="preco_custo"
            step="0.01"
            min="0"
            value="<?= htmlspecialchars((string) ($produto['preco_custo'] ?? '0')) ?>"
            required
        >

        <label>Categoria</label>
        <select name="categoria_id" required>
            <?php foreach ($categorias as $categoria): ?>
                <option
                    value="<?= (int) $categoria['id'] ?>"
                    <?= (int) $produto['categoria_id'] === (int) $categoria['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($categoria['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tipo de móvel</label>
        <input
            type="text"
            name="tipo_movel"
            value="<?= htmlspecialchars($produto['tipo_movel']) ?>"
            required
        >

        <label>Condição</label>
        <select name="condicao" required>
            <option value="Novo" <?= $produto['condicao'] === 'Novo' ? 'selected' : '' ?>>Novo</option>
            <option value="Seminovo" <?= $produto['condicao'] === 'Seminovo' ? 'selected' : '' ?>>Seminovo</option>
        </select>

        <label>Conservação</label>
        <select name="conservacao">
            <option value="">Não informado</option>
            <option value="Excelente" <?= $produto['conservacao'] === 'Excelente' ? 'selected' : '' ?>>Excelente</option>
            <option value="Bom" <?= $produto['conservacao'] === 'Bom' ? 'selected' : '' ?>>Bom</option>
            <option value="Regular" <?= $produto['conservacao'] === 'Regular' ? 'selected' : '' ?>>Regular</option>
        </select>

        <label>Cor</label>
        <input
            type="text"
            name="cor"
            value="<?= htmlspecialchars($produto['cor'] ?? '') ?>"
        >

        <label>Ano de fabricação</label>
        <input
            type="number"
            name="ano_fabricacao"
            min="1901"
            max="<?= date('Y') ?>"
            value="<?= htmlspecialchars((string) ($produto['ano_fabricacao'] ?? '')) ?>"
        >

        <label>Quantidade em estoque</label>
        <input
            type="number"
            name="quantidade_estoque"
            min="0"
            step="1"
            value="<?= (int) $produto['quantidade_estoque'] ?>"
            required
        >

        <button type="submit">Salvar alterações</button>

        <a href="index.php?pagina=gerenciar-produtos">
            Voltar
        </a>

    </form>
</main>
