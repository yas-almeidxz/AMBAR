<section class="container secao">
    <div class="painel pedido-ok">

        <h1 class="titulo-secao titulo-secao--caixa-alta"><span>Pedido realizado</span></h1>

        <p class="msg msg-sucesso">Obrigado! Seu pedido <strong>#<?= (int) $pedido['id'] ?></strong> foi registrado.</p>

        <div class="checkout">
            <div class="checkout__form">
                <h2 class="checkout__titulo">Entrega</h2>
                <p>
                    <strong><?= e($pedido['nome_destinatario']) ?></strong><br>
                    <?= e($pedido['endereco']) ?>, <?= e($pedido['numero']) ?>
                    <?php if (!empty($pedido['complemento'])): ?> &ndash; <?= e($pedido['complemento']) ?><?php endif; ?><br>
                    <?= e($pedido['bairro']) ?> &ndash; <?= e($pedido['cidade']) ?>/<?= e($pedido['estado']) ?><br>
                    CEP <?= e($pedido['cep']) ?>
                </p>
                <p>Status: <strong><?= e($pedido['status']) ?></strong></p>
            </div>

            <aside class="checkout__resumo">
                <h2 class="checkout__titulo">Itens</h2>

                <ul class="resumo-itens">
                    <?php foreach ($pedido['itens'] as $item): ?>
                        <li>
                            <span><?= (int) $item['quantidade'] ?> &times; <?= e($item['nome_produto']) ?></span>
                            <strong><?= e(preco($item['subtotal'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="resumo-total"><span>Total</span> <strong><?= e(preco($pedido['total'])) ?></strong></p>
            </aside>
        </div>

        <p class="centro"><a class="btn btn-primario" href="index.php">Continuar comprando</a></p>
    </div>
</section>
