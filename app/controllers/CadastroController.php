<?php

require_once __DIR__ . '/../models/Usuario.php';

class CadastroController
{
    private Usuario $usuarioModel;

    public function __construct(PDO $pdo)
    {
        $this->usuarioModel = new Usuario($pdo);
    }

    public function cadastrar(
        string $nome,
        string $email,
        string $senha,
        string $confirmarSenha
    ): array {

        // Remove espaços desnecessários
        $nome = trim($nome);
        $email = trim($email);

        // Valida os campos obrigatórios
        if (
            empty($nome) ||
            empty($email) ||
            empty($senha) ||
            empty($confirmarSenha)
        ) {
            return [
                'sucesso' => false,
                'mensagem' => 'Preencha todos os campos.'
            ];
        }

        // Valida o formato do e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Informe um e-mail válido.'
            ];
        }

        // Verifica se as senhas são iguais
        if ($senha !== $confirmarSenha) {
            return [
                'sucesso' => false,
                'mensagem' => 'As senhas não coincidem.'
            ];
        }

        // Verifica o tamanho mínimo da senha
        if (strlen($senha) < 8) {
            return [
                'sucesso' => false,
                'mensagem' => 'A senha deve ter pelo menos 8 caracteres.'
            ];
        }

        // Verifica se o e-mail já está cadastrado
        if ($this->usuarioModel->buscarPorEmail($email) !== null) {
            return [
                'sucesso' => false,
                'mensagem' => 'Este e-mail já está cadastrado.'
            ];
        }

        // Realiza o cadastro
        try {
            $cadastrado = $this->usuarioModel->cadastrar(
                $nome,
                $email,
                $senha
            );

            if ($cadastrado) {
                return [
                    'sucesso' => true,
                    'mensagem' => 'Cadastro realizado com sucesso!'
                ];
            }

            return [
                'sucesso' => false,
                'mensagem' => 'Não foi possível realizar o cadastro.'
            ];

        } catch (PDOException $e) {
            return [
                'sucesso' => false,
                'mensagem' => 'Ocorreu um erro ao cadastrar o usuário.'
            ];
        }
    }
}
