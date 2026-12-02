<?php

class ContatoController
{
    private string $arquivo;

    public function __construct()
    {
        $this->arquivo = __DIR__ . '/../../storage/contatos.log';
    }

    public function enviar(array $dados): array
    {
        $texto = function (string $campo) use ($dados): string {
            return is_string($dados[$campo] ?? null) ? trim($dados[$campo]) : '';
        };

        $nome = $texto('nome');
        $telefone = preg_replace('/\D+/', '', $texto('telefone'));
        $email = $texto('email');

        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 150) {
            return ['sucesso' => false, 'mensagem' => 'Informe seu nome completo.'];
        }

        if (strlen($telefone) < 10 || strlen($telefone) > 11) {
            return ['sucesso' => false, 'mensagem' => 'Informe um telefone com DDD.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['sucesso' => false, 'mensagem' => 'Informe um e-mail válido.'];
        }

        $pasta = dirname($this->arquivo);

        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }

        $linha = date('Y-m-d H:i:s')
            . ' | ' . str_replace(["\r", "\n", '|'], ' ', $nome)
            . ' | ' . $telefone
            . ' | ' . $email
            . PHP_EOL;

        if (@file_put_contents($this->arquivo, $linha, FILE_APPEND | LOCK_EX) === false) {
            return ['sucesso' => false, 'mensagem' => 'Não foi possível enviar agora. Tente novamente.'];
        }

        return ['sucesso' => true, 'mensagem' => 'Mensagem enviada!'];
    }
}
