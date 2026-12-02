<?php
// Card de produto. Espera a variável $produto (linha de Produto::listarVitrine)
$rotuloEstado = ($produto['condicao'] === 'Novo')
    ? 'Novo'
    : ($produto['conservacao'] ?: 'Seminovo');
?>
<article class="card-produto">
    <a class="card-produto__foto" href="index.php?pagina=produto&amp;id=<?= (int) $produto['id'] ?>">
        <?php if (!empty($produto['imagem'])): ?>
            <img src="<?= e($produto['imagem']) ?>" alt="<?= e($produto['nome']) ?>" loading="lazy">
        <?php else: ?>
            <span class="sem-foto">Sem foto</span>
        <?php endif; ?>
    </a>

    <h3 class="card-produto__nome"><?= e($produto['nome']) ?></h3>

    <div class="card-produto__valor">
        <div>
            <span class="card-produto__rotulo">Valor</span>
            <strong class="card-produto__preco"><?= e(preco($produto['preco'])) ?></strong>
        </div>
        <span class="card-produto__estado"><?= e($rotuloEstado) ?></span>
    </div>

    <a class="card-produto__botao" href="index.php?pagina=produto&amp;id=<?= (int) $produto['id'] ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        Ver Detalhes
    </a>
</article>
