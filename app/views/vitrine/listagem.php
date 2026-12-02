<section class="container secao">
    <div class="painel">

        <h1 class="titulo-secao titulo-secao--caixa-alta"><span><?= e($tituloLista) ?></span></h1>

        <div class="barra-lista">
            <form class="busca-lista" method="GET" action="index.php" role="search">
                <?php foreach ($camposOcultos as $nomeCampo => $valorCampo): ?>
                    <input type="hidden" name="<?= e($nomeCampo) ?>" value="<?= e($valorCampo) ?>">
                <?php endforeach; ?>

                <input type="search" name="q" maxlength="100"
                       placeholder="Busca por móveis..." value="<?= e($busca) ?>"
                       aria-label="Buscar móveis">

                <button type="submit" aria-label="Buscar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                </button>
            </form>

            <?php if (Auth::ehAdmin()): ?>
                <a class="btn btn-primario" href="index.php?pagina=cadastro-produto">+ Adicionar Produto</a>
            <?php endif; ?>
        </div>

        <?php if ($busca !== ''): ?>
            <p class="resumo-busca">
                <?= count($produtos) ?> resultado(s) para &ldquo;<?= e($busca) ?>&rdquo;
            </p>
        <?php endif; ?>

        <?php if (empty($produtos)): ?>
            <p class="lista-vazia"><?= e($mensagemVazia ?? 'Nenhum produto encontrado.') ?></p>
        <?php else: ?>
            <div class="grade-produtos">
                <?php foreach ($produtos as $produto): ?>
                    <?php require __DIR__ . '/_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
