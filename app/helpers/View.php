<?php

// Escapa texto para exibir com segurança no HTML
if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

// Formata valor em reais: 12900 -> R$ 12.900,00
if (!function_exists('preco')) {
    function preco($valor): string
    {
        return 'R$ ' . number_format((float) $valor, 2, ',', '.');
    }
}

// Formata percentual: 42.654 -> 42,65%
if (!function_exists('percentual')) {
    function percentual($valor): string
    {
        return number_format((float) $valor, 2, ',', '.') . '%';
    }
}

// Transforma "Sala de estar" em "sala-de-estar" (usado nos nomes de arquivos de imagem)
if (!function_exists('slug')) {
    function slug($texto): string
    {
        $mapa = [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
        ];

        $texto = strtr(mb_strtolower((string) $texto, 'UTF-8'), $mapa);
        $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

        return trim($texto, '-');
    }
}

// Procura um arquivo de imagem em public/ sem precisar saber a extensão.
// Ex.: imagem_publica('assets/img/banner') -> 'assets/img/banner.jpg' (ou null se não existir)
if (!function_exists('imagem_publica')) {
    function imagem_publica(string $caminhoSemExtensao): ?string
    {
        $raiz = __DIR__ . '/../../public/';

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extensao) {
            if (is_file($raiz . $caminhoSemExtensao . '.' . $extensao)) {
                return $caminhoSemExtensao . '.' . $extensao;
            }
        }

        return null;
    }
}

// Logo: usa public/assets/img/logo.(png|jpg|webp) se existir; senão, o logo em texto.
// $claro = true usa logo-claro.* (para fundos marrons)
if (!function_exists('logo_html')) {
    function logo_html(bool $claro = false): string
    {
        $arquivo = imagem_publica($claro ? 'assets/img/logo-claro' : 'assets/img/logo');

        if ($arquivo !== null) {
            return '<img class="logo__img" src="' . e($arquivo) . '" alt="AMBAR - Móveis e decoração">';
        }

        return '<span class="logo__nome">AMBAR</span>'
            . '<span class="logo__sub">Móveis &amp; decoração</span>';
    }
}

// Descrição curta da categoria (usa a do banco; se estiver vazia, uma padrão)
if (!function_exists('descricao_categoria')) {
    function descricao_categoria(array $categoria): string
    {
        if (!empty($categoria['descricao'])) {
            return (string) $categoria['descricao'];
        }

        $padrao = [
            'sala-de-estar'  => 'Sofás, poltronas e racks.',
            'sala-de-jantar' => 'Mesas, cadeiras e aparadores.',
            'quarto'         => 'Camas, cabeceiras e criados.',
            'decoracao'      => 'Vasos, quadros e adornos.',
            'cozinha'        => 'Banquetas, mesas e acessórios.',
            'banheiro'       => 'Cubas, espelhos e acessórios.',
        ];

        return $padrao[slug($categoria['nome'] ?? '')] ?? '';
    }
}

class View
{
    private static array $compartilhado = [];

    // Dados disponíveis em todas as views (ex.: menu de categorias)
    public static function compartilhar(string $chave, $valor): void
    {
        self::$compartilhado[$chave] = $valor;
    }

    /**
     * Renderiza uma view dentro de um layout.
     *   $__layout = 'publico' -> layouts/publico_topo.php + view + layouts/publico_rodape.php
     *   $__layout = 'auth'    -> layouts/auth_topo.php + view + layouts/auth_rodape.php
     */
    public static function render(string $__view, array $dados = [], string $__layout = 'publico'): void
    {
        extract($dados);
        extract(self::$compartilhado, EXTR_SKIP);

        $base = __DIR__ . '/../views/';

        require $base . 'layouts/' . $__layout . '_topo.php';
        require $base . $__view . '.php';
        require $base . 'layouts/' . $__layout . '_rodape.php';
    }
}
