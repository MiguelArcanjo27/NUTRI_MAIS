<?php


function falharComJson(string $mensagem): void
{
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    die(json_encode(['erro' => $mensagem]));
}

$autoload = __DIR__ . '/../vendor/autoload.php';

if (!is_file($autoload)) {
    falharComJson('Dependências do back-end não instaladas. Rode "composer install" na pasta backend.');
}

require_once $autoload;


try {
    $dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->load();
    $dotenv->required(['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER'])->notEmpty();
    $dotenv->required('DB_PASS'); 
} catch (Throwable $e) {
    
    error_log('Nutri+: falha ao carregar backend/.env (' . get_class($e) . ')');
    falharComJson('Arquivo backend/.env ausente ou inválido. Copie o .env.example para .env e preencha.');
}

define('DB_HOST', $_ENV['DB_HOST']);
define('DB_PORT', $_ENV['DB_PORT']);
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER']);
define('DB_PASS', $_ENV['DB_PASS']);

function getConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST
            . ';port=' . DB_PORT
            . ';dbname=' . DB_NAME
            . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            
            error_log('Nutri+: erro de conexão com o banco: ' . $e->getMessage());
            falharComJson('Falha na conexão com o banco de dados');
        }
    }

    return $pdo;
}