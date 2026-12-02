<?php
$imagens   = $produto['imagens'] ?? [];
$estoque   = (int) $produto['quantidade_estoque'];
$ehNovo    = ($produto['condicao'] === 'Novo');
$principal = $imagens[0]['caminho_imagem'] ?? null;
?>
<section class="container secao">

    <p class="trilha">
        <a href="index.php">Home</a> /
        <a href="index.php?pagina=categoria&amp;id=<?= (int) $produto['categoria_id'] ?>"><?= e($produto['categoria']) ?></a> /
        <?= e($produto['nome']) ?>
    </p>

    <div class="produto">

        <!-- Galeria -->
        <div class="produto__galeria">
            <div class="produto__imagem">
                <?php if ($principal): ?>
                    <img id="imagem-principal" src="<?= e($principal) ?>" alt="<?= e($produto['nome']) ?>">
                <?php else: ?>
                    <span class="sem-foto sem-foto--grande">Sem foto</span>
                <?php endif; ?>
            </div>

            <?php if (count($imagens) > 1): ?>
                <div class="produto__miniaturas">
                    <?php foreach ($imagens as $indice => $imagem): ?>
                        <button type="button"
                                class="miniatura<?= $indice === 0 ? ' ativa' : '' ?>"
                                data-galeria-miniatura
                                data-src="<?= e($imagem['caminho_imagem']) ?>"
                                aria-label="Ver foto <?= $indice + 1 ?>">
                            <img src="<?= e($imagem['caminho_imagem']) ?>" alt="">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Informações -->
        <div class="produto__info">
            <h1 class="produto__nome"><?= e($produto['nome']) ?></h1>

            <p class="produto__preco"><?= e(preco($produto['preco'])) ?></p>

            <p class="produto__selos">
                <span class="selo"><?= e($produto['condicao']) ?></span>
                <?php if (!$ehNovo && !empty($produto['conservacao'])): ?>
                    <span class="selo selo--suave">Conservação: <?= e($produto['conservacao']) ?></span>
                <?php endif; ?>
            </p>

            <?php if (!empty($produto['descricao'])): ?>
                <p class="produto__descricao"><?= nl2br(e($produto['descricao'])) ?></p>
            <?php endif; ?>

            <dl class="produto__ficha">
                <dt>Tipo de móvel</dt>
                <dd><?= e($produto['tipo_movel']) ?></dd>

                <?php if (!empty($produto['cor'])): ?>
                    <dt>Cor</dt>
                    <dd><?= e($produto['cor']) ?></dd>
                <?php endif; ?>

                <?php if (!empty($produto['ano_fabricacao'])): ?>
                    <dt>Ano de fabricação</dt>
                    <dd><?= e($produto['ano_fabricacao']) ?></dd>
                <?php endif; ?>

                <dt>Disponibilidade</dt>
                <dd>
                    <?php if ($estoque <= 0): ?>
                        Esgotado
                    <?php elseif ($estoque <= 3): ?>
                        Últimas unidades (<?= $estoque ?>)
                    <?php else: ?>
                        Em estoque
                    <?php endif; ?>
                </dd>
            </dl>

            <div class="produto__acoes">
                <?php if ($estoque > 0): ?>
                    <?php if (Auth::logado()): ?>
                        <form class="produto__comprar" method="POST" action="index.php?pagina=carrinho-adicionar">
                            <?= Csrf::campo() ?>
                            <input type="hidden" name="produto_id" value="<?= (int) $produto['id'] ?>">

                            <label for="quantidade">Quantidade</label>
                            <input type="number" id="quantidade" name="quantidade" value="1"
                                   min="1" max="<?= $estoque ?>" required>

                            <button type="submit" class="btn btn-primario">Adicionar ao carrinho</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-primario" href="index.php?pagina=login">Entre para comprar</a>
                    <?php endif; ?>
                <?php else: ?>
                    <button type="button" class="btn btn-primario" disabled>Esgotado</button>
                <?php endif; ?>

                <?php if (Auth::ehAdmin()): ?>
                    <a class="btn btn-contorno"
                       href="index.php?pagina=editar-produto&amp;id=<?= (int) $produto['id'] ?>">Editar produto</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>
