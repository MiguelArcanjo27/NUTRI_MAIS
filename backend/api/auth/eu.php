<?php
// Substitui backend/api/auth/eu.php
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../models/Usuario.php';
 
if (empty($_SESSION['usuario_id'])) {
    responder(['usuario' => null]);
}
 
$usuario = Usuario::buscarPorId((int) $_SESSION['usuario_id']);
 
if (!$usuario) {
    responder(['usuario' => null]);
}
 

unset($usuario['senha_hash']);
 

$usuario['role'] = $usuario['role'] ?? ($_SESSION['usuario_role'] ?? 'cliente');
 
responder(['usuario' => $usuario]);
