<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Pretraga korisnika (bonus)
$search = trim($_GET['search'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

if (!empty($search)) {
    $like = '%' . $search . '%';
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE ime LIKE ? OR prezime LIKE ? OR email LIKE ?');
    $countStmt->execute([$like, $like, $like]);
    $total = (int)$countStmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE ime LIKE ? OR prezime LIKE ? OR email LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $stmt->execute([$like, $like, $like, $limit, $offset]);
} else {
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM users');
    $countStmt->execute();
    $total = (int)$countStmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $stmt->execute([$limit, $offset]);
}

$users = $stmt->fetchAll();

echo json_encode([
    'success'      => true,
    'users'        => $users,
    'total'        => $total,
    'page'         => $page,
    'total_pages'  => ceil($total / $limit),
]);
?>
