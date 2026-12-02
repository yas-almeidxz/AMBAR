<?php
$tituloPagina = $tituloPagina ?? 'Painel | AMBAR';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?></title>
    <link rel="stylesheet" href="assets/css/painel.css">
</head>
<body>

<?php require __DIR__ . '/../admin/_barra.php'; ?>

<header class="painel-topo">
    <a href="index.php?pagina=dashboard" class="painel-logo" aria-label="AMBAR - Dashboard">
        <?= logo_html(true) ?>
    </a>
</header>

<main class="painel-pagina">
