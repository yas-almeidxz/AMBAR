<?php
$dadosForm = $dadosForm ?? [];
$valor = function (string $nome) use ($dadosForm): string {
    return e($dadosForm[$nome] ?? '');
};
?>
<section class="container secao">
    <div class="painel">

        <h1 class="titulo-secao titulo-secao--caixa-alta"><span>Finalizar pedido</span></h1>

        <div class="checkout">

            <form class="checkout__form" method="POST" action="index.php?pagina=pedido-finalizar">
                <?= Csrf::campo() ?>

                <h2 class="checkout__titulo">Dados de entrega</h2>

                <?php if (!empty($mensagem)): ?>
                    <p class="msg msg-erro"><?= e($mensagem) ?></p>
                <?php endif; ?>

                <div class="campo">
                    <label for="nome_destinatario">Nome de quem recebe</label>
                    <input type="text" id="nome_destinatario" name="nome_destinatario" required maxlength="150"
                           value="<?= $valor('nome_destinatario') ?>">
                </div>

                <div class="campo-linha">
                    <div class="campo">
                        <label for="cep">CEP</label>
                        <input type="text" id="cep" name="cep" required maxlength="9" inputmode="numeric"
                               placeholder="00000-000" value="<?= $valor('cep') ?>">
                    </div>
                    <div class="campo campo--grande">
                        <label for="endereco">Endereço</label>
                        <input type="text" id="endereco" name="endereco" required maxlength="200"
                               value="<?= $valor('endereco') ?>">
                    </div>
                </div>

                <div class="campo-linha">
                    <div class="campo">
                        <label for="numero">Número</label>
                        <input type="text" id="numero" name="numero" required maxlength="20"
                               value="<?= $valor('numero') ?>">
                    </div>
                    <div class="campo campo--grande">
                        <label for="complemento">Complemento <small>(opcional)</small></label>
                        <input type="text" id="complemento" name="complemento" maxlength="100"
                               value="<?= $valor('complemento') ?>">
                    </div>
                </div>

                <div class="campo">
                    <label for="bairro">Bairro</label>
                    <input type="text" id="bairro" name="bairro" required maxlength="100"
                           value="<?= $valor('bairro') ?>">
                </div>

                <div class="campo-linha">
                    <div class="campo campo--grande">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" required maxlength="100"
                               value="<?= $valor('cidade') ?>">
                    </div>
                    <div class="campo">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado" required>
                            <option value="">UF</option>
                            <?php foreach (PedidoController::ESTADOS as $uf): ?>
                                <option value="<?= e($uf) ?>" <?= (($dadosForm['estado'] ?? '') === $uf) ? 'selected' : '' ?>><?= e($uf) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <p class="checkout__nota">Este é um pedido de demonstração: nenhum pagamento é cobrado.</p>

                <button type="submit" class="btn btn-primario btn-bloco">Confirmar pedido</button>
            </form>

            <aside class="checkout__resumo">
                <h2 class="checkout__titulo">Resumo</h2>

                <ul class="resumo-itens">
                    <?php foreach ($itens as $item): ?>
                        <li>
                            <span><?= (int) $item['quantidade'] ?> &times; <?= e($item['nome']) ?></span>
                            <strong><?= e(preco($item['subtotal'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="resumo-total"><span>Total</span> <strong><?= e(preco($total)) ?></strong></p>

                <a class="link-voltar" href="index.php?pagina=carrinho">&larr; Voltar ao carrinho</a>
            </aside>

        </div>
    </div>
</section>
