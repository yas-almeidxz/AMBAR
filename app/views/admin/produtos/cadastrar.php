
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos | AMBAR</title>

    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<?php require __DIR__ . '/../_barra.php'; ?>


<header class="topo">
    <div class="logo">
        <h1>AMBAR</h1>
        <span>Móveis & decoração</span>
    </div>
</header>

<main class="pagina">

    <div class="titulo-pagina">
        <span></span>
        <h2>CADASTRO DE PRODUTOS</h2>
        <span></span>
    </div>

    <?php if (!empty($mensagem)): ?>
        <p class="mensagem">
            <?= htmlspecialchars($mensagem) ?>
        </p>
    <?php endif; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
<?= Csrf::campo() ?>

        <section class="bloco-formulario">

            <div class="campo">
                <label for="nome">Nome do produto:</label>
                <input type="text" id="nome" name="nome"
                       maxlength="150" required>
            </div>

            <div class="campo">
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao"
                          rows="3"></textarea>
            </div>

            <div class="linha-campos">

                <div class="campo">
                    <label for="ano_fabricacao">Ano:</label>
                    <input type="number" id="ano_fabricacao"
                           name="ano_fabricacao"
                           min="1901" max="<?= date('Y') ?>">
                </div>

                <div class="campo">
                    <label for="cor">Cor:</label>
                    <input type="text" id="cor" name="cor"
                           maxlength="60">
                </div>

                <div class="campo">
                    <label for="preco">Valor (R$):</label>
                    <input type="number" id="preco" name="preco"
                           min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="preco_custo">Valor de compra (R$):</label>
                    <input type="number" id="preco_custo" name="preco_custo"
                           min="0" step="0.01" required>
                </div>

            </div>

            <div class="linha-campos">

                <div class="campo">
                    <label for="categoria_id">Categoria:</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Selecione...</option>

                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= (int) $categoria['id'] ?>">
                                <?= htmlspecialchars($categoria['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="tipo_movel">Tipo de móvel:</label>
                    <select id="tipo_movel" name="tipo_movel" required>
                        <option value="">Selecione...</option>
                        <option value="Sofá">Sofá</option>
                        <option value="Mesa">Mesa</option>
                        <option value="Cama">Cama</option>
                        <option value="Cadeira">Cadeira</option>
                        <option value="Armário">Armário</option>
                        <option value="Estante">Estante</option>
                        <option value="Aparador">Aparador</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>

            </div>

            <div class="linha-campos">

                <div class="campo">
                    <label for="condicao">Condição:</label>
                    <select id="condicao" name="condicao" required>
                        <option value="">Selecione...</option>
                        <option value="Novo">Novo</option>
                        <option value="Seminovo">Seminovo</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="conservacao">Estado de conservação:</label>
                    <select id="conservacao" name="conservacao">
                        <option value="">Selecione...</option>
                        <option value="Excelente">Excelente</option>
                        <option value="Bom">Bom</option>
                        <option value="Regular">Regular</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="quantidade_estoque">Estoque:</label>
                    <input type="number" id="quantidade_estoque"
                           name="quantidade_estoque"
                           min="0" value="1" required>
                </div>

            </div>

        </section>

        <section class="bloco-imagens">
            <h3>Foto do Produto</h3>

            <label class="area-upload" for="imagens">
                <span class="icone-camera">＋</span>
                <span>Selecionar imagens do produto</span>
                <small>Você poderá adicionar várias fotos.</small>
            </label>

            <input type="file" id="imagens" name="imagens[]"
                   accept="image/jpeg,image/png,image/webp"
                   multiple>

            <p id="nome-arquivos">Nenhuma imagem selecionada.</p>
            <div id="preview-imagens" class="preview-imagens"></div>
        </section>

        <div class="acoes">
            <button type="submit">Cadastrar produto</button>
        </div>

    </form>

</main>

<script src="assets/js/script.js"></script>

</body>
</html>
