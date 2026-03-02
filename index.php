<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'errors' => ['Nevažeći ID korisnika.']]);
        exit;
    }

    // Provjera da li korisnik postoji
    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE id = ?');
    $checkStmt->execute([$id]);
    if (!$checkStmt->fetch()) {
        echo json_encode(['success' => false, 'errors' => ['Korisnik nije pronađen.']]);
        exit;
    }

    // DELETE - prepared statement
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);

    echo json_encode(['success' => true, 'message' => 'Korisnik uspješno obrisan!']);
} else {
    echo json_encode(['success' => false, 'errors' => ['Neispravna metoda zahtjeva.']]);
}
?>
