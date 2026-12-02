<?php

// Consultas do Dashboard e do Relatório (somente leitura)
// Venda = pedido que não foi cancelado.
class Relatorio
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    // Receita, custo, lucro, margem e totais gerais
    public function totais(): array
    {
        $linha = $this->conexao->query("
            SELECT
                COALESCE(SUM(ip.subtotal), 0) AS receita,
                COALESCE(SUM(ip.custo_unitario * ip.quantidade), 0) AS custo,
                COALESCE(SUM(ip.quantidade), 0) AS unidades,
                COUNT(DISTINCT p.id) AS pedidos,
                COUNT(DISTINCT p.usuario_id) AS compradores,
                COALESCE(SUM(
                    CASE
                        WHEN YEAR(p.criado_em) = YEAR(CURDATE())
                         AND MONTH(p.criado_em) = MONTH(CURDATE())
                        THEN ip.subtotal ELSE 0
                    END
                ), 0) AS receita_mes
            FROM pedidos p
            INNER JOIN itens_pedido ip ON ip.pedido_id = p.id
            WHERE p.status <> 'Cancelado'
        ")->fetch(PDO::FETCH_ASSOC);

        $receita = (float) $linha['receita'];
        $custo = (float) $linha['custo'];
        $lucro = $receita - $custo;

        return [
            'receita'     => $receita,
            'custo'       => $custo,
            'lucro'       => $lucro,
            'margem'      => $receita > 0 ? ($lucro / $receita) * 100 : 0.0,
            'unidades'    => (int) $linha['unidades'],
            'pedidos'     => (int) $linha['pedidos'],
            'compradores' => (int) $linha['compradores'],
            'receita_mes' => (float) $linha['receita_mes'],
        ];
    }

    // Disponíveis (livres), reservados (em carrinhos ativos) e vendidos
    public function estoque(): array
    {
        $estoqueTotal = (int) $this->conexao->query("
            SELECT COALESCE(SUM(quantidade_estoque), 0) FROM produtos WHERE status = 1
        ")->fetchColumn();

        $reservados = (int) $this->conexao->query("
            SELECT COALESCE(SUM(ic.quantidade), 0)
            FROM itens_carrinho ic
            INNER JOIN carrinhos c ON c.id = ic.carrinho_id
            WHERE c.status = 'Ativo'
        ")->fetchColumn();

        $vendidos = (int) $this->conexao->query("
            SELECT COALESCE(SUM(ip.quantidade), 0)
            FROM itens_pedido ip
            INNER JOIN pedidos p ON p.id = ip.pedido_id
            WHERE p.status <> 'Cancelado'
        ")->fetchColumn();

        // Reservado nunca passa do que existe em estoque
        $reservados = min($reservados, $estoqueTotal);

        return [
            'disponiveis' => $estoqueTotal - $reservados,
            'reservados'  => $reservados,
            'vendidos'    => $vendidos,
            'total'       => $estoqueTotal + $vendidos,
        ];
    }

    public function contarClientes(): int
    {
        return (int) $this->conexao
            ->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'usuario'")
            ->fetchColumn();
    }

    public function vendasRecentes(int $limite = 5): array
    {
        $sql = "
            SELECT
                p.id,
                p.total,
                p.status,
                p.criado_em,
                u.nome AS cliente,
                (SELECT ip.nome_produto FROM itens_pedido ip
                 WHERE ip.pedido_id = p.id ORDER BY ip.id ASC LIMIT 1) AS primeiro_item,
                (SELECT COUNT(*) FROM itens_pedido ip
                 WHERE ip.pedido_id = p.id) AS qtd_itens
            FROM pedidos p
            INNER JOIN usuarios u ON u.id = p.usuario_id
            ORDER BY p.criado_em DESC, p.id DESC
            LIMIT " . (int) $limite;

        return $this->conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vendas e custo por mês (do mais antigo para o mais recente)
    public function vendasPorMes(int $meses = 6): array
    {
        $sql = "
            SELECT
                DATE_FORMAT(p.criado_em, '%Y-%m') AS mes,
                SUM(ip.subtotal) AS vendas,
                SUM(ip.custo_unitario * ip.quantidade) AS custo
            FROM pedidos p
            INNER JOIN itens_pedido ip ON ip.pedido_id = p.id
            WHERE p.status <> 'Cancelado'
            GROUP BY DATE_FORMAT(p.criado_em, '%Y-%m')
            ORDER BY mes DESC
            LIMIT " . (int) $meses;

        return array_reverse($this->conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC));
    }

    // Uma linha por item vendido
    public function historico(int $limite = 100): array
    {
        $sql = "
            SELECT
                p.criado_em,
                ip.nome_produto,
                ip.quantidade,
                ip.custo_unitario,
                ip.subtotal
            FROM itens_pedido ip
            INNER JOIN pedidos p ON p.id = ip.pedido_id
            WHERE p.status <> 'Cancelado'
            ORDER BY p.criado_em DESC, ip.id DESC
            LIMIT " . (int) $limite;

        return $this->conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
