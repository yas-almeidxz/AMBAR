<?php
$banner       = imagem_publica('assets/img/banner');
$contatoDados = $contatoDados ?? ['nome' => '', 'telefone' => '', 'email' => ''];
$contatoErro  = $contatoErro ?? '';
$contatoOk    = (($_GET['contato'] ?? '') === 'ok');
?>

<!-- BANNER -->
<section class="hero<?= $banner ? ' hero--foto' : '' ?>"
    <?php if ($banner): ?>style="background-image:url('<?= e($banner) ?>')"<?php endif; ?>>
    <?php if (!$banner): ?>
        <div class="hero__texto">
            <h1 class="hero__marca">AMBAR</h1>
            <p>Móveis &amp; decoração</p>
        </div>
    <?php endif; ?>
</section>

<!-- CATEGORIAS -->
<section class="container secao">
    <h2 class="titulo-secao"><span>Nossas Categorias</span></h2>

    <?php if (!empty($categorias)): ?>
        <div class="grade-categorias">
            <?php foreach ($categorias as $categoria): ?>
                <?php $foto = imagem_publica('assets/img/categorias/' . slug($categoria['nome'])); ?>

                <a class="card-categoria<?= $foto ? ' card-categoria--foto' : '' ?>"
                   href="index.php?pagina=categoria&amp;id=<?= (int) $categoria['id'] ?>"
                   <?php if ($foto): ?>style="background-image:url('<?= e($foto) ?>')"<?php endif; ?>>

                    <span class="card-categoria__texto">
                        <span class="card-categoria__nome"><?= e($categoria['nome']) ?></span>
                        <span class="card-categoria__desc"><?= e(descricao_categoria($categoria)) ?></span>
                    </span>

                    <span class="card-categoria__seta" aria-hidden="true">&rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Nenhuma categoria cadastrada.</p>
    <?php endif; ?>
</section>

<!-- CONHEÇA A AMBAR -->
<div class="faixa-conheca">Conheça a <span>AMBAR</span></div>

<section class="container sobre">
    <div class="sobre__quadro">
        <div class="sobre__texto">
            <h2>AMBAR &mdash; Elegância em cada detalhe.</h2>

            <p>
                A AMBAR nasceu para quem valoriza ambientes únicos, aconchegantes e cheios de
                personalidade. Unimos o design contemporâneo à beleza dos móveis rústicos, criando
                uma combinação de elegância, conforto e autenticidade. Nossa loja oferece peças e
                decorações que transformam espaços comuns em ambientes especiais.
            </p>

            <h3>AMBAR: o estilo que transforma sua casa em um lugar único.</h3>

            <p>
                Nossa inspiração está nos detalhes, nas texturas naturais, nos tons acolhedores e na
                harmonia entre o clássico e o contemporâneo.
            </p>
        </div>
    </div>
</section>

<!-- CONTATO -->
<section class="container secao" id="contato">
    <h2 class="titulo-secao titulo-secao--fino"><span>CONTATO</span></h2>

    <?php if ($contatoOk): ?>
        <p class="msg msg-sucesso contato__msg">Recebemos seu contato! Em breve retornaremos.</p>
    <?php endif; ?>

    <?php if ($contatoErro !== ''): ?>
        <p class="msg msg-erro contato__msg"><?= e($contatoErro) ?></p>
    <?php endif; ?>

    <form class="contato__form" method="POST" action="index.php?pagina=contato#contato">
        <?= Csrf::campo() ?>

        <div class="campo">
            <label for="contato-nome">Nome Completo:</label>
            <input type="text" id="contato-nome" name="nome" required maxlength="150"
                   value="<?= e($contatoDados['nome']) ?>">
        </div>

        <div class="campo">
            <label for="contato-telefone">Telefone:</label>
            <input type="tel" id="contato-telefone" name="telefone" required maxlength="20"
                   placeholder="(11) 90000-0000" value="<?= e($contatoDados['telefone']) ?>">
        </div>

        <div class="campo">
            <label for="contato-email">E-mail:</label>
            <input type="email" id="contato-email" name="email" required maxlength="150"
                   value="<?= e($contatoDados['email']) ?>">
        </div>

        <button type="submit" class="btn btn-primario">Enviar</button>
    </form>

    <ul class="contato__info">
        <li><strong>WhatsApp</strong> (11) 94000-5678</li>
        <li><strong>Telefone</strong> (11) 4000-1234</li>
        <li><strong>E-mail</strong> ambar@gmail.com.br</li>
        <li><strong>Endereço</strong> Avenida das Acácias, 1002 &ndash; Bairro Jardim Clássico &ndash; CEP 12345-789</li>
    </ul>
</section>
