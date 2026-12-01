<?php
/**
 * Roteador do servidor embutido do PHP.
 * Como o .env fica dentro de "backend" (a pasta servida), este arquivo bloqueia o acesso
 * pelo navegador a arquivos sensíveis. Use:  php -S localhost:8000 router.php
 */

$caminho = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

$bloqueado = '#(^|/)(\.[^/]*|vendor|config|models|database|composer\.(json|lock)|router\.php)(/|$)#i';

if (preg_match($bloqueado, $caminho)) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erro' => 'Não encontrado']);
    return true;
}

// Qualquer outra rota (ex: /api/auth/login.php) é tratada normalmente pelo servidor
return false;
