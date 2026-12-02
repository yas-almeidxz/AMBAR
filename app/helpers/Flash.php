<?php

// Mensagem rápida que sobrevive a um redirecionamento e aparece uma única vez
class Flash
{
    public static function definir(string $tipo, string $texto): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    public static function obter(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $flash;
    }
}
