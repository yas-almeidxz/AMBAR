<section class="cards-resumo">
    <article class="card-resumo">
        <h2>Receita total</h2>
        <p class="card-resumo__valor"><?= e(preco($totais['receita'])) ?></p>
    </article>

    <article class="card-resumo">
        <h2>Lucro total</h2>
        <p class="card-resumo__valor"><?= e(preco($totais['lucro'])) ?></p>
    </article>

    <article class="card-resumo">
        <h2>Margem de lucro</h2>
        <p class="card-resumo__valor"><?= e(percentual($totais['margem'])) ?></p>
    </article>

    <article class="card-resumo">
        <h2>Este mês</h2>
        <p class="card-resumo__valor"><?= e(preco($totais['receita_mes'])) ?></p>
    </article>
</section>

<section class="tabela-caixa">
    <h2>Histórico de vendas detalhado</h2>

    <?php if (empty($historico)): ?>
        <p class="vazio">Nenhuma venda registrada ainda.</p>
    <?php else: ?>
        <div class="tabela-rolagem">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Móvel</th>
                        <th>Valor de compra</th>
                        <th>Valor de venda</th>
                        <th>Lucro</th>
                        <th>Margem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historico as $linha): ?>
                        <tr>
                            <td><?= e($linha['data']) ?></td>
                            <td><?= e($linha['movel']) ?></td>
                            <td><?= e(preco($linha['compra'])) ?></td>
                            <td><?= e(preco($linha['venda'])) ?></td>
                            <td><?= e(preco($linha['lucro'])) ?></td>
                            <td><?= e(percentual($linha['margem'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="nota">Mostrando as 100 vendas mais recentes. Vendas canceladas não entram nos cálculos.</p>
    <?php endif; ?>
</section>
