<?php
declare(strict_types=1);

// Dados de conexão com o MySQL do XAMPP.
// Ajuste somente se o seu MySQL usar outro usuário, senha ou porta.
const DB_HOST     = '127.0.0.1';
const DB_PORTA    = 3307;
const DB_NOME     = 'hogwarts';
const DB_USUARIO  = 'root';
const DB_SENHA    = '';

/**
 * Retorna uma única conexão PDO com o banco hogwarts.
 */
function conectar(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORTA . ';dbname=' . DB_NOME . ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsn, DB_USUARIO, DB_SENHA, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // usa prepared statements de verdade
        ]);
    } catch (PDOException $erro) {
        http_response_code(500);
        exit('Não foi possível conectar ao banco de dados. Verifique se o MySQL do XAMPP está ligado e se o script sql/hogwarts.sql foi executado.');
    }

    return $pdo;
}
