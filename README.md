# AMBAR — Móveis & Decoração

E-commerce de móveis e decoração, desenvolvido em **PHP puro** com arquitetura **MVC feita do zero**, banco **MySQL/MariaDB** e servidor **Apache (XAMPP)**.

## Funcionalidades

**Visitante e usuário**
- Home com banner, categorias, texto institucional e formulário de contato
- Páginas de categoria com busca, página "Novidades" e busca geral
- Página do produto com galeria de fotos
- Cadastro, login e logout
- Carrinho (salvo no banco): adicionar, alterar quantidade, remover, total
- Finalização de pedido **simulada** (sem pagamento): grava o pedido, baixa o estoque e mostra a confirmação

**Administrador**
- Dashboard: estoque, vendas, lucro, clientes, vendas recentes e vendas por mês
- Relatório: receita, lucro, margem e histórico detalhado de vendas
- Gerenciar produtos: cadastrar (até 5 fotos), editar, ativar/desativar e excluir

## Requisitos
- XAMPP com Apache e MySQL/MariaDB ligados (MariaDB 10.4+ e PHP 8.0+)
- Extensões padrão do XAMPP (PDO MySQL, mbstring, fileinfo)

## Como instalar
1. Copie a pasta do projeto para `C:\xampp\htdocs\` (ex.: `C:\xampp\htdocs\AMBAR`).
2. No phpMyAdmin, crie o banco **ambar** (utf8mb4) e importe o arquivo `database/ambar.sql`.
   - Se estiver atualizando um banco antigo, rode `database/migracao_final.sql` na aba SQL.
3. Confira os dados de conexão em `config/conexao.php` (padrão do XAMPP: usuário `root`, sem senha).
4. Acesse: `http://localhost/AMBAR/public/index.php`

## Acessos de teste
- **Administrador:** _(preencher: e-mail e senha usados na entrega)_
- **Usuário:** _(preencher: e-mail e senha usados na entrega)_

Para criar um administrador: cadastre-se pelo site e, no phpMyAdmin, altere a coluna `tipo` desse usuário (tabela `usuarios`) para `admin`.

## Estrutura de pastas
```
AMBAR/
├── app/
│   ├── controllers/   regras de cada tela (Auth, Cadastro, Produto, Vitrine, Carrinho, Pedido, Relatorio, Contato)
│   ├── models/        acesso ao banco (Usuario, Produto, Categoria, Carrinho, Pedido, Relatorio)
│   ├── helpers/       Auth, Csrf, Flash, View, UploadImagem
│   └── views/         telas (layouts, home, vitrine, carrinho, pedido, usuario, admin)
├── config/            conexão com o banco
├── database/          scripts SQL
├── public/            único diretório de entrada (index.php, css, js, imagens)
└── storage/           mensagens do formulário de contato (acesso bloqueado pelo Apache)
```

## Rotas principais (`index.php?pagina=...`)
| Rota | Acesso |
|---|---|
| `home`, `categoria&id=`, `busca&q=`, `novidades`, `produto&id=` | público |
| `login`, `cadastro`, `logout` | público |
| `carrinho`, `pedido-finalizar`, `pedido-confirmado&id=` | usuário logado |
| `dashboard`, `relatorio`, `gerenciar-produtos`, `cadastro-produto`, `editar-produto&id=` | administrador |

## Segurança aplicada
- Senhas com `password_hash` / `password_verify`
- Consultas com PDO e prepared statements (contra SQL Injection)
- Saída escapada com `htmlspecialchars` (contra XSS)
- Token CSRF em todos os formulários POST
- Rotas do administrador e do carrinho protegidas por sessão e tipo de usuário
- Upload de imagens validado por tipo real, tamanho e nome aleatório
- Pedido gravado em transação, com bloqueio de estoque (evita vender o mesmo item duas vezes)

## Imagens opcionais da vitrine
Coloque em `public/assets/img/` (aceita `.jpg`, `.png` ou `.webp`) e o site passa a usá-las automaticamente:
`logo`, `logo-claro`, `banner` e, dentro de `categorias/`: `sala-de-estar`, `sala-de-jantar`, `quarto`, `decoracao`, `cozinha`, `banheiro`.

## Observações
- Não há integração de pagamento: o pedido é uma demonstração e nasce com status "Em preparação".
- Vendas canceladas (status `Cancelado`) não entram no Dashboard nem no Relatório.
- O **lucro** usa o "valor de compra" cadastrado no produto, gravado em cada item no momento da venda.
