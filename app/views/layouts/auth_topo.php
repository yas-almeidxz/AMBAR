<?php
$tituloPagina = $tituloPagina ?? 'AMBAR';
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
<body class="pagina-auth">

<header class="auth-topo">
    <div class="container">
        <a href="index.php" class="logo" aria-label="AMBAR - Página inicial">
            <?= logo_html() ?>
        </a>
    </div>
</header>

<main class="auth-fundo">
