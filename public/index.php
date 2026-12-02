<?php

date_default_timezone_set('America/Sao_Paulo');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../app/helpers/View.php';
require_once __DIR__ . '/../app/helpers/Auth.php';
require_once __DIR__ . '/../app/helpers/Csrf.php';
require_once __DIR__ . '/../app/helpers/Flash.php';
require_once __DIR__ . '/../app/models/Categoria.php';
require_once __DIR__ . '/../app/models/Carrinho.php';

// Página solicitada
$pagina = $_GET['pagina'] ?? 'home';

if (!is_string($pagina)) {
    $pagina = 'home';
}

// =====================================
// SEGURANÇA
// =====================================

// Todo formulário POST precisa do token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::validar()) {
    http_response_code(419);
    exit('Sessão expirada ou requisição inválida. Volte e tente novamente.');
}

// Rotas exclusivas do administrador
$paginasAdmin = [
    'gerenciar-produtos',
    'cadastro-produto',
    'editar-produto',
    'alterar-status',
    'excluir-produto',
    'dashboard',
    'relatorio',
];

if (in_array($pagina, $paginasAdmin, true)) {
    Auth::exigirAdmin();
}

// Rotas que exigem qualquer usuário logado (carrinho e pedidos)
$paginasLogado = [
    'carrinho',
    'carrinho-adicionar',
    'carrinho-atualizar',
    'carrinho-remover',
    'pedido-finalizar',
    'pedido-confirmado',
];

if (in_array($pagina, $paginasLogado, true) && !Auth::logado()) {
    Flash::definir('erro', 'Entre na sua conta para usar o carrinho.');
    header('Location: index.php?pagina=login');
    exit;
}

// =====================================
// DADOS COMPARTILHADOS (menu e carrinho)
// =====================================

$categoriaModel = new Categoria($pdo);

// Texto digitado na busca (máx. 100 caracteres)
$busca = (isset($_GET['q']) && is_string($_GET['q']))
    ? mb_substr(trim($_GET['q']), 0, 100)
    : '';

View::compartilhar('busca', $busca);

View::compartilhar('menuCategorias', $categoriaModel->listarParaMenu());
View::compartilhar('qtdCarrinho', Auth::logado() ? (new Carrinho($pdo))->contarItens(Auth::usuarioId()) : 0);
View::compartilhar('paginaAtual', $pagina);

// =====================================
// ROTAS
// =====================================

