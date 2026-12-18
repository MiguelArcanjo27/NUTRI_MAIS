<?php
/**
 * Busca de profissionais aprovados.
 *   GET ?q=texto&especialidade=Nutricionista
 * Procura no nome, na especialidade e no registro profissional.
 * Devolve também se o usuário logado já está vinculado a cada um.
 */
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

$usuarioId = exigirLogin();
$pdo = getConnection();

$stmt = $pdo->prepare('SELECT role FROM usuarios WHERE id = :id');
$stmt->execute(['id' => $usuarioId]);
$papel = $stmt->fetchColumn() ?: 'cliente';

$q = trim($_GET['q'] ?? '');
$especialidade = trim($_GET['especialidade'] ?? '');

$sql = 'SELECT p.id, p.nome, p.especialidade, p.registro_profissional,
               (v.id IS NOT NULL) AS vinculado
        FROM profissionais p
        LEFT JOIN vinculos v ON v.profissional_id = p.id AND v.cliente_id = :uid
        WHERE p.aprovado = 1';
$params = ['uid' => $usuarioId];

if ($q !== '') {
    // Escapa % e _ para o texto digitado ser buscado literalmente
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $sql .= ' AND (p.nome LIKE :q1 OR p.especialidade LIKE :q2 OR p.registro_profissional LIKE :q3)';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}

if ($especialidade !== '') {
    $sql .= ' AND p.especialidade = :esp';
    $params['esp'] = $especialidade;
}

$sql .= ' ORDER BY p.nome ASC LIMIT 50';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$profissionais = array_map(function ($p) {
    $p['vinculado'] = (bool) $p['vinculado'];
    return $p;
}, $stmt->fetchAll());

responder(['papel' => $papel, 'profissionais' => $profissionais]);
