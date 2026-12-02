<section class="container secao">
    <div class="painel">

        <h1 class="titulo-secao titulo-secao--caixa-alta"><span>Meu carrinho</span></h1>

        <?php if (empty($itens)): ?>

            <p class="lista-vazia">Seu carrinho está vazio.</p>
            <p class="centro"><a class="btn btn-primario" href="index.php">Ver produtos</a></p>

        <?php else: ?>

            <div class="carrinho-lista">
                <?php foreach ($itens as $item): ?>
                    <?php $linkProduto = 'index.php?pagina=produto&amp;id=' . (int) $item['produto_id']; ?>

                    <article class="item-carrinho<?= $item['aviso'] !== '' ? ' item-carrinho--alerta' : '' ?>">

                        <a class="item-carrinho__foto" href="<?= $linkProduto ?>">
                            <?php if (!empty($item['imagem'])): ?>
                                <img src="<?= e($item['imagem']) ?>" alt="<?= e($item['nome']) ?>">
                            <?php else: ?>
                                <span class="sem-foto">Sem foto</span>
                            <?php endif; ?>
                        </a>

                        <div class="item-carrinho__info">
                            <a class="item-carrinho__nome" href="<?= $linkProduto ?>"><?= e($item['nome']) ?></a>
                            <span class="item-carrinho__unitario"><?= e(preco($item['preco'])) ?> cada</span>

                            <?php if ($item['aviso'] !== ''): ?>
                                <span class="item-carrinho__aviso"><?= e($item['aviso']) ?></span>
                            <?php endif; ?>
                        </div>

                        <form class="item-carrinho__qtd" method="POST" action="index.php?pagina=carrinho-atualizar">
                            <?= Csrf::campo() ?>
                            <input type="hidden" name="produto_id" value="<?= (int) $item['produto_id'] ?>">

                            <label class="sr-only" for="qtd-<?= (int) $item['produto_id'] ?>">Quantidade</label>
                            <input type="number" id="qtd-<?= (int) $item['produto_id'] ?>" name="quantidade"
                                   min="1" max="<?= max(1, (int) $item['quantidade_estoque']) ?>"
                                   value="<?= (int) $item['quantidade'] ?>" required>

                            <button type="submit" class="btn btn-contorno btn-pequeno">Atualizar</button>
                        </form>

                        <strong class="item-carrinho__subtotal"><?= e(preco($item['subtotal'])) ?></strong>

                        <form class="item-carrinho__remover" method="POST" action="index.php?pagina=carrinho-remover">
                            <?= Csrf::campo() ?>
                            <input type="hidden" name="produto_id" value="<?= (int) $item['produto_id'] ?>">
                            <button type="submit" class="link-remover">Remover</button>
                        </form>

                    </article>
                <?php endforeach; ?>
            </div>

            <div class="carrinho-resumo">
                <p class="carrinho-resumo__linha">
                    <span><?= (int) $quantidadeTotal ?> item(ns)</span>
                    <span>Total <strong><?= e(preco($total)) ?></strong></span>
                </p>

                <div class="carrinho-resumo__acoes">
                    <a class="btn btn-contorno" href="index.php">Continuar comprando</a>

                    <?php if ($podeFinalizar): ?>
                        <a class="btn btn-primario" href="index.php?pagina=pedido-finalizar">Finalizar pedido</a>
                    <?php else: ?>
                        <button type="button" class="btn btn-primario" disabled>Finalizar pedido</button>
                    <?php endif; ?>
                </div>

                <?php if (!$podeFinalizar): ?>
                    <p class="carrinho-resumo__aviso">Resolva os avisos acima para poder finalizar.</p>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </div>
</section>
