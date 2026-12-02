<?php

require_once __DIR__ . '/../models/Relatorio.php';

class RelatorioController
{
    private const MESES = [
        '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
        '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
        '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro',
    ];

    private Relatorio $relatorio;

    public function __construct(PDO $conexao)
    {
        $this->relatorio = new Relatorio($conexao);
    }

    public function dashboard(): array
    {
        $meses = [];
        $acumulado = ['vendas' => 0.0, 'lucro' => 0.0];

        foreach ($this->relatorio->vendasPorMes(6) as $linha) {
            $vendas = (float) $linha['vendas'];
            $lucro = $vendas - (float) $linha['custo'];

            [$ano, $mes] = explode('-', $linha['mes']);

            $meses[] = [
                'rotulo' => self::MESES[$mes] . '/' . $ano,
                'vendas' => $vendas,
                'lucro'  => $lucro,
            ];

            $acumulado['vendas'] += $vendas;
            $acumulado['lucro'] += $lucro;
        }

        return [
            'totais'    => $this->relatorio->totais(),
            'estoque'   => $this->relatorio->estoque(),
            'clientes'  => $this->relatorio->contarClientes(),
            'recentes'  => $this->relatorio->vendasRecentes(5),
            'meses'     => $meses,
            'acumulado' => $acumulado,
        ];
    }

    public function relatorio(): array
    {
        $historico = [];

        foreach ($this->relatorio->historico(100) as $linha) {
            $quantidade = (int) $linha['quantidade'];
            $compra = (float) $linha['custo_unitario'] * $quantidade;
            $venda = (float) $linha['subtotal'];
            $lucro = $venda - $compra;

            $historico[] = [
                'data'    => date('d/m/Y', strtotime($linha['criado_em'])),
                'movel'   => $quantidade > 1 ? $quantidade . ' × ' . $linha['nome_produto'] : $linha['nome_produto'],
                'compra'  => $compra,
                'venda'   => $venda,
                'lucro'   => $lucro,
                'margem'  => $venda > 0 ? ($lucro / $venda) * 100 : 0.0,
            ];
        }

        return [
            'totais'    => $this->relatorio->totais(),
            'historico' => $historico,
        ];
    }
}
