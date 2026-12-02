<?php
// Barra do painel administrativo (mostra quem está logado e permite sair)
$__nome = $_SESSION['usuario_nome'] ?? '';
$__tipo = $_SESSION['usuario_tipo'] ?? '';
?>
<div style="background:#3a1e0b;color:#f5e6d5;font:14px Arial,sans-serif;padding:10px 24px;display:flex;flex-wrap:wrap;gap:8px 20px;align-items:center;justify-content:space-between;">
    <span>Logado como: <strong><?= e($__nome) ?></strong> (<?= e($__tipo) ?>)</span>
    <nav style="display:flex;gap:18px;">
        <a href="index.php?pagina=dashboard" style="color:#f5e6d5;">Dashboard</a>
        <a href="index.php?pagina=relatorio" style="color:#f5e6d5;">Relatório</a>
        <a href="index.php?pagina=gerenciar-produtos" style="color:#f5e6d5;">Produtos</a>
        <a href="index.php?pagina=cadastro-produto" style="color:#f5e6d5;">+ Novo produto</a>
        <a href="index.php" style="color:#f5e6d5;">Ver loja</a>
        <a href="index.php?pagina=logout" style="color:#f5e6d5;font-weight:bold;">Sair</a>
    </nav>
</div>
