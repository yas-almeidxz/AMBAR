<section class="cards-resumo">
    <article class="card-resumo">
        <h2>Estoque disponível</h2>
        <p class="card-resumo__valor"><?= number_format($estoque['disponiveis'], 0, ',', '.') ?></p>
        <p class="card-resumo__sub"><?= number_format($estoque['reservados'], 0, ',', '.') ?> reservados</p>
    </article>

    <article class="card-resumo">
        <h2>Total de vendas</h2>
        <p class="card-resumo__valor"><?= e(preco($totais['receita'])) ?></p>
        <p class="card-resumo__sub"><?= number_format($totais['unidades'], 0, ',', '.') ?> móveis vendidos</p>
    </article>

    <article class="card-resumo">
        <h2>Lucro total</h2>
        <p class="card-resumo__valor"><?= e(preco($totais['lucro'])) ?></p>
        <p class="card-resumo__sub">Margem de <?= e(percentual($totais['margem'])) ?></p>
    </article>

    <article class="card-resumo">
        <h2>Clientes cadastrados</h2>
        <p class="card-resumo__valor"><?= number_format($clientes, 0, ',', '.') ?></p>
        <p class="card-resumo__sub"><?= (int) $totais['compradores'] ?> já compraram</p>
    </article>
</section>

<section class="paineis">

    <article class="painel-caixa">
        <header class="painel-caixa__topo">
            <h2>Vendas recentes</h2>
            <a class="botao-contorno" href="index.php?pagina=relatorio">ver todos</a>
        </header>

        <?php if (empty($recentes)): ?>
            <p class="vazio">Nenhuma venda registrada ainda.</p>
        <?php else: ?>
            <ul class="lista-vendas">
                <?php foreach ($recentes as $venda): ?>
                    <li>
                        <div>
                            <strong>
                                <?= e($venda['primeiro_item']) ?>
                                <?php if ((int) $venda['qtd_itens'] > 1): ?>
                                    <small>e mais <?= (int) $venda['qtd_itens'] - 1 ?></small>
                                <?php endif; ?>
                            </strong>
                            <small><?= e(date('d/m/Y', strtotime($venda['criado_em']))) ?></small>
                        </div>
                        <div>
                            <small>Cliente</small>
                            <?= e($venda['cliente']) ?>
                        </div>
                        <div>
                            <small>Valor</small>
                            <?= e(preco($venda['total'])) ?>
                        </div>
                        <div>
                            <small>Status</small>
                            <?= e($venda['status']) ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>

    <article class="painel-caixa">
        <header class="painel-caixa__topo">
            <h2>Status do estoque</h2>
            <a class="botao-contorno" href="index.php?pagina=gerenciar-produtos">Ver estoque</a>
        </header>

        <ul class="lista-estoque">
            <li><span class="bolinha bolinha--verde"></span> Disponíveis <strong><?= number_format($estoque['disponiveis'], 0, ',', '.') ?></strong></li>
            <li><span class="bolinha bolinha--amarela"></span> Reservados <strong><?= number_format($estoque['reservados'], 0, ',', '.') ?></strong></li>
            <li><span class="bolinha bolinha--vermelha"></span> Vendidos <strong><?= number_format($estoque['vendidos'], 0, ',', '.') ?></strong></li>
        </ul>

        <p class="total-moveis">Total de móveis <strong><?= number_format($estoque['total'], 0, ',', '.') ?></strong></p>
    </article>

</section>

<section class="tabela-caixa">
    <h2>Vendas por mês</h2>

    <?php if (empty($meses)): ?>
        <p class="vazio">Ainda não há vendas para mostrar por mês.</p>
    <?php else: ?>
        <div class="tabela-rolagem">
            <table>
                <thead>
                    <tr>
                        <th>Mês</th>
                        <th>Total de vendas</th>
                        <th>Lucro estimado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($meses as $mes): ?>
                        <tr>
                            <td><?= e($mes['rotulo']) ?></td>
                            <td><?= e(preco($mes['vendas'])) ?></td>
                            <td><?= e(preco($mes['lucro'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total acumulado</th>
                        <th><?= e(preco($acumulado['vendas'])) ?></th>
                        <th><?= e(preco($acumulado['lucro'])) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
