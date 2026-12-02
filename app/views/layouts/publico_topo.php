<?php
$tituloPagina   = $tituloPagina ?? 'AMBAR | Móveis e decoração';
$menuCategorias = $menuCategorias ?? [];
$qtdCarrinho    = $qtdCarrinho ?? 0;
$paginaAtual    = $paginaAtual ?? 'home';
$categoriaAtual = $categoriaAtual ?? null;

$nomeUsuario = $_SESSION['usuario_nome'] ?? '';
$primeiroNome = $nomeUsuario !== '' ? explode(' ', trim($nomeUsuario))[0] : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=DM+Sans:wght@400;500;600&family=Noto+Serif:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="faixa-topo">
    <div class="container faixa-topo__interno">
        <ul class="faixa-topo__beneficios">
            <li>Entrega para todo o Brasil</li>
            <li>Pagamento seguro</li>
            <li>Compra 100% segura</li>
        </ul>
        <div class="faixa-topo__redes">
            <a href="#" aria-label="Instagram">Instagram</a>
            <a href="#" aria-label="TikTok">TikTok</a>
            <a href="#" aria-label="WhatsApp">WhatsApp</a>
        </div>
    </div>
</div>

<header class="cabecalho">
    <div class="container cabecalho__interno">

        <a href="index.php" class="logo" aria-label="AMBAR - Página inicial">
            <?= logo_html() ?>
        </a>

        <form class="busca" action="index.php" method="GET" role="search">
            <input type="hidden" name="pagina" value="busca">
            <input type="search" name="q" placeholder="O que você procura?"
                   value="<?= e($paginaAtual === 'busca' ? ($busca ?? '') : '') ?>" aria-label="Buscar móveis">
            <button type="submit" aria-label="Buscar">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            </button>
        </form>

        <div class="cabecalho__acoes">

            <div class="usuario">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>

                <?php if (Auth::logado()): ?>
                    <div class="usuario__links">
                        <span>Olá, <?= e($primeiroNome) ?></span>
                        <?php if (Auth::ehAdmin()): ?>
                            <a href="index.php?pagina=dashboard">Painel</a>
                        <?php endif; ?>
                        <a href="index.php?pagina=logout">Sair</a>
                    </div>
                <?php else: ?>
                    <div class="usuario__links">
                        <a href="index.php?pagina=login">Entrar</a>
                        <a href="index.php?pagina=cadastro">Cadastrar</a>
                    </div>
                <?php endif; ?>
            </div>

            <a href="index.php?pagina=carrinho" class="carrinho" aria-label="Carrinho (<?= (int) $qtdCarrinho ?> itens)">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 0 0 1 .8h8.8a1 1 0 0 0 1-.8L20 7H6"/></svg>
                <span class="carrinho__contador"><?= (int) $qtdCarrinho ?></span>
            </a>

        </div>
    </div>
</header>

<nav class="menu" aria-label="Categorias">
    <ul class="container menu__lista">
        <li>
            <a href="index.php" class="<?= $paginaAtual === 'home' ? 'ativo' : '' ?>">Home</a>
        </li>

        <?php foreach ($menuCategorias as $cat): ?>
            <li>
                <a href="index.php?pagina=categoria&amp;id=<?= (int) $cat['id'] ?>"
                   class="<?= (int) $categoriaAtual === (int) $cat['id'] ? 'ativo' : '' ?>">
                    <?= e($cat['nome']) ?>
                </a>
            </li>
        <?php endforeach; ?>

        <li>
            <a href="index.php?pagina=novidades" class="<?= $paginaAtual === 'novidades' ? 'ativo' : '' ?>">Novidades</a>
        </li>
    </ul>
</nav>

<div class="conteudo">

<?php $flash = Flash::obter(); ?>
<?php if ($flash): ?>
    <div class="container flash">
        <p class="msg msg-<?= $flash['tipo'] === 'sucesso' ? 'sucesso' : 'erro' ?>"><?= e($flash['texto']) ?></p>
    </div>
<?php endif; ?>