switch ($pagina) {

    // ---------- LOGIN ----------
    case 'login':
        if (Auth::logado()) {
            header('Location: ' . (Auth::ehAdmin() ? 'index.php?pagina=dashboard' : 'index.php'));
            exit;
        }

        require_once __DIR__ . '/../app/controllers/AuthController.php';

        $authController = new AuthController($pdo);

        $mensagem = '';
        $emailInformado = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emailInformado = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            $resultado = $authController->login($emailInformado, $senha);

            $mensagem = $resultado['mensagem'];

            if ($resultado['sucesso']) {
                header('Location: ' . (Auth::ehAdmin() ? 'index.php?pagina=dashboard' : 'index.php'));
                exit;
            }
        }

        View::render('usuario/auth/login', [
            'tituloPagina'   => 'Entrar | AMBAR',
            'mensagem'       => $mensagem,
            'emailInformado' => $emailInformado,
            'cadastroOk'     => isset($_GET['cadastro']),
        ], 'auth');
        break;

    // ---------- CADASTRO DE USUÁRIO ----------
    case 'cadastro':
        if (Auth::logado()) {
            header('Location: index.php');
            exit;
        }

        require_once __DIR__ . '/../app/controllers/CadastroController.php';

        $cadastroController = new CadastroController($pdo);

        $mensagem = '';
        $nomeInformado = '';
        $emailInformado = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nomeInformado = trim($_POST['nome'] ?? '');
            $emailInformado = trim($_POST['email'] ?? '');

            $resultado = $cadastroController->cadastrar(
                $nomeInformado,
                $emailInformado,
                $_POST['senha'] ?? '',
                $_POST['confirmar_senha'] ?? ''
            );

            if ($resultado['sucesso']) {
                header('Location: index.php?pagina=login&cadastro=ok');
                exit;
            }

            $mensagem = $resultado['mensagem'];
        }

        View::render('usuario/auth/cadastro', [
            'tituloPagina'   => 'Cadastre-se | AMBAR',
            'mensagem'       => $mensagem,
            'nomeInformado'  => $nomeInformado,
            'emailInformado' => $emailInformado,
        ], 'auth');
        break;

    // ---------- LOGOUT ----------
    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';

        (new AuthController($pdo))->logout();

        header('Location: index.php');
        exit;

    // ---------- ADMIN: DASHBOARD ----------
    case 'dashboard':
        require_once __DIR__ . '/../app/controllers/RelatorioController.php';

        View::render(
            'admin/painel/dashboard',
            ['tituloPagina' => 'Dashboard | AMBAR'] + (new RelatorioController($pdo))->dashboard(),
            'painel'
        );
        break;

    // ---------- ADMIN: RELATÓRIO DE VENDAS ----------
    case 'relatorio':
        require_once __DIR__ . '/../app/controllers/RelatorioController.php';

        View::render(
            'admin/painel/relatorio',
            ['tituloPagina' => 'Relatório | AMBAR'] + (new RelatorioController($pdo))->relatorio(),
            'painel'
        );
        break;

    // ---------- ADMIN: ALTERAR STATUS ----------
    case 'alterar-status':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/ProdutoController.php';

            $produtoController = new ProdutoController($pdo);

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id && $id > 0) {
                $produtoController->alterarStatus($id);
            }
        }

        header('Location: index.php?pagina=gerenciar-produtos');
        exit;

    // ---------- ADMIN: EXCLUIR PRODUTO ----------
    case 'excluir-produto':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/ProdutoController.php';

            $produtoController = new ProdutoController($pdo);

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id && $id > 0) {
                $produtoController->excluir($id);
            }
        }

        header('Location: index.php?pagina=gerenciar-produtos');
        exit;

    // ---------- ADMIN: LISTA DE PRODUTOS ----------
    case 'gerenciar-produtos':
        require_once __DIR__ . '/../app/controllers/ProdutoController.php';

        $produtoController = new ProdutoController($pdo);

        $produtos = $produtoController->listar();

        require_once __DIR__ . '/../app/views/admin/gerenciar/produtos.php';
        exit;

    // ---------- ADMIN: CADASTRAR PRODUTO ----------
    case 'cadastro-produto':
        require_once __DIR__ . '/../app/controllers/ProdutoController.php';

        $produtoController = new ProdutoController($pdo);

        $categorias = $produtoController->formulario();

        $mensagem = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $produtoController->cadastrar(
                $_POST,
                $_FILES['imagens'] ?? []
            );

            $mensagem = $resultado['mensagem'];
        }

        require_once __DIR__ . '/../app/views/admin/produtos/cadastrar.php';
        exit;

    // ---------- ADMIN: EDITAR PRODUTO ----------
    case 'editar-produto':
        require_once __DIR__ . '/../app/controllers/ProdutoController.php';

        $produtoController = new ProdutoController($pdo);

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            exit('Produto não encontrado.');
        }

        $produto = $produtoController->buscarPorId($id);

        if (!$produto) {
            exit('Produto não encontrado.');
        }

        $categorias = $produtoController->formulario();

        $mensagem = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $produtoController->atualizar($id, $_POST);

            $mensagem = $resultado['mensagem'];

            if ($resultado['sucesso']) {
                $produto = $produtoController->buscarPorId($id);
            }
        }

        require_once __DIR__ . '/../app/views/admin/gerenciar/editar.php';
        exit;

    // ---------- VITRINE: CATEGORIA ----------
    case 'categoria':
        require_once __DIR__ . '/../app/controllers/VitrineController.php';

        $idCategoria = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $dadosCategoria = $idCategoria
            ? (new VitrineController($pdo))->categoria($idCategoria, $busca)
            : null;

        if ($dadosCategoria === null) {
            http_response_code(404);

            View::render('vitrine/mensagem', [
                'tituloPagina' => 'Categoria não encontrada | AMBAR',
                'titulo'       => 'Categoria não encontrada',
                'texto'        => 'Essa categoria não existe ou não está disponível.',
            ]);
            break;
        }

        View::render('vitrine/listagem', [
            'tituloPagina'   => $dadosCategoria['categoria']['nome'] . ' | AMBAR',
            'tituloLista'    => $dadosCategoria['categoria']['nome'],
            'produtos'       => $dadosCategoria['produtos'],
            'camposOcultos'  => ['pagina' => 'categoria', 'id' => $idCategoria],
            'categoriaAtual' => $idCategoria,
            'mensagemVazia'  => 'Nenhum produto disponível nesta categoria no momento.',
        ]);
        break;

    // ---------- VITRINE: BUSCA ----------
    case 'busca':
        require_once __DIR__ . '/../app/controllers/VitrineController.php';

        View::render('vitrine/listagem', [
            'tituloPagina'  => 'Busca | AMBAR',
            'tituloLista'   => $busca !== '' ? 'Resultados da busca' : 'Todos os móveis',
            'produtos'      => (new VitrineController($pdo))->busca($busca),
            'camposOcultos' => ['pagina' => 'busca'],
            'mensagemVazia' => 'Nenhum produto encontrado para essa busca.',
        ]);
        break;

    // ---------- VITRINE: NOVIDADES ----------
    case 'novidades':
        require_once __DIR__ . '/../app/controllers/VitrineController.php';

        View::render('vitrine/listagem', [
            'tituloPagina'  => 'Novidades | AMBAR',
            'tituloLista'   => 'Novidades',
            'produtos'      => (new VitrineController($pdo))->novidades($busca),
            'camposOcultos' => ['pagina' => 'novidades'],
            'mensagemVazia' => 'Ainda não há novidades por aqui.',
        ]);
        break;

    // ---------- VITRINE: DETALHES DO PRODUTO ----------
    case 'produto':
        require_once __DIR__ . '/../app/controllers/VitrineController.php';

        $idProduto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $produtoVitrine = $idProduto
            ? (new VitrineController($pdo))->detalhe($idProduto)
            : null;

        if ($produtoVitrine === null) {
            http_response_code(404);

            View::render('vitrine/mensagem', [
                'tituloPagina' => 'Produto não encontrado | AMBAR',
                'titulo'       => 'Produto não encontrado',
                'texto'        => 'Esse produto não existe ou não está mais disponível.',
            ]);
            break;
        }

        View::render('vitrine/produto', [
            'tituloPagina'   => $produtoVitrine['nome'] . ' | AMBAR',
            'produto'        => $produtoVitrine,
            'categoriaAtual' => (int) $produtoVitrine['categoria_id'],
        ]);
        break;

    // ---------- CARRINHO: VER ----------
    case 'carrinho':
        require_once __DIR__ . '/../app/controllers/CarrinhoController.php';

        $dadosCarrinho = (new CarrinhoController($pdo))->ver(Auth::usuarioId());

        View::render('carrinho/index', ['tituloPagina' => 'Carrinho | AMBAR'] + $dadosCarrinho);
        break;

    // ---------- CARRINHO: ADICIONAR ----------
    case 'carrinho-adicionar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/CarrinhoController.php';

            $idProduto = (int) filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT);
            $quantidade = (int) filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

            $resultado = (new CarrinhoController($pdo))->adicionar(Auth::usuarioId(), $idProduto, $quantidade);

            Flash::definir($resultado['sucesso'] ? 'sucesso' : 'erro', $resultado['mensagem']);

            if ($resultado['sucesso']) {
                header('Location: index.php?pagina=carrinho');
                exit;
            }

            header('Location: ' . ($idProduto > 0 ? 'index.php?pagina=produto&id=' . $idProduto : 'index.php'));
            exit;
        }

        header('Location: index.php?pagina=carrinho');
        exit;

    // ---------- CARRINHO: ATUALIZAR QUANTIDADE ----------
    case 'carrinho-atualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/CarrinhoController.php';

            $resultado = (new CarrinhoController($pdo))->atualizar(
                Auth::usuarioId(),
                (int) filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT),
                (int) filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT)
            );

            Flash::definir($resultado['sucesso'] ? 'sucesso' : 'erro', $resultado['mensagem']);
        }

        header('Location: index.php?pagina=carrinho');
        exit;

    // ---------- CARRINHO: REMOVER ITEM ----------
    case 'carrinho-remover':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../app/controllers/CarrinhoController.php';

            $resultado = (new CarrinhoController($pdo))->remover(
                Auth::usuarioId(),
                (int) filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT)
            );

            Flash::definir($resultado['sucesso'] ? 'sucesso' : 'erro', $resultado['mensagem']);
        }

        header('Location: index.php?pagina=carrinho');
        exit;

    // ---------- PEDIDO: FINALIZAR (dados de entrega) ----------
    case 'pedido-finalizar':
        require_once __DIR__ . '/../app/controllers/CarrinhoController.php';
        require_once __DIR__ . '/../app/controllers/PedidoController.php';

        $dadosCarrinho = (new CarrinhoController($pdo))->ver(Auth::usuarioId());

        if (empty($dadosCarrinho['itens'])) {
            Flash::definir('erro', 'Seu carrinho está vazio.');
            header('Location: index.php?pagina=carrinho');
            exit;
        }

        if (!$dadosCarrinho['podeFinalizar']) {
            Flash::definir('erro', 'Ajuste os itens com aviso antes de finalizar.');
            header('Location: index.php?pagina=carrinho');
            exit;
        }

        $mensagem = '';
        $dadosForm = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = (new PedidoController($pdo))->finalizar(Auth::usuarioId(), $_POST);

            if ($resultado['sucesso']) {
                header('Location: index.php?pagina=pedido-confirmado&id=' . (int) $resultado['pedido_id']);
                exit;
            }

            $mensagem = $resultado['mensagem'];

            foreach (['nome_destinatario', 'cep', 'endereco', 'numero', 'complemento', 'bairro', 'cidade', 'estado'] as $campoForm) {
                $dadosForm[$campoForm] = is_string($_POST[$campoForm] ?? null) ? $_POST[$campoForm] : '';
            }
        }

        View::render('pedido/finalizar', [
            'tituloPagina' => 'Finalizar pedido | AMBAR',
            'itens'        => $dadosCarrinho['itens'],
            'total'        => $dadosCarrinho['total'],
            'mensagem'     => $mensagem,
            'dadosForm'    => $dadosForm,
        ]);
        break;

    // ---------- PEDIDO: CONFIRMAÇÃO ----------
    case 'pedido-confirmado':
        require_once __DIR__ . '/../app/controllers/PedidoController.php';

        $idPedido = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $pedidoConfirmado = $idPedido > 0
            ? (new PedidoController($pdo))->confirmacao($idPedido, Auth::usuarioId())
            : null;

        if ($pedidoConfirmado === null) {
            http_response_code(404);

            View::render('vitrine/mensagem', [
                'tituloPagina' => 'Pedido não encontrado | AMBAR',
                'titulo'       => 'Pedido não encontrado',
                'texto'        => 'Não encontramos esse pedido na sua conta.',
            ]);
            break;
        }

        View::render('pedido/confirmado', [
            'tituloPagina' => 'Pedido realizado | AMBAR',
            'pedido'       => $pedidoConfirmado,
        ]);
        break;

    // ---------- CONTATO (formulário da home) ----------
    case 'contato':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php#contato');
            exit;
        }

        require_once __DIR__ . '/../app/controllers/ContatoController.php';

        $resultadoContato = (new ContatoController())->enviar($_POST);

        if ($resultadoContato['sucesso']) {
            header('Location: index.php?contato=ok#contato');
            exit;
        }

        View::render('home/categorias', [
            'tituloPagina' => 'AMBAR | Móveis e decoração',
            'categorias'   => $categoriaModel->listarParaMenu(),
            'contatoErro'  => $resultadoContato['mensagem'],
            'contatoDados' => [
                'nome'     => is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '',
                'telefone' => is_string($_POST['telefone'] ?? null) ? $_POST['telefone'] : '',
                'email'    => is_string($_POST['email'] ?? null) ? $_POST['email'] : '',
            ],
        ]);
        break;

    // ---------- HOME ----------
    case 'home':
        View::render('home/categorias', [
            'tituloPagina' => 'AMBAR | Móveis e decoração',
            'categorias'   => $categoriaModel->listarParaMenu(),
        ]);
        break;

    // ---------- PÁGINA INEXISTENTE ----------
    default:
        http_response_code(404);

        View::render('vitrine/mensagem', [
            'tituloPagina' => 'Página não encontrada | AMBAR',
            'titulo'       => 'Página não encontrada',
            'texto'        => 'O endereço acessado não existe.',
        ]);
        break;
}
