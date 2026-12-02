<?php

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    // Campo hidden para colocar dentro de todo <form method="POST">
    public static function campo(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8')
            . '">';
    }

    public static function validar(): bool
    {
        $enviado = $_POST['csrf_token'] ?? '';

        return is_string($enviado)
            && $enviado !== ''
            && hash_equals($_SESSION['csrf_token'] ?? '', $enviado);
    }
}
