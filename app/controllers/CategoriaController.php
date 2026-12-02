<?php

require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController
{
    private Categoria $categoriaModel;

    public function __construct(PDO $conexao)
    {
        $this->categoriaModel = new Categoria($conexao);
    }

    public function index(): array
    {
        return $this->categoriaModel->listarAtivas();
    }
}
