<?php

class Auth
{
    public static function logado(): bool
    {
        return !empty($_SESSION['usuario_id']);
    }

    public static function ehAdmin(): bool
    {
        return self::logado() && ($_SESSION['usuario_tipo'] ?? '') === 'admin';
    }

    public static function usuarioId(): ?int
    {
        return self::logado() ? (int) $_SESSION['usuario_id'] : null;
    }

    // Exige usuário logado (qualquer tipo)
    public static function exigirLogin(): void
    {
        if (!self::logado()) {
            header('Location: index.php?pagina=login');
            exit;
        }
    }

    // Exige usuário logado e do tipo admin
    public static function exigirAdmin(): void
    {
        self::exigirLogin();

        if (!self::ehAdmin()) {
            http_response_code(403);
            exit('Acesso restrito ao administrador.');
        }
    }
}
