<?php
/**
 * Vínculo entre cliente e profissional.
 *
 *  GET     cliente:      profissionais aprovados, com a marca "vinculado"
 *          profissional: os clientes vinculados a ele
 *          admin:        todos os vínculos (somente leitura)
 *  POST    cliente se vincula a um profissional   {"profissional_id": 1}
 *  DELETE  cliente se desvincula                  ?profissional_id=1
 */
require_once __DIR__ . '/../../config/cors.php';
require_once __DIR__ . '/../../config/database.php';

$usuarioId = exigirLogin();
$pdo = getConnection();

$stmt = $pdo->prepare('SELECT role FROM usuarios WHERE id = :id');
$stmt->execute(['id' => $usuarioId]);
$papel = $stmt->fetchColumn() ?: 'cliente';

$metodo = $_SERVER['REQUEST_METHOD'];
$ehCliente = !in_array($papel, ['profissional', 'admin'], true);

if (in_array($metodo, ['POST', 'DELETE'], true) && !$ehCliente) {
    responder(['erro' => 'Apenas clientes podem alterar vínculos'], 403);
}

if ($metodo === 'POST') {
    $dados = json_decode(file_get_contents('php://input'), true) ?? [];
    $profissionalId = (int) ($dados['profissional_id'] ?? 0);

    $stmt = $pdo->prepare('SELECT id FROM profissionais WHERE id = :id AND aprovado = 1');
    $stmt->execute(['id' => $profissionalId]);

    if (!$stmt->fetchColumn()) {
        responder(['erro' => 'Profissional não encontrado ou ainda não aprovado'], 404);
    }

    $stmt = $pdo->prepare('INSERT IGNORE INTO vinculos (cliente_id, profissional_id) VALUES (:c, :p)');
    $stmt->execute(['c' => $usuarioId, 'p' => $profissionalId]);

    responder(['ok' => true], 201);
}

if ($metodo === 'DELETE') {
    $profissionalId = (int) ($_GET['profissional_id'] ?? 0);

    $stmt = $pdo->prepare('DELETE FROM vinculos WHERE cliente_id = :c AND profissional_id = :p');
    $stmt->execute(['c' => $usuarioId, 'p' => $profissionalId]);

    responder(['ok' => true]);
}

// ---------- GET ----------
if ($papel === 'profissional') {
    $stmt = $pdo->prepare(
        'SELECT u.id, u.nome, u.email, v.criado_em
         FROM vinculos v
         JOIN profissionais p ON p.id = v.profissional_id
         JOIN usuarios u ON u.id = v.cliente_id
         WHERE p.usuario_id = :uid
         ORDER BY u.nome ASC'
    );
    $stmt->execute(['uid' => $usuarioId]);

    responder(['papel' => 'profissional', 'clientes' => $stmt->fetchAll()]);
}

if ($papel === 'admin') {
    $lista = $pdo->query(
        'SELECT v.id, uc.nome AS cliente, uc.email AS cliente_email,
                p.nome AS profissional, p.especialidade, v.criado_em
         FROM vinculos v
         JOIN usuarios uc ON uc.id = v.cliente_id
         JOIN profissionais p ON p.id = v.profissional_id
         ORDER BY v.criado_em DESC'
    )->fetchAll();

    responder(['papel' => 'admin', 'vinculos' => $lista]);
}

$stmt = $pdo->prepare(
    'SELECT p.id, p.nome, p.especialidade, p.registro_profissional,
            (v.id IS NOT NULL) AS vinculado
     FROM profissionais p
     LEFT JOIN vinculos v ON v.profissional_id = p.id AND v.cliente_id = :c
     WHERE p.aprovado = 1
     ORDER BY vinculado DESC, p.nome ASC'
);
$stmt->execute(['c' => $usuarioId]);

$profissionais = array_map(function ($p) {
    $p['vinculado'] = (bool) $p['vinculado'];
    return $p;
}, $stmt->fetchAll());

responder(['papel' => 'cliente', 'profissionais' => $profissionais]);
