<?php

class Usuario
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = "
            SELECT
                id,
                nome,
                email,
                senha,
                tipo
            FROM usuarios
            WHERE email = :email
            LIMIT 1
        ";

        $stmt = $this->conexao->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario ?: null;
    }

    public function cadastrar(
        string $nome,
        string $email,
        string $senha
    ): bool {

        // Verifica se o e-mail já está cadastrado
        if ($this->buscarPorEmail($email) !== null) {
            return false;
        }

        // Criptografa a senha antes de salvar
        $senhaHash = password_hash(
            $senha,
            PASSWORD_DEFAULT
        );

        $sql = "
            INSERT INTO usuarios (
                nome,
                email,
                senha,
                tipo
            ) VALUES (
                :nome,
                :email,
                :senha,
                :tipo
            )
        ";

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senhaHash,
            ':tipo'  => 'usuario'
        ]);
    }
}
