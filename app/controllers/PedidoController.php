<?php

require_once __DIR__ . '/../models/Carrinho.php';
require_once __DIR__ . '/../models/Pedido.php';

class PedidoController
{
    public const ESTADOS = [
        'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA',
        'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO',
    ];

    private Carrinho $carrinhoModel;
    private Pedido $pedidoModel;

    public function __construct(PDO $conexao)
    {
        $this->carrinhoModel = new Carrinho($conexao);
        $this->pedidoModel = new Pedido($conexao);
    }

    public function finalizar(int $usuarioId, array $dados): array
    {
        $campo = function (string $nome) use ($dados): string {
            return is_string($dados[$nome] ?? null) ? trim($dados[$nome]) : '';
        };

        $nome = $campo('nome_destinatario');
        $cep = preg_replace('/\D+/', '', $campo('cep'));
        $endereco = $campo('endereco');
        $numero = $campo('numero');
        $complemento = $campo('complemento');
        $bairro = $campo('bairro');
        $cidade = $campo('cidade');
        $estado = strtoupper($campo('estado'));

        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 150) {
            return $this->erro('Informe o nome de quem vai receber.');
        }

        if (strlen($cep) !== 8) {
            return $this->erro('Informe um CEP válido com 8 números.');
        }

        if ($endereco === '' || mb_strlen($endereco) > 200) {
            return $this->erro('Informe o endereço (até 200 caracteres).');
        }

        if ($numero === '' || mb_strlen($numero) > 20) {
            return $this->erro('Informe o número do endereço.');
        }

        if (mb_strlen($complemento) > 100) {
            return $this->erro('O complemento pode ter até 100 caracteres.');
        }

        if ($bairro === '' || mb_strlen($bairro) > 100) {
            return $this->erro('Informe o bairro.');
        }

        if ($cidade === '' || mb_strlen($cidade) > 100) {
            return $this->erro('Informe a cidade.');
        }

        if (!in_array($estado, self::ESTADOS, true)) {
            return $this->erro('Escolha o estado.');
        }

        $carrinhoId = $this->carrinhoModel->buscarAtivoId($usuarioId);

        if ($carrinhoId === null) {
            return $this->erro('Seu carrinho está vazio.');
        }

        return $this->pedidoModel->criarDoCarrinho($usuarioId, $carrinhoId, [
            'nome_destinatario' => $nome,
            'cep'               => substr($cep, 0, 5) . '-' . substr($cep, 5),
            'endereco'          => $endereco,
            'numero'            => $numero,
            'complemento'       => $complemento,
            'bairro'            => $bairro,
            'cidade'            => $cidade,
            'estado'            => $estado,
        ]);
    }

    // Pedido + itens para a página de confirmação (null se não for do usuário)
    public function confirmacao(int $pedidoId, int $usuarioId): ?array
    {
        $pedido = $this->pedidoModel->buscarDoUsuario($pedidoId, $usuarioId);

        if (!$pedido) {
            return null;
        }

        $pedido['itens'] = $this->pedidoModel->listarItens($pedidoId);

        return $pedido;
    }

    private function erro(string $mensagem): array
    {
        return ['sucesso' => false, 'mensagem' => $mensagem];
    }
}
