<section class="auth-cartao">

    <div class="auth-avatar" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    </div>

    <h1 class="auth-titulo">Cadastre-se na <span class="auth-marca">AMBAR</span></h1>

    <?php if (!empty($mensagem)): ?>
        <p class="msg msg-erro"><?= e($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?pagina=cadastro" class="auth-form">
        <?= Csrf::campo() ?>

        <div class="campo">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" required
                   autocomplete="name" maxlength="150"
                   value="<?= e($nomeInformado ?? '') ?>">
        </div>

        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required
                   autocomplete="email" maxlength="150"
                   value="<?= e($emailInformado ?? '') ?>">
        </div>

        <div class="campo">
            <label for="senha">Senha <small>(mínimo 8 caracteres)</small></label>
            <input type="password" id="senha" name="senha" required
                   minlength="8" autocomplete="new-password">
        </div>

        <div class="campo">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" required
                   minlength="8" autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primario btn-bloco">Criar conta</button>
    </form>

    <p class="auth-link">
        Já tem conta?
        <a href="index.php?pagina=login">Entrar</a>
    </p>

</section>
