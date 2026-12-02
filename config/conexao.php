<?php

$host = '127.0.0.1';
$banco = 'ambar';
$usuario = 'root';
$senha = ''; // Senha padrão do XAMPP, caso não tenha sido alterada

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $erro) {
    error_log('Erro de conexão: ' . $erro->getMessage());
    http_response_code(500);
    die('Não foi possível conectar ao banco de dados. Verifique se o MySQL está ligado no XAMPP.');
}
