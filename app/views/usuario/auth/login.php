<section class="auth-cartao">

    <div class="auth-avatar" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    </div>

    <h1 class="auth-titulo">Bem-vindo à <span class="auth-marca">AMBAR</span></h1>

    <?php $flash = Flash::obter(); ?>
    <?php if ($flash): ?>
        <p class="msg msg-<?= $flash['tipo'] === 'sucesso' ? 'sucesso' : 'erro' ?>"><?= e($flash['texto']) ?></p>
    <?php endif; ?>

    <?php if (!empty($cadastroOk)): ?>
        <p class="msg msg-sucesso">Cadastro realizado! Faça login para continuar.</p>
    <?php endif; ?>

    <?php if (!empty($mensagem)): ?>
        <p class="msg msg-erro"><?= e($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=login" class="auth-form">
        <?= Csrf::campo() ?>

        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required
                   autocomplete="email" placeholder="seu@email.com"
                   value="<?= e($emailInformado ?? '') ?>">
        </div>

        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required
                   autocomplete="current-password" placeholder="Sua senha">
        </div>

        <button type="submit" class="btn btn-primario btn-bloco">Entrar</button>
    </form>

    <p class="auth-link">
        Ainda não tem conta?
        <a href="index.php?pagina=cadastro">Criar conta</a>
    </p>

</section>
